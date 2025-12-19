<?php

namespace Tests\Feature\View;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewContractTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function patient_dashboard_enforces_view_contract()
    {
        $user = User::factory()->create(['role' => UserRole::PATIENT]);
        $user->patientProfile()->create();

        $response = $this->actingAs($user)
            ->get(route('patient.dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboards.patient');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['user'])
                && isset($vm['profile'])
                && isset($vm['pendingReviews']);
        });
    }

    /** @test */
    public function resource_person_dashboard_enforces_view_contract()
    {
        $user = User::factory()->create(['role' => UserRole::RESOURCE_PERSON]);
        $user->resourcePersonProfile()->create([
            'bio' => 'Test bio',
        ]);

        $response = $this->actingAs($user)
            ->get(route('resource-person.dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboards.resource-person');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['user'])
                && isset($vm['profile']);
        });
    }

    /** @test */
    public function admin_dashboard_enforces_view_contract()
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboards.admin');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['user'])
                && isset($vm['stats']);
        });
    }

    /** @test */
    public function login_page_uses_auth_layout()
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertViewIs('auth.login');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title']);
        });
    }

    /** @test */
    public function register_page_uses_auth_layout()
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertViewIs('auth.register');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title']);
        });
    }

    /** @test */
    public function admin_analytics_page_enforces_contract()
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $response = $this->actingAs($admin)
            ->get(route('admin.analytics'));

        $response->assertOk();
        $response->assertViewIs('admin.analytics.index');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['stats'])
                && isset($vm['userGrowth'])
                && isset($vm['bookingTrends']);
        });
    }

    /** @test */
    public function patient_profile_edit_enforces_contract()
    {
        $user = User::factory()->create(['role' => UserRole::PATIENT]);
        $user->patientProfile()->create();

        $response = $this->actingAs($user)
            ->get(route('patient.profile.edit'));

        $response->assertOk();
        $response->assertViewIs('patient.profile.edit');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['profile'])
                && isset($vm['ageRanges'])
                && isset($vm['availableConcerns']);
        });
    }

    /** @test */
    public function resource_person_profile_edit_enforces_contract()
    {
        $user = User::factory()->create(['role' => UserRole::RESOURCE_PERSON]);

        $response = $this->actingAs($user)
            ->get(route('resource-person.profile.edit'));

        $response->assertOk();
        $response->assertViewIs('resource-person.profile.edit');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['profile']);
        });
    }

    /** @test */
    public function admin_users_index_enforces_contract()
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertViewIs('admin.users.index');
        $response->assertViewHas('vm', function ($vm) {
            return isset($vm['title'])
                && isset($vm['users'])
                && isset($vm['totalUsers']);
        });
    }

    /** @test */
    public function navigation_composer_provides_required_data()
    {
        $user = User::factory()->create(['role' => UserRole::PATIENT]);
        $user->patientProfile()->create();

        $response = $this->actingAs($user)
            ->get(route('patient.dashboard'));

        $response->assertOk();
        $response->assertViewHas('currentUser');
        $response->assertViewHas('isAuthenticated');
    }
}
