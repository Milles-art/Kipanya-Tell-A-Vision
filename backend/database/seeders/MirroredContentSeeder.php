<?php

namespace Database\Seeders;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\Database\Seeder;

/**
 * Imports the catalogue captured from the original Hercules-hosted site
 * (database/data/content.json) so a fresh database matches the live content.
 */
class MirroredContentSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/content.json');
        $data = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

        $colors = [
            'tangerine' => '#f36717',
            'green' => '#2c965d',
            'gold' => '#e3ae28',
            'blue' => '#2580c1',
            'rose' => '#e3406a',
        ];

        $themeIds = [];
        foreach ($data['themes'] ?? [] as $theme) {
            $model = VideoTheme::query()->updateOrCreate(
                ['slug' => $theme['slug']],
                [
                    'name' => $theme['name'],
                    'kicker' => $theme['kicker'] ?? null,
                    'description' => $theme['description'] ?? null,
                    'color' => $colors[$theme['color'] ?? ''] ?? ($theme['color'] ?: null),
                    'is_active' => true,
                ],
            );
            $themeIds[$theme['slug']] = $model->id;
        }

        foreach ($data['videos'] ?? [] as $video) {
            Video::query()->updateOrCreate(
                ['youtube_id' => $video['youtube_id']],
                [
                    'theme_id' => $themeIds[$video['theme'] ?? ''] ?? null,
                    'title' => $video['title'] ?: $video['youtube_id'],
                    'description' => $video['description'] ?? null,
                    'published_at' => $video['published_at'] ?? null,
                    'thumbnail_url' => $video['thumbnail_url'] ?? null,
                    'view_count' => (int) ($video['view_count'] ?? 0),
                    'is_active' => true,
                    'is_short' => (bool) ($video['is_short'] ?? false),
                ],
            );
        }

        if (! empty($data['hero']['youtubeId'])) {
            Video::query()->where('youtube_id', $data['hero']['youtubeId'])->update(['is_featured' => true]);
        }
    }
}
