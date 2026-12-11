<?php

namespace GrommasDietz\StatusTransitions\Dialog;

use GrommasDietz\StatusTransitions\StatusTransitions;
use Kirby\Panel\Controller\Dialog\PageChangeStatusDialogController as NativePageChangeStatusDialogController;

/**
 * The native status dialog with only the statuses the page can change to.
 * Pages whose current status sets no `to` keep all options.
 */
final class PageChangeStatusDialogController extends NativePageChangeStatusDialogController
{
    public function fields(): array
    {
        $fields  = parent::fields();
        $allowed = StatusTransitions::allowed($this->page);

        if ($allowed === null || isset($fields['status']['options']) === false) {
            return $fields;
        }

        $fields['status']['options'] = array_values(array_filter(
            $fields['status']['options'],
            static fn (array $option): bool => in_array($option['value'] ?? null, $allowed, true)
        ));

        return $fields;
    }
}
