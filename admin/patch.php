<?php
// Apply only to the installed provider; preserve all existing hooks.
$p = '/app/app/Providers/Filament/AdminPanelProvider.php';
$s = file_get_contents($p);
if ($s === false) { exit(1); }
$marker = '/* WaffleHub Admin stylesheet */';
$anchor = 'return Blade::render(File::get($pathToUse));';
$replacement = <<<'CODE'
return Blade::render(File::get($pathToUse))
                        . '<link rel="stylesheet" href="' . e(asset('wafflehub-admin/admin.css')) . '?v=1.0.0-dev.1">';
CODE;
if (str_contains($s, $marker)) { echo "Already installed\n"; exit(0); }
if (substr_count($s, $anchor) !== 1) { fwrite(STDERR, "Provider changed; refusing patch\n"); exit(1); }
if (!file_exists($p . '.wafflehub-backup') && !copy($p, $p . '.wafflehub-backup')) { exit(1); }
$s = str_replace($anchor, $marker . "\n                    " . $replacement, $s);
if (file_put_contents($p, $s, LOCK_EX) === false) { exit(1); }
echo "Admin stylesheet hook installed\n";
