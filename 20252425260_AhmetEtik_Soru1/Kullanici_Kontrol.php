<?php

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "Lütfen tüm alanları doldurun";
}

elseif ($username === "admin" && $password === "1234") {
    echo "Giriş başarılı, hoş geldiniz admin";
}

else {
    echo "Kullanıcı adı veya şifre hatalı";
}

?>