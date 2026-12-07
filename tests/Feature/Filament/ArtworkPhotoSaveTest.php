<?php

namespace Tests\Feature\Filament;

use App\Actions\ProcessArtworkImageAction;
use App\Enums\UserRole;
use App\Filament\Resources\Artworks\Pages\CreateArtwork;
use App\Filament\Resources\Artworks\Pages\EditArtwork;
use App\Models\Artwork;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsEditedPhotoPayloads;
use Tests\TestCase;

class ArtworkPhotoSaveTest extends TestCase
{
    use BuildsEditedPhotoPayloads;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Queue::fake();

        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    }

    /**
     * Browsers that cannot encode WebP hand the editor a PNG instead.
     *
     * @return array<string, array{string, string}>
     */
    public static function formats(): array
    {
        return [
            'webp' => ['webp', 'webp'],
            'png' => ['png', 'png'],
            'jpeg' => ['jpeg', 'jpg'],
            'gif' => ['gif', 'gif'],
        ];
    }

    #[DataProvider('formats')]
    public function test_photo_is_stored_with_the_extension_of_its_contents(string $format, string $extension): void
    {
        $this->createArtwork($this->editedPhotoPayload($format, 200, 200))->assertHasNoFormErrors();

        $artwork = Artwork::sole();

        $this->assertStringEndsWith(".{$extension}", $artwork->getFirstMedia('images')->file_name);
        $this->assertNotSame('', $artwork->image_url);
    }

    public function test_a_failing_photo_does_not_leave_a_new_artwork_behind(): void
    {
        $this->failImageProcessing();

        $this->createArtwork($this->editedPhotoPayload(width: 200, height: 200))->assertHasErrors('image');

        $this->assertDatabaseCount('artworks', 0);
    }

    public function test_a_failing_photo_does_not_half_update_an_artwork(): void
    {
        $artwork = Artwork::factory()->create(['title' => 'Before']);

        $this->failImageProcessing();

        Livewire::test(EditArtwork::class, ['record' => $artwork->getRouteKey()])
            ->fillForm(['title' => 'After', 'file' => $this->editedPhotoPayload(width: 200, height: 200)])
            ->call('save')
            ->assertHasErrors('image');

        $this->assertSame('Before', $artwork->refresh()->title);
    }

    private function createArtwork(string $photo): Testable
    {
        return Livewire::test(CreateArtwork::class)
            ->fillForm([
                'title' => 'Test',
                'category_id' => Category::factory()->create()->id,
                'description' => 'Test',
                'file' => $photo,
            ])
            ->call('create');
    }

    private function failImageProcessing(): void
    {
        $this->partialMock(ProcessArtworkImageAction::class)
            ->shouldReceive('execute')
            ->andThrow(ValidationException::withMessages(['image' => 'Broken photo.']));
    }
}
