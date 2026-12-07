<?php

namespace App\Filament\Resources\Artworks\Pages;

use App\Actions\ProcessArtworkImageAction;
use App\Filament\Resources\Artworks\ArtworkResource;
use App\Jobs\NotifySubscribersOfNewArtwork;
use App\Models\Artwork;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateArtwork extends CreateRecord
{
    protected static string $resource = ArtworkResource::class;

    // A photo that fails to process must not leave an artwork behind.
    protected ?bool $hasDatabaseTransactions = true;

    /**
     * Whether opted-in users should receive an email about this upload.
     */
    protected bool $notifySubscribers = true;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $this->notifySubscribers = (bool) ($data['notify_subscribers'] ?? true);
        unset($data['notify_subscribers']);

        $filePath = $data['file'] ?? null;
        unset($data['file']);

        if (empty($data['alt_text']) && ! empty($data['title'])) {
            $data['alt_text'] = (string) $data['title'];
        } elseif (empty($data['alt_text'])) {
            $data['alt_text'] = 'Artwork image';
        }

        $data['image_url'] ??= '';

        /** @var Artwork $artwork */
        $artwork = static::getModel()::create($data);

        if (is_string($filePath) && $filePath !== '') {
            app(ProcessArtworkImageAction::class)->executeFromDisk($artwork, $filePath);
        }

        return $artwork;
    }

    /**
     * Notify opted-in users that a new artwork has been uploaded.
     */
    protected function afterCreate(): void
    {
        if (! $this->notifySubscribers) {
            return;
        }

        /** @var Artwork $artwork */
        $artwork = $this->getRecord();

        NotifySubscribersOfNewArtwork::dispatch($artwork)->afterCommit();
    }
}
