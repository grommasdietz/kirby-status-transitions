<?php

namespace GrommasDietz\StatusTransitions;

use Kirby\Cms\Page;
use Kirby\Exception\AbilityException;

/**
 * Limits the statuses a page can change to, by the `to` option of each
 * status in its blueprint:
 *
 * ```yaml
 * status:
 *   draft:
 *     label: Draft
 *     to: listed
 *   listed:
 *     label: Active
 *     to: unlisted
 *   unlisted:
 *     label: Archived
 *     to: listed
 * ```
 *
 * A status without `to` keeps Kirby's behavior. A page can always keep
 * its current status, e.g. to change the position of a listed page.
 */
final class StatusTransitions
{
    /**
     * Statuses the page can change to, including its current one,
     * or `null` if its current status sets no `to`
     *
     * @return list<string>|null
     */
    public static function allowed(Page $page): array|null
    {
        $statuses = $page->blueprint()->status();
        $current  = $page->status();
        $to       = $statuses[$current]['to'] ?? null;

        if ($to === null) {
            return null;
        }

        $to = is_array($to) === true ? $to : ($to === false ? [] : [$to]);

        return array_values(array_filter(
            array_keys($statuses),
            static fn (string $status): bool => $status === $current || in_array($status, $to, true)
        ));
    }

    /**
     * Throws if the page cannot change to the status
     *
     * @throws AbilityException
     */
    public static function guard(Page $page, string $status): void
    {
        $allowed = static::allowed($page);

        if ($allowed === null || in_array($status, $allowed, true) === true) {
            return;
        }

        $statuses = $page->blueprint()->status();

        throw new AbilityException(
            key: 'grommasdietz.status-transitions.notAllowed',
            data: [
                'from' => $statuses[$page->status()]['label'] ?? $page->status(),
                'to'   => $statuses[$status]['label'] ?? $status,
            ]
        );
    }
}
