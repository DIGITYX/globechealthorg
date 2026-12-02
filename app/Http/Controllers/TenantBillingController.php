<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Platform\PlatformController;
use App\Models\Platform\Plan;
use App\Models\Platform\PlatformSetting;
use App\Models\Platform\Subscription;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * "My plan" for an institute admin on the platform: plan, days left, usage,
 * payment details and a form to send a payment proof. The platform owner then
 * marks the proof as paid in the super-admin panel. GAHSC (primary) has no such page.
 */
class TenantBillingController extends Controller
{
    private static function tenantOrAbort()
    {
        $t = TenantManager::current();
        abort_if(!$t || $t->is_primary, 404);

        return $t;
    }

    /** Everything the page and the dashboard notice need. */
    public static function status($tenant): array
    {
        $today = Carbon::today('Asia/Kolkata');
        $until = $tenant->status === 'trial' ? $tenant->trial_ends_on : $tenant->paid_until;
        $days = $until ? (int) $today->diffInDays($until, false) : null;
        $usage = PlatformController::usage($tenant);
        $gb = $tenant->plan?->limit('storage_gb');

        return [
            'until' => $until, 'days' => $days, 'open' => $tenant->isOpen(), 'usage' => $usage,
            'storagePct' => $gb && $usage['storage_mb'] !== null ? (int) round($usage['storage_mb'] / ($gb * 1024) * 100) : null,
        ];
    }

    public function show()
    {
        $tenant = self::tenantOrAbort();
        $tenant->load(['plan', 'subscriptions.plan']);

        return view('platform.my-plan', self::status($tenant) + [
            'tenant' => $tenant, 'plans' => Plan::where('is_active', true)->orderBy('sort')->get(),
            'pay' => PlatformSetting::payment(), 'modes' => Subscription::MODES,
            'waiting' => $tenant->subscriptions->where('status', 'pending')->whereNotNull('submitted_at')->count(),
        ]);
    }

    public function submit(Request $request)
    {
        $tenant = self::tenantOrAbort();
        $data = $request->validate([
            'plan_id' => ['required', Rule::exists('landlord.plans', 'id')->where('is_active', true)], 'cycle' => 'required|in:monthly,yearly',
            'payment_mode' => ['required', Rule::in(array_keys(Subscription::MODES))], 'payment_ref' => 'required|string|max:120',
            'paid_on' => 'required|date|before_or_equal:today', 'amount' => 'required|numeric|min:1|max:10000000',
            'proof' => 'required|file|mimes:png,jpg,jpeg,webp,pdf|max:4096', 'notes' => 'nullable|string|max:400',
        ]);
        if ($tenant->subscriptions()->where('status', 'pending')->whereNotNull('submitted_at')->count() >= 3) {
            return back()->with('failed', 'Three payments are already waiting to be checked. Please wait until they are confirmed.');
        }

        // The new period starts the day after the current one ends (or today, if it has ended).
        $today = Carbon::today('Asia/Kolkata');
        $start = $tenant->status !== 'trial' && $tenant->paid_until && $tenant->paid_until->gte($today) ? $tenant->paid_until->copy()->addDay() : $today;
        $end = $data['cycle'] === 'monthly' ? $start->copy()->addMonth()->subDay() : $start->copy()->addYear()->subDay();

        // Proofs are private files of the platform, not of the institute.
        $file = $request->file('proof');
        $name = now('Asia/Kolkata')->format('Ymd-His') . '-' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
        $dir = storage_path('app/platform/proofs/' . $tenant->slug);
        $file->move($dir, $name);

        $admin = Auth::guard('admin')->user();
        $sub = $tenant->subscriptions()->create([
            'plan_id' => $data['plan_id'], 'cycle' => $data['cycle'], 'starts_on' => $start->toDateString(), 'ends_on' => $end->toDateString(),
            'amount' => $data['amount'], 'status' => 'pending', 'payment_mode' => $data['payment_mode'], 'payment_ref' => $data['payment_ref'],
            'notes' => trim('Paid on ' . Carbon::parse($data['paid_on'])->format('d M Y') . '. ' . ($data['notes'] ?? '')),
            'proof_path' => $tenant->slug . '/' . $name, 'submitted_by' => Str::limit($admin->email ?? $admin->name ?? 'admin', 180, ''),
            'submitted_at' => now('UTC'),
        ]);
        PlatformController::audit('subscription.proof', $tenant->slug, ['id' => $sub->id, 'amount' => $sub->amount]);

        return back()->with('success', 'Thank you. Your payment details have been sent. Your plan will be renewed once the payment is checked.');
    }
}
