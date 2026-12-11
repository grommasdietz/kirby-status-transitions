<?php

use GrommasDietz\StatusTransitions\Dialog\PageChangeStatusDialogController;
use GrommasDietz\StatusTransitions\StatusTransitions;
use Kirby\Cms\App;
use Kirby\Cms\Page;

load([
    'GrommasDietz\\StatusTransitions\\StatusTransitions'                         => 'src/StatusTransitions.php',
    'GrommasDietz\\StatusTransitions\\Dialog\\PageChangeStatusDialogController' => 'src/Dialog/PageChangeStatusDialogController.php',
], __DIR__);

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
