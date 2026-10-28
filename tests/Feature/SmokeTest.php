<?php

namespace Tests\Feature;

use App\Services\SeatAvailabilityService;
use Tests\TestCase;

/**
 * Smoke test — the app boots, the public site renders and the seat-limit service
 * answers without touching any data. Run it with:
 *
 *     php artisan test --testsuite=Feature --filter=SmokeTest
 *
 * Nothing here writes to the database, so it is safe to run against the live DB.
 */
class SmokeTest extends TestCase
{
    /**
     * Public pages that must render (no 4xx/5xx).
     *
     * @return array<string, array{0: string}>
     */
    public static function publicPagesProvider(): array
    {
        $paths = [
            '/',
            'accreditations-affiliations',
            'admission-process',
            'alumni-network',
            'annual-events-celebrations',
            'award-nomination',
            'awards-recognition',
            'awareness-programs',
            'become-a-member',
            'become-a-volunteer',
            'blogs',
            'careers',
            'certification-verification',
            'certifications-examinations',
            'code-of-conduct',
            'community-outreach-programs',
            'contact-us',
            'courses',
            'cultural-sports-activities',
            'digital-library',
            'director-message',
            'disclaimer',
            'employer-registration',
            'faculty-mentors',
            'faqs-support',
            'global-connect',
            'honorary-awards',
            'industry-collaborations',
            'internships-practical-training',
            'join-as-consultant',
            'member-engagement',
            'social-community-engagement',
        ];

        $cases = [];
        foreach ($paths as $path) {
            $cases[$path] = [$path];
        }

        return $cases;
    }

    /**
     * @dataProvider publicPagesProvider
     */
    public function test_public_page_renders(string $path): void
    {
        $response = $this->get('/' . ltrim($path, '/'));

        $response->assertStatus(200);
        $this->assertNotEmpty($response->getContent(), $path . ' returned an empty body.');
    }

    public function test_home_page_has_the_site_shell(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Globe Allied', false);
    }

    /**
     * The seat-limit service is the single source of truth for admission seats;
     * a batch that has no seat row must report itself as not configured, and the
     * lookup must not fail on an unknown course.
     */
    public function test_seat_service_reports_an_unconfigured_batch_safely(): void
    {
        foreach ([
            SeatAvailabilityService::NEW_STUDENT,
            SeatAvailabilityService::OLD_STUDENT,
            SeatAvailabilityService::STUDENT_226,
        ] as $section) {
            $state = SeatAvailabilityService::resolve($section, 'ZZ-SMOKE-UNKNOWN-COURSE', '2099-2100', 'January');

            $this->assertFalse($state['configured'], $section . ': an unknown course batch must not be "configured".');
            $this->assertFalse($state['full'], $section . ': an unknown course batch must not report "full".');
            $this->assertIsString($state['message']);
        }
    }

    public function test_seat_service_ignores_a_missing_course(): void
    {
        $state = SeatAvailabilityService::resolve(SeatAvailabilityService::OLD_STUDENT, null, '2099-2100', 'January');

        $this->assertFalse($state['configured']);
        $this->assertFalse($state['full']);
    }
}
