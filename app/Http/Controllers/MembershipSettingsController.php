<?php

namespace App\Http\Controllers;

use App\Models\BankDetail;
use App\Models\MembershipSubmission;
use App\Support\Membership;
use Illuminate\Http\Request;

/**
 * Membership fees, set by the office (Membership → membership settings).
 *
 * The public Become a Member form reads these. A category left blank collects
 * nothing and shows no payment step, so membership keeps working exactly as it
 * does today until the amounts are filled in. No fee is assumed anywhere in the
 * code: none exists in this project to copy.
 */
class MembershipSettingsController extends Controller
{
    public function show()
    {
        return view('membership.settings', [
            'fees' => Membership::feeTable(),
            'note' => Membership::paymentNote(),
            'bank' => BankDetail::first(),
        ]);
    }

    public function save(Request $request)
    {
        $rules = ['payment_note' => 'nullable|string|max:500'];
        foreach (MembershipSubmission::CATEGORIES as $category) {
            // Blank clears the fee, which turns the payment step off again.
            $rules[Membership::feeKey($category)] = 'nullable|numeric|min:0|max:9999999.99';
        }
        $data = $request->validate($rules, [
            '*.numeric' => 'A fee must be a number, or left blank to collect nothing.',
            '*.min' => 'A fee cannot be negative.',
        ]);

        foreach (MembershipSubmission::CATEGORIES as $category) {
            $key = Membership::feeKey($category);
            $value = $data[$key] ?? null;
            Membership::put($key, ($value === null || $value === '') ? null : (string) round((float) $value, 2));
        }
        Membership::put('payment_note', $data['payment_note'] ?? null);

        return back()->with('success', 'Membership fees saved.');
    }
}
