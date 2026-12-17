<?php

namespace Tests\Feature;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_visible_videos_with_their_theme(): void
    {
        $theme = VideoTheme::query()->create([
            'slug' => 'kalamu',
            'name' => 'Kalamu',
            'color' => '#f28c28',
        ]);
        $visible = Video::factory()->create([
            'title' => 'Visible episode',
            'theme_id' => $theme->id,
            'is_active' => true,
            'view_count' => 42,
            'is_short' => true,
        ]);
        Video::factory()->create([
            'title' => 'Hidden episode',
            'is_active' => false,
        ]);

        $this->getJson('/api/videos')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $visible->id)
            ->assertJsonPath('data.0.view_count', 42)
            ->assertJsonPath('data.0.is_short', true)
            ->assertJsonPath('data.0.theme.name', 'Kalamu')
            ->assertJsonMissing(['title' => 'Hidden episode']);
    }

    public function test_it_can_include_hidden_videos_and_filter_by_status(): void
    {
        $hidden = Video::factory()->create(['title' => 'Hidden episode', 'is_active' => false]);
        Video::factory()->create(['title' => 'Visible episode', 'is_active' => true]);

        $this->getJson('/api/videos?status=hidden')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $hidden->id);

        $this->getJson('/api/videos?include_hidden=1')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_it_increments_a_video_view_count(): void
    {
        $video = Video::factory()->create(['view_count' => 5]);

        $this->postJson("/api/videos/{$video->id}/views")
            ->assertOk()
            ->assertJsonPath('data.view_count', 6);

        $this->assertSame(6, $video->fresh()->view_count);
    }

    public function test_it_lists_themes_with_counts_and_colors(): void
    {
        $theme = VideoTheme::query()->create([
            'slug' => 'fikra',
            'name' => 'Fikra',
            'color' => '#f2b632',
        ]);
        Video::factory()->count(2)->create(['theme_id' => $theme->id]);

        $this->getJson('/api/themes')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Fikra')
            ->assertJsonPath('data.0.color', '#f2b632')
            ->assertJsonPath('data.0.videos_count', 2);
    }

    public function test_view_increments_are_rate_limited(): void
    {
        $video = Video::factory()->create();

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->postJson("/api/videos/{$video->id}/views")->assertOk();
        }

        $this->postJson("/api/videos/{$video->id}/views")->assertStatus(429);
    }

    public function test_stats_report_catalogue_totals(): void
    {
        Video::factory()->create(['is_active' => true, 'is_featured' => true, 'view_count' => 10]);
        Video::factory()->create(['is_active' => false]);

        $this->getJson('/api/stats')
            ->assertOk()
            ->assertJsonPath('videos_on_site', 1)
            ->assertJsonPath('featured', 1)
            ->assertJsonPath('hidden', 1)
            ->assertJsonPath('total_views', 10);
    }
}
