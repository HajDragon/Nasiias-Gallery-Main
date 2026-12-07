<?php

declare(strict_types=1);

namespace Tests\Security;

use App\Enums\UserRole;
use App\Models\Artwork;
use App\Models\User;
use App\Rules\ValidArtworkImagePayload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\Concerns\SubmitsArtworkForm;
use Tests\TestCase;

class InputValidationTest extends TestCase
{
    use RefreshDatabase;
    use SubmitsArtworkForm;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    }

    public function test_xss_payloads_are_escaped_on_every_page_that_shows_them(): void
    {
        $title = '</script><script>alert("title")</script>';
        $description = '"><img src=x onerror=alert(1)></script><svg onload=alert(1)>';

        $this->submitArtwork(['title' => $title, 'description' => $description])->assertHasNoFormErrors();
        $artwork = Artwork::query()->sole();

        // Input is stored as typed; the protection is escaping on output.
        foreach (['/', '/gallery', "/gallery/{$artwork->id}", '/admin/artworks'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee($title, false)
                ->assertDontSee($description, false);
        }
    }

    public function test_sql_injection_and_special_characters_are_stored_verbatim(): void
    {
        $titles = [
            "' OR '1'='1",
            "'; DROP TABLE artworks; --",
            "' UNION SELECT * FROM users --",
            '🎨 测试 тест العنوان',
            '<>"\'&',
            '{{7*7}} ${7*7} <%= 7*7 %>',
        ];

        foreach ($titles as $title) {
            $this->submitArtwork(['title' => $title])->assertHasNoFormErrors();

            $this->assertDatabaseHas('artworks', ['title' => $title]);
        }

        $this->assertDatabaseCount('artworks', count($titles));
    }

    public function test_path_traversal_and_null_bytes_in_the_file_value_blocked(): void
    {
        // A string value is read as a path on the public disk, so it must not escape it.
        // Checked on the rule: re-rendering the form with such a value throws instead.
        $paths = [
            '../../../etc/passwd',
            'artworks/../../.env',
            '..\..\windows\win.ini',
            '..%2f..%2fetc%2fpasswd',
            '/etc/passwd',
            'C:\Windows\win.ini',
            "test\0.png",
        ];

        foreach ($paths as $path) {
            $this->assertTrue(Validator::make(
                ['file' => $path],
                ['file' => [new ValidArtworkImagePayload]],
            )->fails(), $path);
        }
    }

    public function test_long_input_handling(): void
    {
        $this->submitArtwork(['title' => str_repeat('a', 300)])->assertHasFormErrors(['title']);

        // The description has no length limit, but a long one must still save.
        $this->submitArtwork(['description' => str_repeat('b', 10000)])->assertHasNoFormErrors();
    }
}
