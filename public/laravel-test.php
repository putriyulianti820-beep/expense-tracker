<?php

$value = getenv('DB_CONNECTION');

echo 'VALUE=[' . ($value === false ? 'NOT SET' : $value) . ']';
echo '<br>';
echo 'LENGTH=' . ($value === false ? 0 : strlen($value));