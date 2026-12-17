<?php

namespace Database\Factories\Content;

use App\Models\Content\Video;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    protected $model = Video::class;

    public function definition(): array
    {
        $id = Str::random(11);

        return [
            'youtube_id' => $id,
            'playlist_id' => null,
            'theme_id' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'published_at' => now()->subDays(fake()->numberBetween(0, 60)),
            'thumbnail_url' => "https://i.ytimg.com/vi/{$id}/hqdefault.jpg",
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
