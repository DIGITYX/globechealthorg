<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Platform\Plan;
use App\Models\Platform\Subscription;
use App\Models\Platform\Tenant;
use App\Models\Platform\TenantDomain;
use App\Support\Tenancy\TenantManager;
use App\Support\Tenancy\TenantProvisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Throwable;

/** SaaS super-admin panel: institutes, web addresses, plans and subscriptions. */
class PlatformController extends Controller
{
    // ------------------------------------------------------------ login

    public function login()
    {
        abort_unless(config('tenancy.enabled'), 404);

        return Auth::guard('platform')->check() ? redirect()->route('platform') : view('platform.login');
    }

    public function authenticate(Request $request)
    {
        abort_unless(config('tenancy.enabled'), 404);
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::guard('platform')->attempt(['email' => strtolower($data['email']), 'password' => $data['password']])) {
            self::audit('login.failed', $data['email']);
            return back()->withInput(['email' => $data['email']])->with('failed', 'Email or password is not correct.');
        }
        $request->session()->regenerate();
        Auth::guard('platform')->user()->update(['last_login_at' => now()]);
        self::audit('login');

        return redirect()->intended(route('platform'));
    }

    public function logout(Request $request)
    {
        self::audit('logout');
        Auth::guard('platform')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('platform-login');
    }

    // ------------------------------------------------------------ dashboard

    public function dashboard()
    {
        $tenants = Tenant::with(['plan', 'domains'])->orderByDesc('is_primary')->orderBy('name')->get();
        $year = Carbon::now('Asia/Kolkata')->startOfYear();
        $stats = [
            'total' => $tenants->where('is_primary', false)->count(),
            'active' => $tenants->where('is_primary', false)->where('status', 'active')->count(),
            'trial' => $tenants->where('status', 'trial')->count(),
            'closed' => $tenants->reject(fn ($t) => $t->isOpen())->count(),
            'revenue_year' => (float) Subscription::where('status', 'paid')->where('paid_on', '>=', $year->toDateString())->sum('amount'),
            'due' => (float) Subscription::where('status', 'pending')->sum('amount'),
        ];
        $soon = $tenants->filter(fn ($t) => !$t->is_primary && $t->isOpen() && ($t->status === 'trial' ? $t->trial_ends_on : $t->paid_until)?->lte(now('Asia/Kolkata')->addDays(15)))->values();

        $proofs = Subscription::with('tenant')->where('status', 'pending')->whereNotNull('submitted_at')->orderBy('submitted_at')->get();

        return view('platform.dashboard', compact('tenants', 'stats', 'soon', 'proofs'));
    }

    // ------------------------------------------------------------ institutes

    public function createTenant()
    {
        return view('platform.tenant-create', ['plans' => Plan::where('is_active', true)->orderBy('sort')->get(), 'serverIp' => config('tenancy.server_ip')]);
    }

    public function storeTenant(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200', 'short_name' => 'nullable|string|max:40', 'slug' => 'required|string|max:39',
            'name_hi' => 'nullable|string|max:200', 'name_bn' => 'nullable|string|max:200',
            'contact_name' => 'nullable|string|max:120', 'contact_email' => 'nullable|email|max:190', 'contact_phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:250', 'plan_id' => 'nullable|exists:landlord.plans,id', 'trial_days' => 'required|integer|min:0|max:90',
            'domain' => ['nullable', 'string', 'max:190', 'regex:/^(?=.{3,190}$)([a-z0-9-]+\.)+[a-z]{2,}$/i'],
            'admin_email' => 'required|email|max:190', 'admin_password' => 'required|string|min:10|max:100',
        ], ['domain.regex' => 'Write the web address like institute.com or portal.institute.com (no https://).']);
        try {
            $tenant = TenantProvisioner::create($data);
        } catch (Throwable $e) {
            if (!$e instanceof \RuntimeException || $e->getPrevious()) {
                report($e);   // a real failure; plain "already exists" messages are not logged
            }
            return back()->withInput($request->except('admin_password'))->with('failed', $e->getMessage());
        }
        self::audit('tenant.created', $tenant->slug, ['db' => $tenant->db_database, 'domain' => $data['domain'] ?? null]);

        return redirect()->route('platform-tenant', $tenant->id)->with('success', $tenant->name . ' is ready. Its admin can sign in at /admin-login on its web address.');
    }

    public function tenant(int $id)
    {
        $tenant = Tenant::with(['plan', 'domains', 'subscriptions.plan'])->findOrFail($id);

        return view('platform.tenant', [
            'tenant' => $tenant, 'plans' => Plan::orderBy('sort')->get(), 'usage' => self::usage($tenant),
            'modes' => Subscription::MODES, 'serverIp' => config('tenancy.server_ip'),
        ]);
    }

    public function updateTenant(Request $request, int $id)
    {
        $tenant = Tenant::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:200', 'short_name' => 'nullable|string|max:40', 'name_hi' => 'nullable|string|max:200', 'name_bn' => 'nullable|string|max:200',
            'tagline' => 'nullable|string|max:160', 'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'contact_name' => 'nullable|string|max:120', 'contact_email' => 'nullable|email|max:190', 'contact_phone' => 'nullable|string|max:30', 'address' => 'nullable|string|max:250',
            'plan_id' => 'nullable|exists:landlord.plans,id', 'trial_ends_on' => 'nullable|date', 'paid_until' => 'nullable|date',
            'logo' => 'nullable|file|mimes:png,jpg,jpeg,webp|max:2048', 'remove_logo' => 'nullable|boolean',
        ]);
        unset($data['logo'], $data['remove_logo']);
        if ($request->boolean('remove_logo') && $tenant->logo_path) {
            @unlink(public_path('storage/' . $tenant->logo_path));
            $data['logo_path'] = null;
        }
        if ($request->hasFile('logo')) {
            // Institute logo lives in the institute's own uploads folder (PNG/JPG/WEBP only, no SVG).
            $dir = $tenant->is_primary ? 'branding' : 't/' . $tenant->slug . '/branding';
            @mkdir(public_path('storage/' . $dir), 02775, true);
            $file = 'logo-' . now()->format('YmdHis') . '.' . strtolower($request->file('logo')->extension());
            $request->file('logo')->move(public_path('storage/' . $dir), $file);
            if ($tenant->logo_path) {
                @unlink(public_path('storage/' . $tenant->logo_path));
            }
            $data['logo_path'] = $dir . '/' . $file;
        }
        $tenant->update($data);
        self::audit('tenant.updated', $tenant->slug);

        return back()->with('success', 'Saved.');
    }

    public function setStatus(Request $request, int $id)
    {
        $tenant = Tenant::findOrFail($id);
        abort_if($tenant->is_primary, 403, 'The primary institute cannot be suspended here.');
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Tenant::STATUSES))], 'reason' => 'nullable|string|max:250']);
        $tenant->update(['status' => $data['status'], 'suspend_reason' => $data['status'] === 'suspended' ? ($data['reason'] ?: null) : null]);
        self::audit('tenant.status', $tenant->slug, $data);

        return back()->with('success', 'Status: ' . Tenant::STATUSES[$data['status']] . '.');
    }

    public function addDomain(Request $request, int $id)
    {
        $tenant = Tenant::findOrFail($id);
        $data = $request->validate(['domain' => ['required', 'string', 'max:190', 'regex:/^(?=.{3,190}$)([a-z0-9-]+\.)+[a-z]{2,}$/i']],
            ['domain.regex' => 'Write the web address like institute.com (no https://).']);
        $domain = TenantDomain::normalise($data['domain']);
        if (TenantDomain::where('domain', $domain)->exists()) {
            return back()->with('failed', 'This web address is already used.');
        }
        $tenant->domains()->create(['domain' => $domain, 'is_primary' => !$tenant->domains()->exists()]);
        TenantManager::forgetHost($domain);
        self::audit('domain.added', $tenant->slug, ['domain' => $domain]);

        return back()->with('success', $domain . ' added. Point its A record to ' . config('tenancy.server_ip') . '; the secure certificate is issued after that.');
    }

    /** Ask the server to try the certificate again on its next run (within 2 minutes). */
    public function retryDomain(int $id, int $domainId)
    {
        $d = Tenant::findOrFail($id)->domains()->findOrFail($domainId);
        $d->update(['ssl_status' => 'pending', 'ssl_attempts' => 0, 'ssl_checked_at' => null, 'ssl_note' => 'Waiting for the next check (within 2 minutes).']);
        self::audit('domain.ssl_retry', $d->domain);

        return back()->with('success', 'The server will check ' . $d->domain . ' again within 2 minutes.');
    }

    public function removeDomain(int $id, int $domainId)
    {
        $tenant = Tenant::findOrFail($id);
        $d = $tenant->domains()->findOrFail($domainId);
        abort_if($tenant->is_primary && $tenant->domains()->count() <= 1, 403);
        $d->delete();
        TenantManager::forgetHost($d->domain);
        self::audit('domain.removed', $tenant->slug, ['domain' => $d->domain]);

        return back()->with('success', $d->domain . ' removed.');
    }

    // ------------------------------------------------------------ subscriptions

    public function storeSubscription(Request $request, int $id)
    {
        $tenant = Tenant::findOrFail($id);
        $data = $request->validate([
            'plan_id' => 'required|exists:landlord.plans,id', 'cycle' => 'required|in:monthly,yearly', 'starts_on' => 'required|date',
            'amount' => 'required|numeric|min:0|max:10000000', 'status' => 'required|in:pending,paid',
            'payment_mode' => ['nullable', Rule::in(array_keys(Subscription::MODES))], 'payment_ref' => 'nullable|string|max:120', 'paid_on' => 'nullable|date', 'notes' => 'nullable|string|max:500',
        ]);
        $start = Carbon::parse($data['starts_on']);
        $end = $data['cycle'] === 'monthly' ? $start->copy()->addMonth()->subDay() : $start->copy()->addYear()->subDay();
        $sub = $tenant->subscriptions()->create($data + ['ends_on' => $end->toDateString(), 'created_by' => Auth::guard('platform')->id(),
            'paid_on' => $data['status'] === 'paid' ? ($data['paid_on'] ?? now('Asia/Kolkata')->toDateString()) : null]);
        if ($sub->status === 'paid') {
            self::applyPaid($tenant, $sub);
        }
        self::audit('subscription.added', $tenant->slug, ['id' => $sub->id, 'status' => $sub->status, 'amount' => $sub->amount]);

        return back()->with('success', 'Subscription recorded: ' . $start->format('d M Y') . ' to ' . $end->format('d M Y') . '.');
    }

    public function markPaid(Request $request, int $id, int $subId)
    {
        $tenant = Tenant::findOrFail($id);
        $sub = $tenant->subscriptions()->findOrFail($subId);
        $data = $request->validate(['payment_mode' => ['required', Rule::in(array_keys(Subscription::MODES))], 'payment_ref' => 'nullable|string|max:120', 'paid_on' => 'required|date']);
        $sub->update($data + ['status' => 'paid']);
        self::applyPaid($tenant, $sub);
        self::audit('subscription.paid', $tenant->slug, ['id' => $sub->id]);

        return back()->with('success', 'Marked as paid. Open until ' . $tenant->fresh()->paid_until->format('d M Y') . '.');
    }

    private static function applyPaid(Tenant $tenant, Subscription $sub): void
    {
        $until = $tenant->paid_until && $tenant->paid_until->gt($sub->ends_on) ? $tenant->paid_until : $sub->ends_on;
        $tenant->update(['status' => $tenant->status === 'cancelled' ? 'cancelled' : 'active', 'plan_id' => $sub->plan_id, 'paid_until' => $until, 'suspend_reason' => null]);
    }

    /** The payment screenshot an institute sent (private file). */
    public function proof(int $id, int $subId)
    {
        $tenant = Tenant::findOrFail($id);
        $sub = $tenant->subscriptions()->findOrFail($subId);
        $path = $sub->proof_path ? storage_path('app/platform/proofs/' . $sub->proof_path) : null;
        abort_unless($path && is_file($path) && str_starts_with(realpath($path), realpath(storage_path('app/platform/proofs'))), 404);

        return response()->file($path, ['X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'"]);
    }

    /** A payment proof that is wrong: the institute sees it as not accepted. */
    public function rejectProof(Request $request, int $id, int $subId)
    {
        $tenant = Tenant::findOrFail($id);
        $sub = $tenant->subscriptions()->where('status', 'pending')->findOrFail($subId);
        $reason = $request->validate(['reason' => 'required|string|max:200'])['reason'];
        $sub->update(['status' => 'cancelled', 'notes' => \Illuminate\Support\Str::limit('Not accepted: ' . $reason . ' | ' . $sub->notes, 495)]);
        self::audit('subscription.rejected', $tenant->slug, ['id' => $sub->id]);

        return back()->with('success', 'Payment marked as not accepted. The institute will see the reason on its "My plan" page.');
    }

    // ------------------------------------------------------------ institute email

    public function saveMail(Request $request, int $id)
    {
        $tenant = Tenant::findOrFail($id);
        abort_if($tenant->is_primary, 404);
        $data = $request->validate([
            'mail_from_address' => 'nullable|email|max:190', 'mail_host' => 'nullable|string|max:190|regex:/^[A-Za-z0-9.-]+$/',
            'mail_port' => 'nullable|integer|in:25,465,587,2525', 'mail_encryption' => 'nullable|in:tls,ssl',
            'mail_username' => 'nullable|string|max:190', 'mail_password' => 'nullable|string|max:190', 'clear_mail' => 'nullable|boolean',
        ]);
        if ($request->boolean('clear_mail')) {
            $tenant->update(array_fill_keys(['mail_from_address', 'mail_host', 'mail_port', 'mail_encryption', 'mail_username', 'mail_password'], null));
            self::audit('tenant.mail.cleared', $tenant->slug);

            return back()->with('success', "Own mail server removed. Emails go from the platform address with the institute's name.");
        }
        if (filled($data['mail_host'] ?? null) xor filled($data['mail_from_address'] ?? null)) {
            return back()->withInput()->with('failed', 'Fill both "Send from" and "Mail server", or leave both empty.');
        }
        $fill = collect($data)->except(['mail_password', 'clear_mail'])->all();
        if (filled($data['mail_password'] ?? null)) {
            $fill['mail_password'] = $data['mail_password'];   // empty = keep the saved one
        }
        $tenant->update($fill);
        self::audit('tenant.mail.saved', $tenant->slug, ['host' => $tenant->mail_host]);

        return back()->with('success', 'Email settings saved.');
    }

    /** Sends one short test email through the institute's settings to the signed-in super admin. */
    public function testMail(int $id)
    {
        $tenant = Tenant::with('domains')->findOrFail($id);
        abort_if($tenant->is_primary, 404);
        $to = Auth::guard('platform')->user()->email;
        $back = TenantManager::current();
        // Switching institutes drops the session services; this request keeps its own session.
        $keep = ['session' => app('session'), 'session.store' => app('session.store'), 'redirect' => app('redirect')];
        try {
            TenantManager::activate($tenant);
            $mailer = config('mail.default');
            \Illuminate\Support\Facades\Mail::raw('This is a test email for ' . $tenant->name . '. If you can read this, its email settings work.', function ($m) use ($to, $tenant) {
                $m->to($to)->subject('Test email - ' . $tenant->name);
            });
            $msg = $mailer === 'log' ? 'This copy only writes emails to the log (no real sending). Settings are saved.' : 'Test email sent to ' . $to . ' (' . ($mailer === 'tenant' ? 'own mail server' : 'platform mail server') . ').';
            $ok = true;
        } catch (Throwable $e) {
            $msg = 'Could not send: ' . \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $e->getMessage()), 200);
            $ok = false;
        } finally {
            if ($back) {
                TenantManager::activate($back);
            }
            foreach ($keep as $name => $service) {
                app()->instance($name, $service);
                \Illuminate\Support\Facades\Facade::clearResolvedInstance($name);
            }
        }
        self::audit('tenant.mail.test', $tenant->slug, ['ok' => $ok]);

        return back()->with($ok ? 'success' : 'failed', $msg);
    }

    // ------------------------------------------------------------ settings

    public function settings()
    {
        return view('platform.settings', ['pay' => \App\Models\Platform\PlatformSetting::payment(), 'keys' => \App\Models\Platform\PlatformSetting::PAYMENT_KEYS]);
    }

    public function saveSettings(Request $request)
    {
        $rules = array_fill_keys(array_keys(\App\Models\Platform\PlatformSetting::PAYMENT_KEYS), 'nullable|string|max:190');
        $rules['pay_note'] = 'nullable|string|max:600';
        $data = $request->validate($rules + ['qr' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048', 'remove_qr' => 'nullable|boolean']);
        foreach (array_keys(\App\Models\Platform\PlatformSetting::PAYMENT_KEYS) as $k) {
            \App\Models\Platform\PlatformSetting::put($k, $data[$k] ?? null);
        }
        $old = \App\Models\Platform\PlatformSetting::get('pay_qr');
        if ($request->hasFile('qr') || $request->boolean('remove_qr')) {
            if ($old && is_file(public_path($old))) {
                @unlink(public_path($old));
            }
            $new = null;
            if ($request->hasFile('qr')) {
                $f = $request->file('qr');
                $name = 'qr-' . \Illuminate\Support\Str::random(10) . '.' . strtolower($f->getClientOriginalExtension());
                $f->move(public_path('platform-assets'), $name);
                $new = 'platform-assets/' . $name;
            }
            \App\Models\Platform\PlatformSetting::put('pay_qr', $new);
        }
        self::audit('settings.payment');

        return back()->with('success', 'Payment details saved. Institutes see them on their "My plan" page.');
    }

    // ------------------------------------------------------------ plans

    public function plans()
    {
        return view('platform.plans', ['plans' => Plan::withCount('tenants')->orderBy('sort')->get(), 'limits' => Plan::LIMITS, 'features' => Plan::FEATURES]);
    }

    public function savePlan(Request $request, ?int $id = null)
    {
        $plan = $id ? Plan::findOrFail($id) : new Plan();
        $data = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:40', Rule::unique('landlord.plans', 'code')->ignore($plan->id)], 'name' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:190', 'price_monthly' => 'required|numeric|min:0', 'price_yearly' => 'required|numeric|min:0',
            'limits' => 'array', 'limits.*' => 'nullable|integer|min:0', 'features' => 'array', 'is_active' => 'nullable|boolean', 'sort' => 'nullable|integer|min:0',
        ]);
        $plan->fill([
            'code' => $data['code'], 'name' => $data['name'], 'tagline' => $data['tagline'] ?? null, 'price_monthly' => $data['price_monthly'], 'price_yearly' => $data['price_yearly'],
            'limits' => array_intersect_key(array_map(fn ($v) => $v === null || $v === '' ? null : (int) $v, $data['limits'] ?? []), Plan::LIMITS),
            'features' => array_fill_keys(array_intersect(array_keys($data['features'] ?? []), array_keys(Plan::FEATURES)), true),
            'is_active' => $request->boolean('is_active'), 'sort' => (int) ($data['sort'] ?? 0),
        ])->save();
        self::audit($id ? 'plan.updated' : 'plan.created', $plan->code);

        return back()->with('success', 'Plan "' . $plan->name . '" saved.');
    }

    // ------------------------------------------------------------ helpers

    /** Live numbers from the institute's own database. */
    public static function usage(Tenant $tenant): array
    {
        $out = ['students' => null, 'centres' => null, 'staff' => null, 'storage_mb' => null];
        try {
            config(['database.connections._usage' => array_merge(config('database.connections.mysql'), ['database' => $tenant->db_database])]);
            $c = DB::connection('_usage');
            $students = 0;
            foreach (['institutestudentpersonaldetails', 'oldstudents_fromnew_institute', 'oldstudents_fromnew_institute_22_26', 'online_applications', 'studentpersonaldetails', 'oldstudents_fromnew', 'oldstudents_fromnew_22_26'] as $t) {
                if (!$c->getSchemaBuilder()->hasTable($t)) {
                    continue;
                }
                $q = $c->table($t);
                if ($t === 'institutestudentpersonaldetails') {   // copies of approved online applications count once
                    $q->where(fn ($w) => $w->whereNull('application_no')->orWhereNotIn('application_no', $c->table('online_applications')->whereNotNull('online_applicant_applicstion_no')->select('online_applicant_applicstion_no')));
                }
                $students += $q->count();
            }
            $out['students'] = $students;
            $out['centres'] = $c->getSchemaBuilder()->hasTable('add_institute') ? $c->table('add_institute')->count() : 0;
            $out['staff'] = $c->getSchemaBuilder()->hasTable('staff_members') ? $c->table('staff_members')->count() : 0;
            $out['storage_mb'] = \App\Support\Tenancy\PlanLimits::storageMb($tenant);
        } catch (Throwable $e) {
            report($e);
        } finally {
            DB::purge('_usage');
        }

        return $out;
    }

    public static function audit(string $action, ?string $subject = null, array $meta = []): void
    {
        try {
            DB::connection('landlord')->table('platform_audit')->insert([
                'user_id' => Auth::guard('platform')->id(), 'action' => $action, 'subject' => $subject,
                'meta' => $meta ? json_encode($meta) : null, 'ip' => request()->ip(), 'created_at' => now('UTC'),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
