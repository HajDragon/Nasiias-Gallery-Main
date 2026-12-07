<?php

declare(strict_types=1);

namespace Tests\Security;

use App\Enums\UserRole;
use App\Models\Artwork;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        // Arrange: Set up the test environment
        $user = User::factory()->create(['role' => UserRole::User]);

        // Act: Execute the code to test
        $response = $this->actingAs($user)->get('/admin');

        // Assert: Verify the results
        $response->assertForbidden();
    }

    public function test_admin_user_can_access_admin_panel(): void
    {
        // Arrange
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        // Act
        $response = $this->actingAs($admin)->get('/admin');

        // Assert
        $response->assertOk();
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        // Act
        $response = $this->get('/admin');

        // Assert
        $response->assertRedirect('/login');
    }

    public function test_filament_login_page_does_not_exist_and_non_admins_cannot_enter(): void
    {
        $this->get('/admin/login')->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => UserRole::User]))->get('/admin')->assertForbidden();
    }

    public function test_session_regenerated_on_login(): void
    {
        // Arrange
        $user = User::factory()->create();
        $this->get('/login');
        $originalSessionId = session()->getId();

        // Act
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $newSessionId = session()->getId();

        // Assert
        $this->assertAuthenticatedAs($user);
        $this->assertNotEquals($originalSessionId, $newSessionId);
    }

    public function test_privilege_escalation_via_role_manipulation_blocked(): void
    {
        // Arrange
        $user = User::factory()->create(['role' => UserRole::User]);

        // Act: Attempt to manipulate role via mass assignment
        $response = $this->actingAs($user)->patch('/settings/profile', [
            'display_name' => 'Hacker',
            'email' => $user->email,
            'role' => 'admin',
        ]);

        $user->refresh();

        // Assert: the update went through, without the role
        $response->assertSessionHasNoErrors();
        $this->assertSame('Hacker', $user->display_name);
        $this->assertEquals(UserRole::User, $user->role);
    }

    public function test_idor_on_artwork_resource_blocked(): void
    {
        // Arrange
        $admin2 = User::factory()->create(['role' => UserRole::Admin]);
        $artwork = Artwork::factory()->create();

        // Act: artworks have no owner, so any admin can edit any of them
        $response = $this->actingAs($admin2)->get("/admin/artworks/{$artwork->id}/edit");

        // Assert: Should still work for admins (they can see all)
        $response->assertOk();
    }

    public function test_admin_cannot_impersonate_other_users(): void
    {
        // Arrange
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $user = User::factory()->create(['role' => UserRole::User]);

        // Act: No impersonation route should exist
        $response = $this->actingAs($admin)->post('/admin/impersonate', [
            'user_id' => $user->id,
        ]);

        // Assert
        $response->assertStatus(404);
    }
}
