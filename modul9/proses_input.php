<?php
include 'koneksi.php';

$name     = mysqli_real_escape_string($conn, $_POST['name']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $query)) {
    echo "<br>Data berhasil disimpan! <a href='form_input.php'>Tambah lagi</a> | <a href='tampil_data.php'>Lihat Data</a>";
} else {
    echo "<br>Error: " . mysqli_error($conn);
}
?>