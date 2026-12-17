<?php
// TEST keys. Nayi keys aaye to sirf yahi 2 line badlo.
define('RZP_KEY_ID', 'rzp_test_UDBYnqyBj8zINn');
define('RZP_KEY_SECRET', 'Va8XLdrYU4RNzKQmu3vpfaxm');
session_start();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function page_top($title) {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>' . e($title) . '</title><style>
body{font-family:system-ui,sans-serif;background:#eef2f7;color:#10213f;margin:0;padding:24px}
main{max-width:380px;margin:auto;background:#fff;padding:24px;border-radius:12px;border-top:6px solid #1f5eff}
label{display:block;margin-top:12px}
input,button{width:100%;box-sizing:border-box;padding:12px;margin-top:4px;font-size:16px;border:1px solid #b8c2d6;border-radius:8px}
button{background:#1f5eff;color:#fff;border:0;margin-top:20px}
a{color:#1f5eff}p{overflow-wrap:anywhere}
</style></head><body><main><h2>' . e($title) . '</h2>';
}
function page_end() { echo '</main></body></html>'; }
