# Kirby Status Transitions

Limit the statuses a page can change to, by its blueprint, in the [Kirby CMS](https://getkirby.com). Use it for pages that follow a fixed path, such as drafts that become active once and never return to draft.

## Requirements

- Kirby 6.0.1 or later in the Kirby 6 series
- PHP 8.3+

## Installation

```bash
composer require grommasdietz/kirby-status-transitions
```

> [!TIP]
> For a manual install, download the **Source code (zip)** archive of a GitHub release and copy it to `site/plugins/kirby-status-transitions`.

## Quickstart

Add `to` to the statuses of a page blueprint:

```yaml
# site/blueprints/pages/note.yml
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

A draft can then only become active, and an active or archived page never returns to draft. The rule applies to the status dialog, the API and `$page->changeStatus()`, see [usage](docs/usage/index.md).

### Documentation

- [Usage](docs/usage/index.md): The `to` option and the steps that only code takes
- [Architecture](docs/usage/architecture.md): How the plugin builds on Kirby

All guides, including [contributions](docs/contributions/index.md) and [maintenance](docs/maintenance/index.md), are listed in the [documentation](docs/index.md).

---

## Project information

- [Changelog](CHANGELOG.md)
- [Security policy and reporting](SECURITY.md)
- [Contributing](CONTRIBUTING.md)

---

## License

[MIT](LICENSE.md) © 2026 Grommas Dietz
