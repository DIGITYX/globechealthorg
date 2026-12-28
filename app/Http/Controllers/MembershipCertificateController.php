<?php

namespace App\Http\Controllers;

use App\Models\MembershipSubmission;
use App\Support\Membership;
use Illuminate\Http\Request;

/**
 * The certificate an approved member or award recipient receives, and the public
 * page that confirms one is genuine.
 *
 * It is produced from the approved record on demand rather than written to a file,
 * the same way fellowship certificates work: approving an application is all that
 * is needed for the certificate to exist, and a correction to the record shows up
 * on the certificate immediately.
 */
class MembershipCertificateController extends Controller
{
    /** Admin view, for printing or sending on. */
    public function admin(int $id)
    {
        $m = MembershipSubmission::findOrFail($id);
        abort_unless(Membership::certified($m), 404, 'This application has no certificate: it is not an approved membership or award.');

        return view('membership.certificate', Membership::certificateData($m));
    }

    /**
     * The applicant's own copy. Reached only through the signed link handed out by
     * the status check, so an approved applicant can print their certificate without
     * an account - membership login does not exist yet - and nobody else can guess
     * the address.
     */
    public function mine(int $id)
    {
        return $this->admin($id);
    }

    /**
     * Public verification. Deliberately narrow: it confirms that a number belongs to
     * a real, current member and nothing more. No contact details, no documents, no
     * payment information.
     */
    public function verify(Request $request)
    {
        $no = strtoupper(trim((string) $request->query('no', '')));
        $m = null;
        if ($no !== '') {
            $m = MembershipSubmission::where('membership_no', $no)
                ->orWhere(fn ($q) => $q->where('reference', $no)->where('status', 'approved'))
                ->first();
            if ($m && !Membership::certified($m)) {
                $m = null;
            }
        }

        return view('membership.verify', ['no' => $no, 'm' => $m, 'searched' => $no !== '']);
    }
}
