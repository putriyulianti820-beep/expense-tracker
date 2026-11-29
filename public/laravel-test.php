<?php

echo 'SYSTEM CA EXISTS: ';
echo file_exists('/etc/ssl/certs/ca-certificates.crt') ? 'YES' : 'NO';

echo '<br>SYSTEM CA READABLE: ';
echo is_readable('/etc/ssl/certs/ca-certificates.crt') ? 'YES' : 'NO';

echo '<br>OPENSSL DEFAULT CA: ';
print_r(openssl_get_cert_locations());