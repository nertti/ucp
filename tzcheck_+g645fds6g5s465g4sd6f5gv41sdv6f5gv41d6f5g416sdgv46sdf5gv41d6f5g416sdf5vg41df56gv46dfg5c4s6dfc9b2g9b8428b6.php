<?php
header('Content-Type: text/plain; charset=utf-8');

echo "PHP: " . PHP_VERSION . "\n";
echo "SAPI: " . PHP_SAPI . "\n";
echo "Timezone: " . date_default_timezone_get() . "\n";
echo "INI timezone: " . ini_get('date.timezone') . "\n";
echo "Date: " . date('r') . "\n";
echo "Timestamp: " . time() . "\n";