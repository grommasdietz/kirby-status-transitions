# Kirby Status Transitions

Limits the statuses a page can change to, by its blueprint. Use it for pages that follow a fixed path, such as records that start as drafts, become active once and never return to draft.

## Requirements

- Kirby 6.0.1 or later, below 7. Checked against Kirby 6.0.2
- PHP 8.3 or later

## Installation

The repository is private for now. Add it to the `composer.json` of the site and require the plugin:

```bash
composer config repositories.kirby-status-transitions vcs https://github.com/grommasdietz/kirby-status-transitions
composer require grommasdietz/kirby-status-transitions:dev-main
```

---

## Usage

Add `to` to a status in the page blueprint. It names the statuses a page with this status can change to:

```yaml
# site/blueprints/pages/invoice.yml
status:
  draft:
    label: Draft
    to: listed
  listed:
    label: Active
    to: unlisted
  unlisted:
    label: Archived
    to: listed
```

Here, a draft can only become active. An active or archived page moves between the two and never becomes a draft again.

| `to`                 | The page can change to    |
| -------------------- | ------------------------- |
| missing              | Every status, as in Kirby |
| `listed`             | `listed`                  |
| `[listed, unlisted]` | `listed` and `unlisted`   |
| `[]` or `false`      | No other status           |

A page can always keep its current status, e.g. to change the position of a listed page. `to` works in status definitions that a blueprint [extends](https://getkirby.com/docs/guide/blueprints/extending-blueprints) as well, such as `status: status/record`.

---

## Behavior

- The status dialog only offers the current status and the ones in `to`
- `page.changeStatus:before` refuses every other status, so the rule also applies to the API and to `$page->changeStatus()` in code, for every user. Only [`force()`](#steps-that-only-code-takes) can skip it
- The error names both statuses with their labels, e.g. “The status cannot change from “Active” to “Draft””

### Steps that only code takes

A status can be left out of `to`, so that only code sets it. The plugin for that step calls `force()` instead of `changeStatus()`:

```php
use GrommasDietz\StatusTransitions\StatusTransitions;

$page = StatusTransitions::force($page, 'listed');
```

This applies to this page and this change only. In this project, the button of [kirby-button-send](https://github.com/grommasdietz/kirby-button-send#readme) marks a document as sent this way.

Permissions stay with Kirby: `options.changeStatus` still decides who may change the status at all.

---

## How it works

- `StatusTransitions::allowed()` reads `to` from the current status of the page blueprint. `null` means the status sets no `to`
- `StatusTransitions::guard()` throws an `AbilityException` for a status the page cannot change to. The plugin calls it in `page.changeStatus:before`
- `Dialog\PageChangeStatusDialogController` replaces the action of Kirby's `page.changeStatus` dialog and removes the other options

---

## Limitations

> [!IMPORTANT]
> The plugin replaces the action of Kirby's `page.changeStatus` dialog. Another plugin that replaces it conflicts with it. Test it again after every Kirby update.
