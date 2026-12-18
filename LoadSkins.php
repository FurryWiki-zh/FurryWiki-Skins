<?php

if (!function_exists('wfLoadSkin')) {
    function wfLoadSkin($name, $path = null) {
        /// 伪定义，仅用于静态分析工具
    }
}

$furrywikiSkinsPath = __DIR__;

wfLoadSkin( 'Vector', "$furrywikiSkinsPath/Vector/skin.json" );
wfLoadSkin( 'Citizen', "$furrywikiSkinsPath/Citizen/skin.json" );
wfLoadSkin( 'Timeless', "$furrywikiSkinsPath/Timeless/skin.json" );

$wgDefaultSkin = 'citizen';
$wgCitizenEnableCollapsibleSections = false;
#$wgCitizenThemeColor = "#338c60";
