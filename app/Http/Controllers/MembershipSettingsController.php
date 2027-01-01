<?php

namespace App\Http\Controllers;

use App\Models\BankDetail;
use App\Models\MembershipSubmission;
use App\Support\IntlFee;
use App\Support\Membership;
use Illuminate\Http\Request;

/**
 * Membership fees, set by the office (Membership → membership settings).
 *
 * Two sets of amounts: one per membership category (Become a Member) and one
 * per application form (award nomination, honorary award, engagement,
 * community engagement, consultant, volunteer), which have no category.
 *
 * Anything left blank collects nothing and shows no payment step, so every form
 * keeps working exactly as it does today until the amounts are filled in. No fee
 * is assumed anywhere in the code: none exists in this project to copy.
 */
class MembershipSettingsController extends Controller
{
    public function show()
    {
        return view('membership.settings', [
            'fees' => Membership::feeTable(),
            'typeFees' => Membership::typeFeeTable(),
            'note' => Membership::paymentNote(),
            'intlRate' => IntlFee::rate(),
            'bank' => BankDetail::first(),
        ]);
    }

    public function save(Request $request)
    {
        $rules = [
            'payment_note' => 'nullable|string|max:500',
            // Rupees to one US dollar. Blank means no dollar figure is quoted.
            IntlFee::RATE_KEY => 'nullable|numeric|min:0|max:9999999.99',
        ];
        foreach (MembershipSubmission::CATEGORIES as $category) {
            // Blank clears the fee, which turns the payment step off again.
            $rules[Membership::feeKey($category)] = 'nullable|numeric|min:0|max:9999999.99';
        }
        foreach (array_keys(MembershipSubmission::TYPES) as $type) {
            $rules[Membership::typeFeeKey($type)] = 'nullable|numeric|min:0|max:9999999.99';
        }
        $data = $request->validate($rules, [
            '*.numeric' => 'A fee must be a number, or left blank to collect nothing.',
            '*.min' => 'A fee cannot be negative.',
        ]);

        $store = function (string $key) use ($data) {
            $value = $data[$key] ?? null;
            Membership::put($key, ($value === null || $value === '') ? null : (string) round((float) $value, 2));
        };
        foreach (MembershipSubmission::CATEGORIES as $category) {
            $store(Membership::feeKey($category));
        }
        foreach (array_keys(MembershipSubmission::TYPES) as $type) {
            $store(Membership::typeFeeKey($type));
        }
        $store(IntlFee::RATE_KEY);
        Membership::put('payment_note', $data['payment_note'] ?? null);

        return back()->with('success', 'Membership fees saved.');
    }
}
