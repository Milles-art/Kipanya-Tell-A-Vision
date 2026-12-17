<?php

namespace Tests\Feature;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/videos')->assertRedirect('/admin/login');
    }

    public function test_non_admins_cannot_open_the_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_an_admin_can_sign_in(): void
    {
        $admin = User::factory()->create([
            'email' => 'boss@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => 'boss@example.com',
            'password' => 'secret-password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_an_admin_can_feature_and_hide_a_video(): void
    {
        $video = Video::factory()->create([
            'is_featured' => false,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->post("/admin/videos/{$video->id}/feature")
            ->assertRedirect();

        $this->assertTrue($video->fresh()->is_featured);

        $this->actingAs($this->admin())
            ->post("/admin/videos/{$video->id}/hide")
            ->assertRedirect();

        $this->assertFalse($video->fresh()->is_active);
    }

    public function test_an_admin_can_update_a_video(): void
    {
        $video = Video::factory()->create(['title' => 'Old title']);

        $this->actingAs($this->admin())
            ->patch("/admin/videos/{$video->id}", [
                'title' => 'New title',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $video->refresh();
        $this->assertSame('New title', $video->title);
        $this->assertSame(3, $video->sort_order);
        $this->assertTrue($video->is_active);
        $this->assertFalse($video->is_featured);
    }

    public function test_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/admin/login', [
                'email' => 'nobody@example.com',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post('/admin/login', [
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_editing_title_and_description_preserves_other_video_state(): void
    {
        $theme = VideoTheme::query()->create([
            'slug' => 'kalamu',
            'name' => 'Kalamu',
        ]);
        $video = Video::factory()->create([
            'theme_id' => $theme->id,
            'title' => 'Old title',
            'description' => 'Old description',
            'is_active' => false,
            'is_featured' => true,
        ]);

        $this->actingAs($this->admin())
            ->patch("/admin/videos/{$video->id}", [
                'title' => 'New title',
                'description' => 'New description',
            ])
            ->assertRedirect();

        $video->refresh();
        $this->assertSame('New title', $video->title);
        $this->assertSame('New description', $video->description);
        $this->assertSame($theme->id, $video->theme_id);
        $this->assertFalse($video->is_active);
        $this->assertTrue($video->is_featured);
    }

    public function test_an_admin_can_add_a_video_by_link(): void
    {
        Http::fake([
            'youtube.com/oembed*' => Http::response(['title' => 'Fetched from YouTube'], 200),
        ]);

        $this->actingAs($this->admin())
            ->post('/admin/videos/add-link', [
                'video_link' => 'https://www.youtube.com/watch?v=abcdefghijk',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'youtube_id' => 'abcdefghijk',
            'title' => 'Fetched from YouTube',
        ]);
    }

    public function test_an_admin_can_remove_a_video(): void
    {
        $video = Video::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/videos/{$video->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('videos', ['id' => $video->id]);
    }

    public function test_an_admin_can_create_and_view_a_theme(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/themes', [
                'name' => 'My Theme',
                'description' => 'A test theme.',
            ])
            ->assertRedirect();

        $theme = VideoTheme::query()->where('slug', 'my-theme')->firstOrFail();

        $this->actingAs($this->admin())
            ->get("/admin/themes/{$theme->id}")
            ->assertOk()
            ->assertSee('THEME · 0 VIDEOS');
    }

    public function test_an_admin_can_assign_videos_to_a_theme(): void
    {
        $theme = VideoTheme::query()->create([
            'slug' => 'kalamu',
            'name' => 'Kalamu',
        ]);
        $inTheme = Video::factory()->create(['theme_id' => $theme->id]);
        $outside = Video::factory()->create(['theme_id' => null]);

        $this->actingAs($this->admin())
            ->post("/admin/themes/{$theme->id}/videos", [
                'video_ids' => [$outside->id],
            ])
            ->assertRedirect();

        $this->assertNull($inTheme->fresh()->theme_id);
        $this->assertSame($theme->id, $outside->fresh()->theme_id);
    }
}
