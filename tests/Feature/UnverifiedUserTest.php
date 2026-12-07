<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnverifiedUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_users_cannot_like_comment_or_change_notifications(): void
    {
        $user = User::factory()->unverified()->create();
        $artwork = Artwork::factory()->create();

        $this->actingAs($user)->postJson(route('gallery.like', $artwork))->assertForbidden();
        $this->actingAs($user)->postJson(route('gallery.comments.store', $artwork), ['body' => 'hi'])->assertForbidden();
        $this->actingAs($user)->putJson(route('notifications.new-artwork.update'), [])->assertForbidden();
    }

    public function test_verified_users_can_like(): void
    {
        $artwork = Artwork::factory()->create();

        $this->actingAs(User::factory()->create())->postJson(route('gallery.like', $artwork))->assertSuccessful();
    }
}
