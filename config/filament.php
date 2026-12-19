<?php

declare(strict_types=1);

return [

    'broadcasting' => [
        // 'echo' => [ ... ],
    ],

    // Files uploaded through Filament go to this disk. Profile pictures and the
    // site logo are served from /storage, so keep this on "public".
    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

    'temporary_file_url_expiry_minutes' => 30,

    'assets_path' => null,

    'cache_store' => null,

    'cache_path' => base_path('bootstrap/cache/filament'),

    'livewire_loading_delay' => 'default',

    'file_generation' => [
        'flags' => [],
    ],

    'system_route_prefix' => 'filament',

];
