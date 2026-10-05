<?php
$html = file_get_contents('https://www.uniqueprime.com.bd/?bypass=' . time());
$pos = strpos($html, 'Our Link');
if ($pos !== false) {
    echo substr($html, $pos - 50, 100) . "\n";
}
