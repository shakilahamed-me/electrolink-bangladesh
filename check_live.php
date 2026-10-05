<?php
$html = file_get_contents('https://www.uniqueprime.com.bd/');
if (strpos($html, 'common-style.css?v=2') !== false) {
    echo "YES";
} else {
    echo "NO";
}
