<?php
$password = "atala";

// Salt-nya harus 22 karakter base64-encoded (tanpa padding =, seperti bcrypt minta)
$salt = '9R7IYgmcL6dfFAaJqJEqZu'; // bagian tengah dari hash contoh

$options = [
    'cost' => 10,
    'salt' => $salt
];

// Menghasilkan hash persis seperti ini:
// $2y$10$9R7IYgmcL6dfFAaJqJEqZuZTtU0mnUs4.0jr70Rh8A40CNhYZilW6
$hash = password_hash($password, PASSWORD_BCRYPT, $options);
echo $hash;
?>
