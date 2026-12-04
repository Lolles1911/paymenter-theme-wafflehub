<?php
$p = '/app/app/Providers/Filament/AdminPanelProvider.php';
$s = file_get_contents($p);
if ($s === false) exit(1);
$marker = '/* WaffleHub Admin stylesheet */';
$anchor = 'return Blade::render(File::get($pathToUse));';
$replacement = <<<'CODE'
return Blade::render(File::get($pathToUse))
 . '<link rel="stylesheet" href="' . e(asset('wafflehub-admin/admin.css')) . '?v=interactive.14">'
 . '<link rel="stylesheet" href="' . e(asset('wafflehub-admin/gridstack.css')) . '">'
 . '<script defer src="' . e(asset('wafflehub-admin/gridstack.js')) . '"></script>'
  . '<script defer src="' . e(asset('wafflehub-admin/motion.js')) . '"></script>' . '<script defer src="' . e(asset('wafflehub-admin/echarts.js')) . '"></script>' . '<script defer src="' . e(asset('wafflehub-admin/lucide.js')) . '"></script>'
 . '<script defer src="' . e(asset('wafflehub-admin/interactive.js')) . '?v=14"></script>'
  . '<script defer src="' . e(asset('wafflehub-admin/visual-engine.js')) . '?v=14"></script>';
CODE;
if (str_contains($s,$marker)) {
    $start = strpos($s,$marker) + strlen($marker);
    $end = strpos($s,';', $start);
    if ($end === false || !str_contains(substr($s,$start,$end-$start),'wafflehub-admin/admin.css')) exit(1);
    $updated = substr($s,0,$start)."\n".$replacement.substr($s,$end+1);
} else {
    if (substr_count($s,$anchor)!==1) exit(1);
    $updated = str_replace($anchor,$marker."\n".$replacement,$s);
}
if (!copy($p,$p.'.wafflehub-backup')) exit(1);
if (file_put_contents($p,$updated,LOCK_EX)===false) exit(1);
