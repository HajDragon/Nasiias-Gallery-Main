<?php

declare(strict_types=1);

namespace Tests\Security;

use App\Enums\UserRole;
use App\Filament\Resources\Artworks\Pages\ListArtworks;
use App\Models\Artwork;
use App\Models\Category;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\SubmitsArtworkForm;
use Tests\TestCase;

class ArtworkAuthorizationTest extends TestCase
{
    use RefreshDatabase;
    use SubmitsArtworkForm;

    public function test_regular_user_cannot_access_artwork_crud_in_admin(): void
    {
        // Arrange
        $user = User::factory()->create(['role' => UserRole::User]);

        // Act & Assert: List
        $response = $this->actingAs($user)->get('/admin/artworks');
        $response->assertForbidden();

        // Act & Assert: Create
        $response = $this->actingAs($user)->get('/admin/artworks/create');
        $response->assertForbidden();

        // Act & Assert: Edit
        $artwork = Artwork::factory()->create();
        $response = $this->actingAs($user)->get("/admin/artworks/{$artwork->id}/edit");
        $response->assertForbidden();
    }

    public function test_admin_can_manage_all_artworks(): void
    {
        // Arrange
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $category = Category::factory()->create();

        // Act & Assert: Create
        $response = $this->actingAs($admin)->get('/admin/artworks/create');
        $response->assertOk();

        // Act & Assert: List
        $response = $this->actingAs($admin)->get('/admin/artworks');
        $response->assertOk();

        // Act & Assert: Edit
        $artwork = Artwork::factory()->create(['category_id' => $category->id]);
        $response = $this->actingAs($admin)->get("/admin/artworks/{$artwork->id}/edit");
        $response->assertOk();
    }

    public function test_super_admin_has_full_access(): void
    {
        // Arrange
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);

        // Act
        $response = $this->actingAs($superAdmin)->get('/admin/artworks');

        // Assert
        $response->assertOk();
    }

    public function test_admin_can_delete_artwork(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
        $artwork = Artwork::factory()->create();

        Livewire::test(ListArtworks::class)->callTableAction(DeleteAction::class, $artwork);

        $this->assertModelMissing($artwork);
    }

    public function test_artwork_form_validation_enforced(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));

        $this->submitArtwork(['title' => ''])->assertHasFormErrors(['title']);
        $this->submitArtwork(['category_id' => null])->assertHasFormErrors(['category_id']);
        $this->submitArtwork(['file' => null])->assertHasFormErrors(['file']);

        $this->assertDatabaseCount('artworks', 0);
    }
}
