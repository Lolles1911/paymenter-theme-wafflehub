# Native admin dashboard dev.4

Bind mount Dashboard.php to /app/app/Admin/Pages/Dashboard.php and Overview.php to /app/app/Admin/Widgets/Overview.php, read-only. Keep these files outside the public asset mount. Existing widget discovery, visibility permissions, support and revenue widgets are preserved. Remove both mounts to roll back. Check PHP syntax and test with an administrator and a restricted role. Revenue remains the existing unconverted transaction sum; no currency conversion is introduced.
