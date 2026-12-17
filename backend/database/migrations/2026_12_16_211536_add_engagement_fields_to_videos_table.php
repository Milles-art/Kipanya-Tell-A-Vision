<?php

use App\Models\Content\Video;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table): void {
            $table->unsignedBigInteger('view_count')->default(0)->after('thumbnail_url');
            $table->boolean('is_short')->default(false)->after('is_featured');
        });

        // Carry over the deterministic display values the admin used before
        // these fields existed, so the catalogue looks the same after upgrade.
        Video::query()->chunkById(100, function ($videos): void {
            foreach ($videos as $video) {
                $video->update([
                    'view_count' => 150 + (crc32($video->youtube_id) % 12000),
                    'is_short' => crc32($video->youtube_id) % 3 === 0,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table): void {
            $table->dropColumn(['view_count', 'is_short']);
        });
    }
};
