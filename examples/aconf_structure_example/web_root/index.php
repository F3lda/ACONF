<?php

require_once(__DIR__ . '/libs/aconf.php');

// Load Aconfig
Aconfig::loadAconfConsts(__DIR__ . '/../ACONF/config.ini', 'CONFIG', ['DB_HOST','DB_NAME','DB_USERNAME','DB_PASSWORD']);

echo DB_NAME;

?>
