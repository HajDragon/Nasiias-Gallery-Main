<?php

namespace Tests\Concerns;

use App\Filament\Resources\Artworks\Pages\CreateArtwork;
use App\Models\Category;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/**
 * The admin panel saves artworks through Livewire; there is no POST route.
 */
trait SubmitsArtworkForm
{
    use BuildsEditedPhotoPayloads;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function submitArtwork(array $data = []): Testable
    {
        return Livewire::test(CreateArtwork::class)
            ->fillForm($data + [
                'title' => 'Test',
                'category_id' => Category::factory()->create()->id,
                'description' => 'Test',
                'file' => $this->editedPhotoPayload(width: 200, height: 200),
            ])
            ->call('create');
    }
}
