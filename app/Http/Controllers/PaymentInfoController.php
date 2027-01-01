<?php

namespace App\Http\Controllers;

use App\Models\BankDetail;
use App\Support\Razorpay;

/**
 * "How to pay" - the Council's official payment channels, in one public place.
 *
 * Deliberately not a box that takes any amount. Every payment this Council
 * collects belongs to something - an application, an enrollment, an exam form, a
 * wallet - and is recorded against it, so this page sends a visitor to the flow
 * that will record theirs rather than taking money with nothing attached. Its
 * other job is to be the page a family can check against: these bank details and
 * no others.
 */
class PaymentInfoController extends Controller
{
    public function index()
    {
        return view('pay-online', [
            'bank' => BankDetail::first(),
            'online' => Razorpay::enabled(),
            'testMode' => Razorpay::enabled() && Razorpay::testMode(),
            'portalFee' => (float) config('portal.activation_fee'),
        ]);
    }
}
