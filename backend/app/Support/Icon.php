<?php

namespace App\Support;

/**
 * Minimal Lucide-style icon set used by the admin UI.
 *
 * Icons are rendered inline so the admin has no runtime JavaScript
 * dependency and works entirely from the local Laravel app.
 */
final class Icon
{
    /** Render a named icon as an inline SVG. */
    public static function render(string $name, string $class = 'icon'): string
    {
        // Allow both Icon::arrowRight() and Icon::render('arrow-right').
        $name = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '-$0', $name));
        $paths = self::paths()[$name] ?? self::paths()['circle'];

        return '<svg xmlns="http://www.w3.org/2000/svg" class="'.$class.'" viewBox="0 0 24 24" '
            .'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" '
            .'stroke-linejoin="round" aria-hidden="true">'.$paths.'</svg>';
    }

    /** Allow Icon::film(), Icon::star(), etc. */
    public static function __callStatic(string $name, array $arguments): string
    {
        return self::render($name, $arguments[0] ?? 'icon');
    }

    /** @return array<string, string> */
    private static function paths(): array
    {
        return [
            'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
            'tv' => '<rect x="2" y="7" width="20" height="15" rx="2"/><path d="m17 2-5 5-5-5"/>',
            'film' => '<rect x="2" y="3" width="20" height="18" rx="2"/><path d="M7 3v18M17 3v18M2 9h5M2 15h5M17 9h5M17 15h5"/>',
            'shapes' => '<circle cx="8" cy="8" r="5"/><rect x="13" y="13" width="8" height="8" rx="1"/><path d="M14 2 22 10h-8z"/>',
            'globe' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20M12 2a15.3 15.3 0 0 0 0 20"/>',
            'external' => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
            'moon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>',
            'plus' => '<path d="M5 12h14M12 5v14"/>',
            'refresh' => '<path d="M21 12a9 9 0 0 0-9-9 9 9 0 0 0-6.7 3L3 9M3 3v6h6M3 12a9 9 0 0 0 9 9 9 9 0 0 0 6.7-3L21 15M21 21v-6h-6"/>',
            'star' => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1L12 2Z"/>',
            'eye-off' => '<path d="M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 10 8 10 8a18.5 18.5 0 0 1-2.2 3.2M6.6 6.6A18.5 18.5 0 0 0 2 12s3 8 10 8a9.7 9.7 0 0 0 5.4-1.6M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>',
            'eye' => '<path d="M2 12s3-8 10-8 10 8 10 8-3 8-10 8S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
            'play' => '<path d="m7 4 12 8-12 8V4Z"/>',
            'more' => '<circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/>',
            'pencil' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
            'check' => '<path d="m20 6-11 11-5-5"/>',
            'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
            'youtube' => '<path d="M2 12s0-4 1-6c.6-1.2 1.6-2 3-2 3.4-.4 10-.4 12 0 1.4.2 2.4 1 3 2 1 2 1 6 1 6s0 4-1 6c-.6 1.2-1.6 2-3 2-3.4.4-10 .4-12 0-1.4-.2-2.4-1-3-2-1-2-1-6-1-6Z"/><path d="m10 9 5 3-5 3V9Z"/>',
            'link' => '<path d="M10 13a5 5 0 0 0 7.1 0l2-2a5 5 0 0 0-7.1-7.1l-1 1M14 11a5 5 0 0 0-7.1 0l-2 2a5 5 0 0 0 7.1 7.1l1-1"/>',
            'trash' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 15H6L5 6M10 11v6M14 11v6"/>',
            'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
            'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'rss' => '<path d="M4 11a9 9 0 0 1 9 9M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>',
            'sparkles' => '<path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3ZM19 17l.7 1.3L21 19l-1.3.7L19 21l-.7-1.3L17 19l1.3-.7L19 17Z"/>',
            'circle' => '<circle cx="12" cy="12" r="9"/>',
        ];
    }
}
