<?php

declare(strict_types=1);

namespace Tests\Security;

use App\Enums\UserRole;
use App\Models\Artwork;
use App\Models\User;
use App\Rules\ValidArtworkImage;
use App\Rules\ValidArtworkImagePayload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\Concerns\SubmitsArtworkForm;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;
    use SubmitsArtworkForm;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    }

    private function assertUploadRejected(string $payload): void
    {
        $this->submitArtwork(['file' => $payload])->assertHasFormErrors(['file']);

        $this->assertDatabaseCount('artworks', 0);
    }

    private function dataUri(string $bytes, string $type = 'image/webp'): string
    {
        return "data:{$type};base64,".base64_encode($bytes);
    }

    public function test_invalid_mime_type_rejected(): void
    {
        $files = [
            'image/svg+xml' => '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>',
            'text/html' => '<html><script>alert(1)</script></html>',
            'application/pdf' => '%PDF-1.7',
            'application/zip' => "PK\x03\x04",
        ];

        foreach ($files as $type => $content) {
            $this->assertUploadRejected($this->dataUri($content, $type));
        }
    }

    public function test_executable_file_rejected(): void
    {
        foreach (['<?php echo "hacked"; ?>', "#!/bin/bash\necho hacked"] as $script) {
            // Declared as an image, but the bytes are what count.
            $this->assertUploadRejected($this->dataUri($script));
        }

        foreach (['php', 'phtml', 'phar', 'cgi'] as $extension) {
            $file = UploadedFile::fake()->image("script.{$extension}.png")->getContent();

            $this->assertTrue(Validator::make(
                ['file' => UploadedFile::fake()->createWithContent("script.{$extension}", (string) $file)],
                ['file' => [new ValidArtworkImage]],
            )->fails(), $extension);
        }
    }

    public function test_valid_mime_types_accepted(): void
    {
        foreach (['jpeg', 'png', 'webp', 'gif'] as $format) {
            $this->assertTrue(Validator::make(
                ['file' => $this->editedPhotoPayload($format, 200, 200)],
                ['file' => [new ValidArtworkImagePayload]],
            )->passes(), $format);
        }
    }

    public function test_file_size_limit_enforced(): void
    {
        // The rule is checked directly: a 10 MB string is too heavy to push through the form.
        $image = $this->editedPhotoBytes('png', 200, 200);
        $maxBytes = ValidArtworkImage::MAX_SIZE_KB * 1024;
        $passes = fn (int $size): bool => Validator::make(
            ['file' => $this->dataUri(str_pad($image, $size, "\0"), 'image/png')],
            ['file' => [new ValidArtworkImagePayload]],
        )->passes();

        $this->assertTrue($passes($maxBytes));
        $this->assertFalse($passes($maxBytes + 1));
    }

    public function test_polyglot_file_rejected(): void
    {
        $this->assertUploadRejected($this->dataUri('GIF89a<?php system($_GET["cmd"]); ?>', 'image/gif'));
    }

    public function test_corrupt_image_rejected(): void
    {
        $this->assertUploadRejected($this->dataUri('This is not an image at all', 'image/jpeg'));
    }

    public function test_image_dimension_limits_enforced(): void
    {
        $this->assertUploadRejected(
            $this->editedPhotoPayload('png', ValidArtworkImage::MAX_DIMENSION_PX + 1, 10),
        );
    }

    public function test_extension_mime_mismatch_rejected(): void
    {
        $png = $this->editedPhotoBytes('png', 100, 100);

        $this->assertTrue(Validator::make(
            ['file' => UploadedFile::fake()->createWithContent('mismatch.jpg', $png)],
            ['file' => [new ValidArtworkImage]],
        )->fails());
    }

    public function test_file_upload_stored_in_correct_location(): void
    {
        $this->submitArtwork(['title' => 'Storage Test'])->assertHasNoFormErrors();

        $media = Artwork::query()->where('title', 'Storage Test')->firstOrFail()->getFirstMedia('images');

        $this->assertNotNull($media);
        $this->assertSame('public', $media->disk);
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot());
    }
}
