<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * The accreditation strip on NEW-STUDENT documents (semester marksheet,
 * certificate, transcript, GAHSC document, ledger) is shared by every view
 * through verification/_accreditation-logos. It carries the student ID card's
 * badge-block design — "RECOGNISED & AFFILIATED" label, three bordered logo
 * badges and the website line — while keeping the aria-label the surrounding
 * verification strip depends on.
 */
class AccreditationStripTest extends TestCase
{
    public function test_strip_renders_the_id_card_badge_design(): void
    {
        $html = view('verification._accreditation-logos')->render();

        $this->assertStringContainsString('aria-label="Accreditation and affiliation"', $html);
        $this->assertStringContainsString('RECOGNISED &amp; AFFILIATED', $html);

        // Three bordered badges, one per logo, in the ID card's order.
        $this->assertSame(3, substr_count($html, 'class="badge"'));
        $this->assertStringContainsString('assets/images/skill.png', $html);
        $this->assertStringContainsString('assets/images/ncvet.png', $html);
        $this->assertStringContainsString('assets/images/iso.png', $html);

        // Website line with the globe icon: the configured site when the council
        // publishes one, otherwise the hard-coded fallback.
        $this->assertStringContainsString('class="website"', $html);
        $adminInfo = \App\Models\AdminInfo::first();
        $expectedSite = ($adminInfo && $adminInfo->is_active && $adminInfo->website)
            ? $adminInfo->website
            : 'www.globechealth.ac.in';
        $this->assertStringContainsString($expectedSite, $html);
    }

    public function test_badge_box_follows_the_size_passed_by_the_document(): void
    {
        $default = view('verification._accreditation-logos')->render();
        $this->assertStringContainsString('width: 56px', $default);

        $marksheetStrip = view('verification._accreditation-logos', ['accredSize' => 65])->render();
        $this->assertStringContainsString('width: 65px', $marksheetStrip);
        $this->assertStringContainsString('height: 65px', $marksheetStrip);
    }

    public function test_marksheet_and_certificate_still_include_the_strip(): void
    {
        $marksheet = file_get_contents(resource_path('views/admindashboard/marksheet-semester-view-approved.blade.php'));
        $certificate = file_get_contents(resource_path('views/admindashboard/institute-student-certificate.blade.php'));

        $this->assertStringContainsString("@include('verification._accreditation-logos'", $marksheet);
        $this->assertStringContainsString("@include('verification._accreditation-logos'", $certificate);
    }

    public function test_marksheet_view_page_renders_the_badge_block(): void
    {
        $admin = \App\Models\Admin::first();
        if (! $admin) {
            $this->markTestSkipped('No admin account in the database.');
        }
        $semesterId = (int) \App\Models\MarksheetSemester::max('id');
        if (! $semesterId) {
            $this->markTestSkipped('No semester marksheet in the database.');
        }

        $this->actingAs($admin, 'admin');
        $html = $this->get('/admin/institute-marksheet/semester/view/' . $semesterId)
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('aria-label="Accreditation and affiliation"', $html);
        $this->assertStringContainsString('RECOGNISED &amp; AFFILIATED', $html);
        $this->assertStringContainsString('assets/images/skill.png', $html);
        $this->assertStringContainsString('assets/images/ncvet.png', $html);
        $this->assertStringContainsString('assets/images/iso.png', $html);
    }
}
