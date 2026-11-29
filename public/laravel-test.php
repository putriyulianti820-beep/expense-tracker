<?php

echo 'PHP VERSION: ' . PHP_VERSION . '<br>';
echo 'PDO MYSQL: ' . (extension_loaded('pdo_mysql') ? 'YES' : 'NO') . '<br>';
echo 'SSL CA EXISTS: ' . (file_exists('/app/certs/isrgrootx1.pem') ? 'YES' : 'NO') . '<br>';
echo 'SSL CA READABLE: ' . (is_readable('/app/certs/isrgrootx1.pem') ? 'YES' : 'NO') . '<br>';
echo 'SSL CA SIZE: ' . (file_exists('/app/certs/isrgrootx1.pem') ? filesize('/app/certs/isrgrootx1.pem') : 0);