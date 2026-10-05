<?php
$css = file_get_contents('https://www.uniqueprime.com.bd/public/frontend/css/common-style.css?v=2');
if (strpos($css, 'h3.widget-title') !== false) {
    echo "H3 IS THERE\n";
} else {
    echo "H3 IS MISSING\n";
}
if (strpos($css, 'h4.widget-title') !== false) {
    echo "H4 IS STILL THERE\n";
}
