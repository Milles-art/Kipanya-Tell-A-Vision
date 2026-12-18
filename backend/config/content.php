<?php

return [
    /*
     * YouTube playlist RSS needs no API key and is free. The playlist id is
     * appended to this URL by the ingestion service.
     */
    'youtube' => [
        'playlist_feed_url' => env('YOUTUBE_PLAYLIST_FEED_URL', 'https://www.youtube.com/feeds/videos.xml?playlist_id='),
        'timeout' => (int) env('YOUTUBE_FEED_TIMEOUT', 15),
        'connect_timeout' => (int) env('YOUTUBE_FEED_CONNECT_TIMEOUT', 5),
    ],

    /*
     * Path to the parent static site that the admin "Publish to site" action
     * will regenerate. Defaults to the directory containing this Laravel app.
     */
    'site_path' => env('KIPANYA_SITE_PATH', dirname(base_path())),

    /*
     * Bootstrap admin account created by AdminUserSeeder.
     */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Kipanya Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
     * Destination for messages sent through the public contact form.
     */
    'contact' => [
        'email' => env('CONTACT_EMAIL', env('ADMIN_EMAIL', '')),
    ],
];
