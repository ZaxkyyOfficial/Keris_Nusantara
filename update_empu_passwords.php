<?php
// update_empu_passwords.php
include 'config.php'; // pastikan path benar

$updates = [
    'empu.kelling@gmail.com' => 'empu1234',
    'empu.barata@gmail.com'  => 'barata1234'
];

foreach ($updates as $email => $plain) {
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    $email_esc = mysqli_real_escape_string($conn, $email);
    $sql = "UPDATE tb_user SET password='$hash' WHERE email='$email_esc'";
    if (mysqli_query($conn, $sql)) {
        echo "Password updated for $email<br>";
    } else {
        echo "Gagal update $email : " . mysqli_error($conn) . "<br>";
    }
}
echo "<br>Done.";
