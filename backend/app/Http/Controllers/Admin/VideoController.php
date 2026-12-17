<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class VideoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => (string) $request->query('status', 'all'),
        ];

        $videos = Video::query()
            ->with('theme')
            ->when($filters['status'] === 'featured', fn ($query) => $query->where('is_featured', true))
            ->when($filters['status'] === 'hidden', fn ($query) => $query->where('is_active', false))
            ->when($filters['status'] === 'visible', fn ($query) => $query->where('is_active', true))
            ->orderByDesc('published_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.videos.index', [
            'videos' => $videos,
            'themes' => VideoTheme::query()->withCount('videos')->orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'theme_id' => ['sometimes', 'nullable', 'exists:video_themes,id'],
            'sort_order' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'nullable', 'boolean'],
            'is_featured' => ['sometimes', 'nullable', 'boolean'],
        ]);

        $values = [];

        foreach (['title', 'description', 'theme_id', 'sort_order'] as $field) {
            if (array_key_exists($field, $data)) {
                $values[$field] = $data[$field];
            }
        }

        if (array_key_exists('is_active', $data)) {
            $values['is_active'] = $request->boolean('is_active');
        }

        if (array_key_exists('is_featured', $data)) {
            $values['is_featured'] = $request->boolean('is_featured');
        }

        $video->update($values);

        return back()->with('status', "Saved “{$video->title}”.");
    }

    public function toggleFeatured(Video $video): RedirectResponse
    {
        $video->update(['is_featured' => ! $video->is_featured]);

        return back()->with('status', $video->is_featured ? 'Video featured.' : 'Video removed from featured.');
    }

    public function toggleHidden(Video $video): RedirectResponse
    {
        $video->update(['is_active' => ! $video->is_active]);

        return back()->with('status', $video->is_active ? 'Video is visible again.' : 'Video hidden.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        $title = $video->title;
        $video->delete();

        return back()->with('status', "Removed “{$title}” from the site.");
    }

    public function addLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'video_link' => ['required', 'url'],
        ]);

        $youtubeId = $this->youtubeId($data['video_link']);

        if (! $youtubeId) {
            return back()->with('status', 'That link does not look like a YouTube video.');
        }

        if (Video::query()->where('youtube_id', $youtubeId)->exists()) {
            return back()->with('status', 'That video is already in your library.');
        }

        Video::query()->create([
            'youtube_id' => $youtubeId,
            'title' => $this->titleFor($youtubeId),
            'thumbnail_url' => "https://i.ytimg.com/vi/{$youtubeId}/hqdefault.jpg",
            'published_at' => now(),
        ]);

        return back()->with('status', 'Video added to your library.');
    }

    private function youtubeId(string $link): ?string
    {
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/', $link, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function titleFor(string $youtubeId): string
    {
        try {
            $response = Http::timeout(3)->get('https://www.youtube.com/oembed', [
                'url' => 'https://www.youtube.com/watch?v='.$youtubeId,
                'format' => 'json',
            ]);

            $title = $response->successful() ? $response->json('title') : null;

            if (is_string($title) && $title !== '') {
                return Str::limit($title, 255, '');
            }
        } catch (Throwable) {
            // Offline or unavailable – fall back to the video id.
        }

        return 'YouTube video '.$youtubeId;
    }
}
