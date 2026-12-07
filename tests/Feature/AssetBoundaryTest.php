<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetBoundaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_keeps_its_own_styles_after_public_styles_are_separated(): void
    {
        // Arrange: the application has distinct public and Filament entry points.
        // Act: render each document through the normal HTTP stack.
        $public = $this->get('/');
        $admin = $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))->get('/admin');

        // Assert: Filament retains its registered stylesheet and custom font/theme layer.
        $public->assertOk()->assertDontSee('/css/filament/filament/app.css', false);
        $admin->assertOk()->assertSee('/css/filament/filament/app.css', false)->assertSee('/css/nastia.css', false);
    }

    public function test_public_site_and_admin_share_the_page_transitions(): void
    {
        $public = $this->get('/');
        $admin = $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))->get('/admin');

        $public->assertSee('@view-transition', false)->assertSee('window.animatesTo', false);
        $admin->assertSee('@view-transition', false)->assertSee('window.animatesTo', false);
    }
}
