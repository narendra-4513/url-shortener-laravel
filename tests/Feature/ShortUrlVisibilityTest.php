<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Role;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortUrlVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_see_short_urls_created_in_own_company(): void
    {
        // Create companies
        $companyA = Company::factory()->create();
        $companyB = Company::factory()->create();

        // Get Admin role
        $adminRole = Role::create([
    'name' => 'Admin',
]);


        // Create admin user in company A
        $admin = User::factory()->create([
            'company_id' => $companyA->id,
        ]);
        $admin->roles()->attach($adminRole);

        // Create short URLs
        $urlA = ShortUrl::factory()->create([
            'company_id' => $companyA->id,
            'created_by_user_id' => User::factory()->create()->id,
        ]);

        $urlB = ShortUrl::factory()->create([
            'company_id' => $companyB->id,
            'created_by_user_id' => User::factory()->create()->id,
        ]);

        // Act
        $response = $this->actingAs($admin)->get('/short-urls');

        // Assert
        $response->assertDontSee($urlA->code);
        $response->assertSee($urlB->code);
    }
}
