<?php

namespace App\Http\Controllers;

use App\Models\Pledge;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PledgeController extends Controller
{
    /**
     * Public pledge page: form section + certificate download section,
     * mirroring the online admission portal layout.
     */
    public function index()
    {
        $bankDetails = \App\Models\BankDetail::first();
        $pledgeAmount = \App\Models\PledgeSetting::amount();

        return view('studentsupport.pledge', compact('bankDetails', 'pledgeAmount'));
    }

    /**
     * Public pledge certificate download page: status check + download by
     * mobile number, kept separate from the pledge form page.
     */
    public function downloadPage()
    {
        return view('studentsupport.pledge-download');
    }

    /**
     * Store a new pledge application. Mobile number is globally unique while
     * the pledge is pending or approved; a rejected pledge frees the mobile
     * number so the person can re-apply.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|min:2',
                'father_name' => 'required|min:2',
                'mother_name' => 'required|min:2',
                'mobile_no' => [
                    'required', 'numeric', 'digits:10',
                    // Unique among pending/approved pledges; a rejected pledge frees the number
                    Rule::unique('pledges', 'mobile_no')->whereNotIn('status', ['rejected']),
                ],
                'email' => 'nullable|email',
                'nationality' => 'required',
                'dob' => 'required|date',
                'village' => 'required',
                'post' => 'required',
                'city' => 'required',
                'district' => 'required',
                'pin' => 'required|numeric|digits:6',
                'state' => 'required',
                'professional_qualification' => 'required',
                'pledge_field' => 'required',
                'gender' => 'required',
                'religion' => 'required',
                'profile_picture' => 'required|mimes:jpg,jpeg,png|max:100',
                'payment_mode' => 'required|in:qr,bank_transfer',
                'payment_transaction_id' => [
                    'required_if:payment_mode,bank_transfer', 'nullable', 'string', 'max:100',
                    // Unique among pending/approved pledges; a rejected pledge frees the transaction id
                    Rule::unique('pledges', 'payment_transaction_id')->whereNotIn('status', ['rejected']),
                ],
                'payment_document' => 'required|mimes:png,jpg,jpeg,pdf|max:100',
            ],
            [
                'name.required' => 'Please enter your name.',
                'name.min' => 'Please enter your full name.',
                'father_name.required' => "Please enter your father's name.",
                'father_name.min' => "Please enter your father's full name.",
                'mother_name.required' => "Please enter your mother's name.",
                'mother_name.min' => "Please enter your mother's full name.",
                'mobile_no.required' => 'Please enter your mobile number.',
                'mobile_no.numeric' => 'Mobile number should be numeric.',
                'mobile_no.digits' => 'Please enter your 10 digit mobile number.',
                'mobile_no.unique' => 'This mobile number has already been used for a pledge.',
                'email.email' => 'Please enter a valid email address.',
                'nationality.required' => 'Please select your nationality.',
                'dob.required' => 'Please select your date of birth.',
                'dob.date' => 'Please enter a valid date of birth.',
                'village.required' => 'Please enter your village.',
                'post.required' => 'Please enter your post office.',
                'city.required' => 'Please enter your city.',
                'district.required' => 'Please enter your district.',
                'pin.required' => 'Please enter your pin code.',
                'pin.numeric' => 'Pin code should be numeric.',
                'pin.digits' => 'Please enter a valid 6 digit pin code.',
                'state.required' => 'Please select your state.',
                'professional_qualification.required' => 'Please enter your professional qualification.',
                'pledge_field.required' => 'Please select your pledge field.',
                'gender.required' => 'Please select your gender.',
                'religion.required' => 'Please select your religion.',
                'profile_picture.required' => 'Please upload your profile picture.',
                'profile_picture.mimes' => 'Profile picture must be a JPG, JPEG or PNG image.',
                'profile_picture.max' => 'Profile picture size should not be more than 100 KB.',
                'payment_mode.required' => 'Please select a payment option.',
                'payment_mode.in' => 'Invalid payment mode.',
                'payment_transaction_id.required_if' => 'Please enter Transaction ID / UTR Number.',
                'payment_transaction_id.max' => 'Transaction ID / UTR Number should not exceed 100 characters.',
                'payment_transaction_id.unique' => 'This Transaction ID / UTR Number has already been used. Please enter a valid one.',
                'payment_document.required' => 'Please upload payment screenshot/receipt.',
                'payment_document.mimes' => 'Payment document must be PNG, JPG, JPEG, or PDF.',
                'payment_document.max' => 'Payment document size must not exceed 100 KB.',
            ],
        );

        $data = [
            'pledge_no' => $this->uniquePledgeNo(),
            'name' => $validated['name'],
            'father_name' => $validated['father_name'],
            'mother_name' => $validated['mother_name'],
            'mobile_no' => $validated['mobile_no'],
            'email' => $validated['email'] ?? null,
            'nationality' => $validated['nationality'],
            'dob' => $validated['dob'],
            'village' => $validated['village'],
            'post' => $validated['post'],
            'city' => $validated['city'],
            'district' => $validated['district'],
            'pin' => $validated['pin'],
            'state' => $validated['state'],
            'professional_qualification' => $validated['professional_qualification'],
            'pledge_field' => $validated['pledge_field'],
            'gender' => $validated['gender'],
            'religion' => $validated['religion'],
            'payment_mode' => $validated['payment_mode'],
            'payment_transaction_id' => $validated['payment_transaction_id'] ?? null,
            'payment_status' => 'submitted',
            'status' => 'pending',
        ];

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('pledges', 'public');
        }

        if ($request->hasFile('payment_document')) {
            $data['payment_document'] = $request->file('payment_document')->store('pledges', 'public');
        }

        Pledge::create($data);

        \App\Support\FormNotifier::submitted('pledge', [
            'Pledge no.' => $data['pledge_no'],
            'Name' => $data['name'],
            'Mobile' => $data['mobile_no'],
            'Email' => $data['email'] ?? null,
            'District / state' => $data['district'] . ', ' . $data['state'],
            'Pledge field' => $data['pledge_field'],
            'Payment' => $data['payment_mode'] . ($data['payment_transaction_id'] ? ' / ' . $data['payment_transaction_id'] : ''),
        ], $data['email'] ?? null, $data['name'], $data['pledge_no']);

        return back()->with('pledge_success', 'Your pledge has been submitted successfully! Please wait for admin approval. After approval you can download your certificate from the Download Certificate page using your mobile number.');
    }

    /**
     * AJAX: check pledge status + certificate availability by mobile number.
     */
    public function statusCheck(Request $request)
    {
        $request->validate(
            ['mobile_no' => 'required|numeric|digits:10'],
            [
                'mobile_no.required' => 'Please enter your mobile number.',
                'mobile_no.numeric' => 'Mobile number should be numeric.',
                'mobile_no.digits' => 'Please enter your 10 digit mobile number.',
            ],
        );

        $pledge = Pledge::where('mobile_no', $request->mobile_no)->first();

        if (!$pledge) {
            return response()->json([
                'status' => 404,
                'message' => 'No pledge found with this mobile number.',
            ], 404);
        }

        if ($pledge->status === 'rejected') {
            return response()->json([
                'status' => 200,
                'state' => 'rejected',
                'message' => 'Your pledge was rejected.',
                'reason' => $pledge->rejected_reason,
            ]);
        }

        if ($pledge->status === 'approved') {
            return response()->json([
                'status' => 200,
                'state' => 'approved',
                'message' => 'Congratulations! Your pledge is approved. You can download your certificate below.',
                'pledge_no' => $pledge->pledge_no,
                'name' => $pledge->name,
                'download_url' => route('pledge-certificate-download', $pledge->mobile_no),
            ]);
        }

        return response()->json([
            'status' => 200,
            'state' => 'pending',
            'message' => 'Your pledge is pending approval.',
            'pledge_no' => $pledge->pledge_no,
        ]);
    }

    /**
     * Download the approved pledge certificate PDF (guarded by mobile number
     * so only approved pledges can be downloaded).
     */
    public function downloadCertificate(string $mobileNo)
    {
        $pledge = Pledge::where('mobile_no', $mobileNo)->where('status', 'approved')->first();

        if (!$pledge) {
            return back()->with('pledge_error', 'No approved pledge certificate found for this mobile number.');
        }

        $logoBase64 = $this->imageBase64(public_path('assets/images/logo.png'));
        $photoBase64 = $pledge->profile_picture
            ? $this->imageBase64(Storage::disk('public')->path($pledge->profile_picture))
            : null;

        $pdf = Pdf::loadView('studentsupport.pledge-certificate-pdf', [
            'pledge' => $pledge,
            'logoBase64' => $logoBase64,
            'photoBase64' => $photoBase64,
            'currentDate' => date('d-m-Y'),
        ]);
        $pdf->setPaper('A4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="pledge-certificate-' . $pledge->pledge_no . '.pdf"',
        ]);
    }

    /**
     * Helper: base64-encode a local image for embedding in the PDF.
     */
    private function imageBase64(string $path): ?string
    {
        if (!file_exists($path)) {
            return null;
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext;

        return 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }

    /**
     * Generate a unique pledge number: PLD + 7 random digits (10 characters total).
     */
    private function uniquePledgeNo(): string
    {
        do {
            $no = 'PLD' . random_int(1000000, 9999999);
        } while (Pledge::where('pledge_no', $no)->exists());

        return $no;
    }
}
