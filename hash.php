<?php
// Contoh membuat password admin
echo password_hash("admin123", PASSWORD_DEFAULT);
// Copy hasilnya, lalu masukkan ke kolom PASSWORD di database
?>