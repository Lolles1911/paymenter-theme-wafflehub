# Operations Studio 3.1

Replaces accumulated CSS with one consistent dark admin stylesheet. Native Filament widgets, authorization, actions and navigation remain unchanged. No database changes. Use `sh admin/update.sh` from the existing preview checkout for subsequent updates; it checks a clean tree, stages and lints PHP before stopping the container and fast-forwarding. Restart remounts individual files. Browser runtime verification is required. Existing dynamic CSS cache-busting loader is required.
