<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTopbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_panel_uses_the_site_style_topbar(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('site-topbar', false)
            ->assertSee('nastias-gallery-logo.png', false)
            ->assertSee('id="admin-theme-toggle"', false)
            ->assertSee('admin-toggle', false)
            ->assertSee('class="site-sidebar"', false)
            ->assertSee('fi-topbar-open-sidebar-btn', false);
    }
}
