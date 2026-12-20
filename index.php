<?php

use GrommasDietz\StatusTransitions\Dialog\PageChangeStatusDialogController;
use GrommasDietz\StatusTransitions\StatusTransitions;
use Kirby\Cms\App;
use Kirby\Cms\Page;

// Composer installations and the development playground already autoload the plugin and
// its dependencies. Only a manual installation loads the plugin's own vendor folder, so the development
// packages of a checkout never replace the site's.
if (!class_exists(\GrommasDietz\StatusTransitions\StatusTransitions::class)) {
    $autoload = __DIR__ . '/vendor/autoload.php';

    if (is_file($autoload)) {
        require_once $autoload;
    } else {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'GrommasDietz\\StatusTransitions\\';

            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . '/lib/' . str_replace('\\', '/', $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}

App::plugin(
    name: 'grommasdietz/status-transitions',
    extends: [
        'areas' => [
            'site' => fn (): array => [
                'dialogs' => [
                    'page.changeStatus' => [
                        'action' => PageChangeStatusDialogController::class,
                    ],
                ],
            ],
        ],
        'hooks' => [
            // the dialog only offers the allowed statuses,
            // this also guards the API and changes in code
            'page.changeStatus:before' => function (Page $page, string $status): void {
                StatusTransitions::guard($page, $status);
            },
        ],
        'translations' => [
            'de' => [
                'error.grommasdietz.status-transitions.notAllowed' => 'Der Status kann nicht von „{from}“ zu „{to}“ wechseln',
            ],
            'en' => [
                'error.grommasdietz.status-transitions.notAllowed' => 'The status cannot change from “{from}” to “{to}”',
            ],
        ],
    ]
);
