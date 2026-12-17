<?php

use App\Models\Content\VideoTheme;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_themes', function (Blueprint $table): void {
            $table->string('color', 20)->nullable()->after('description');
        });

        $palette = [
            'kalamu' => '#f28c28',
            'asilimia-10' => '#6fbf8f',
            'watafutaji' => '#ef3a42',
            'kaypee-joint' => '#5b8def',
            'matukio' => '#b06fef',
            'fikra' => '#f2b632',
        ];

        VideoTheme::query()->chunkById(100, function ($themes) use ($palette): void {
            foreach ($themes as $theme) {
                $theme->update([
                    'color' => $palette[$theme->slug] ?? '#f2b632',
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('video_themes', function (Blueprint $table): void {
            $table->dropColumn('color');
        });
    }
};
