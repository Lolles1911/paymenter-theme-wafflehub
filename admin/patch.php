<?php
// Apply only to the installed provider; preserve all existing hooks.
$p = '/app/app/Providers/Filament/AdminPanelProvider.php';
$s = file_get_contents($p);
if ($s === false) { exit(1); }
$marker = '/* WaffleHub Admin stylesheet */';
$anchor = 'return Blade::render(File::get($pathToUse));';
$replacement = <<<'CODE'
return Blade::render(File::get($pathToUse))
                        . '<link rel="stylesheet" href="' . e(asset('wafflehub-admin/admin.css')) . '?v=interactive.11">' . '<script defer src="' . e(asset('wafflehub-admin/interactive.js')) . '?v=11"></script>';
CODE;
if (str_contains($s, $marker)) {
    if (str_contains($s, 'wafflehub-admin/interactive.js')) {
        $updated = $s;
        foreach (range(10, 1) as $version) {
            $updated = str_replace(["?v=interactive." . $version, "interactive.js')) . '?v=" . $version], ["?v=interactive.11", "interactive.js')) . '?v=11"], $updated);
        }
        $updated = str_replace('?v=interactive.11', '?v=interactive.11', $updated);
        if (!str_contains($updated, 'wafflehub-admin/gridstack.js')) {
            $needle = " . '<script defer src=\"' . e(asset('wafflehub-admin/interactive.js'))";
            $prefix = " . '<link rel=\"stylesheet\" href=\"' . e(asset('wafflehub-admin/gridstack.css')) . '\">' . '<script defer src=\"' . e(asset('wafflehub-admin/gridstack.js')) . '\"></script>'";
            $updated = str_replace($needle, $prefix . $needle, $updated);
        }
        exit($updated === $s || file_put_contents($p, $updated, LOCK_EX) !== false ? 0 : 1);
    }
    $needle = "e(asset('wafflehub-admin/admin.css')) . '?v=1.0.0-dev.1\">';";
    $replacementTail = "e(asset('wafflehub-admin/admin.css')) . '?v=interactive.1\">' . '<script defer src=\"' . e(asset('wafflehub-admin/interactive.js')) . '?v=1\"></script>';";
    if (substr_count($s, $needle) !== 1) { fwrite(STDERR, "Existing hook differs; refusing patch\n"); exit(1); }
    exit(file_put_contents($p, str_replace($needle, $replacementTail, $s), LOCK_EX) === false ? 1 : 0);
}
if (substr_count($s, $anchor) !== 1) { fwrite(STDERR, "Provider changed; refusing patch\n"); exit(1); }
if (!file_exists($p . '.wafflehub-backup') && !copy($p, $p . '.wafflehub-backup')) { exit(1); }
$s = str_replace($anchor, $marker . "\n                    " . $replacement, $s);
if (file_put_contents($p, $s, LOCK_EX) === false) { exit(1); }
echo "Admin stylesheet hook installed\n";
