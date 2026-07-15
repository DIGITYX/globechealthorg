<?php

namespace Tests\Feature;

use App\Models\AddInstitute;
use App\Models\Admin;
use App\Models\InstituteRenewalPlan;
use App\Models\InstituteRenewalRequest;
use App\Models\InstituteWallet;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstituteRenewalFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $institute;
    protected $admin;
    protected $walletService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        $this->walletService = new WalletService();
        
        // Create test institute
        $this->institute = AddInstitute::create([
            'institute_name' => 'Test Institute',
            'institute_email' => 'test@institute.com',
            'institute_date' => now(),
            'institute_end_date' => now()->addYear(),
            'password' => bcrypt('password'),
            'password_show' => 'password',
            'institute_code' => 'TST001',
            'institute_logo' => null,
            'institute_phone' => '1234567890',
            'institute_address' => 'Test Address',
            'institute_years' => 4,
            'institute_status' => 'active',
        ]);
        
        // Create admin user
        $this->admin = Admin::create([
            'adminemail' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);
        
        // Create institute wallet with balance
        $wallet = new InstituteWallet();
        $wallet->institute_id = $this->institute->id;
        $wallet->balance = 50000;
        $wallet->save();
        
        // Create renewal plans
        InstituteRenewalPlan::create(['duration_years' => 1, 'price' => 5000, 'status' => 'active']);
        InstituteRenewalPlan::create(['duration_years' => 2, 'price' => 9000, 'status' => 'active']);
        InstituteRenewalPlan::create(['duration_years' => 3, 'price' => 12000, 'status' => 'active']);
    }

    /** @test */
    public function test_admin_can_fetch_renewal_plans()
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->getJson('/admin/renewal/plans');

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'plans']);
        
        $this->assertCount(3, $response['plans']);
    }

    /** @test */
    public function test_admin_can_update_renewal_plans()
    {
        $newPlans = [
            ['duration_years' => 1, 'price' => 6000],
            ['duration_years' => 2, 'price' => 10000],
        ];

        $response = $this->actingAs($this->admin, 'admin')
            ->postJson('/admin/renewal/plans', ['plans' => $newPlans]);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'message']);
        
        $this->assertDatabaseHas('institute_renewal_plans', [
            'duration_years' => 1,
            'price' => 6000,
        ]);
    }

    /** @test */
    public function test_institute_can_fetch_renewal_info()
    {
        $response = $this->actingAs($this->institute, 'center')
            ->getJson('/institute/renewal/info');

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'institute', 'plans']);
        
        $this->assertEquals($this->institute->id, $response['institute']['id']);
        $this->assertEquals(50000, $response['institute']['wallet_balance']);
        $this->assertCount(3, $response['plans']);
    }

    /** @test */
    public function test_institute_can_request_renewal()
    {
        $response = $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);

        $response->assertStatus(201)
            ->assertJsonStructure(['status', 'message']);
        
        $this->assertDatabaseHas('institute_renewal_requests', [
            'institute_id' => $this->institute->id,
            'duration_years' => 1,
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function test_institute_cannot_have_multiple_pending_requests()
    {
        // Submit first request
        $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);
        
        // Try to submit second request
        $response = $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 2]);

        $response->assertStatus(400)
            ->assertJsonStructure(['status', 'message']);
    }

    /** @test */
    public function test_admin_can_fetch_pending_renewal_requests()
    {
        // Create a renewal request
        $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);
        
        $response = $this->actingAs($this->admin, 'admin')
            ->getJson('/admin/renewal/requests');

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'requests']);
        
        $this->assertCount(1, $response['requests']);
    }

    /** @test */
    public function test_admin_can_approve_renewal_request_with_sufficient_balance()
    {
        // Create a renewal request
        $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);
        
        $request = InstituteRenewalRequest::first();
        
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson("/admin/renewal/requests/{$request->id}/approve", ['admin_note' => 'Approved']);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'message']);
        
        // Verify request is approved
        $request->refresh();
        $this->assertEquals('approved', $request->status);
        $this->assertNotNull($request->new_expiry_date);
        
        // Verify wallet was debited
        $wallet = $this->institute->wallet()->first();
        $this->assertEquals(45000, $wallet->balance);
    }

    /** @test */
    public function test_admin_cannot_approve_renewal_with_insufficient_balance()
    {
        // Set wallet balance to low amount
        $wallet = $this->institute->wallet()->first();
        $wallet->balance = 2000; // Less than 5000 needed for 1 year renewal
        $wallet->save();
        
        // Create a renewal request
        $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);
        
        $request = InstituteRenewalRequest::first();
        
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson("/admin/renewal/requests/{$request->id}/approve", ['admin_note' => 'Approved']);

        $response->assertStatus(400)
            ->assertJsonStructure(['status', 'message']);
        
        // Verify request is still pending
        $request->refresh();
        $this->assertEquals('pending', $request->status);
    }

    /** @test */
    public function test_admin_can_reject_renewal_request()
    {
        // Create a renewal request
        $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);
        
        $request = InstituteRenewalRequest::first();
        
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson("/admin/renewal/requests/{$request->id}/reject", ['admin_note' => 'Needs verification']);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'message']);
        
        // Verify request is rejected
        $request->refresh();
        $this->assertEquals('rejected', $request->status);
        $this->assertEquals('Needs verification', $request->admin_note);
    }

    /** @test */
    public function test_institute_can_view_renewal_history()
    {
        // Create multiple renewal requests
        $this->actingAs($this->institute, 'center')
            ->postJson('/institute/renewal/request', ['duration_years' => 1]);
        
        $request = InstituteRenewalRequest::first();
        
        // Approve the request
        $this->actingAs($this->admin, 'admin')
            ->postJson("/admin/renewal/requests/{$request->id}/approve", ['admin_note' => 'Approved']);
        
        // Fetch history
        $response = $this->actingAs($this->institute, 'center')
            ->getJson('/institute/renewal/history');

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'history']);
        
        $this->assertCount(1, $response['history']);
        $this->assertEquals('approved', $response['history'][0]['status']);
    }
}
