<?php
$ch = curl_init('http://127.0.0.1:8000/auth/google');
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$out = curl_exec($ch);
if ($out === false) {
    echo 'CURL ERROR: ' . curl_error($ch) . PHP_EOL;
} else {
    echo $out;
}
curl_close($ch);
