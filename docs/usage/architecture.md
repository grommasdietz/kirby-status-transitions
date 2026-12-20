# Architecture

- `StatusTransitions::allowed()` reads `to` from the current status of the page blueprint. `null` means the status sets no `to`
- `StatusTransitions::guard()` throws an `AbilityException` for a status the page cannot change to. The plugin calls it in `page.changeStatus:before`
- `Dialog\PageChangeStatusDialogController` replaces the action of Kirby's `page.changeStatus` dialog and removes the other options

---

Next: Continue with [Contributions](../contributions/index.md)
