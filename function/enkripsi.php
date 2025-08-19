<?php
// Simpan user ke array lokal (simulasi database)
$users = [];

function register($data, &$users) {
    $username = strtolower(stripslashes($data["username"]));
    $password = $data["password"];
    $password2 = $data["password2"];

    // Cek apakah username sudah ada
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            echo "<script>alert('Username sudah terdaftar!');</script>";
            return false;
        }
    }

    // Cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        return false;
    }

    // Enkripsi password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Simpan user ke array
    $users[] = [
        'username' => $username,
        'password' => $hashedPassword
    ];

    return true;
}

// Contoh penggunaan
$dataInput = [
    "username" => "atala",
    "password" => "rahasia123",
    "password2" => "rahasia123"
];

if (register($dataInput, $users)) {
    echo "Registrasi berhasil!<br>";
    print_r($users); // Lihat isi "database"
}

?>