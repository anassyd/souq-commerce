<?php

/*
| The pages (Blade views) live in the frontend folder of the project:
|
|   souq-store/
|   ├── backend/    <- this Laravel app
|   └── frontend/   <- views, css, js (built into backend/public/build)
*/

return [

    'paths' => [
        env('FRONTEND_VIEWS_PATH', dirname(base_path()).'/frontend/views'),
    ],

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

];
