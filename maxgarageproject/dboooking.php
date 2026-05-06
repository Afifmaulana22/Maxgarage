<?php
$conn = mysqli_connect("localhost", "root", "", "maxgaragepro");
function registrasi($data)

{
    global $conn;

    $nama = mysqli_real_escape_string($conn, $data['nama']);
    $email = strtolower(stripslashes($data['email']));
    $tanggal = mysqli_real_escape_string($conn, $data['tanggal']);
    $mekanik = mysqli_real_escape_string($conn, $data['mekanik']);
    $no_telepon = mysqli_real_escape_string($conn, $data['no_telepon']);

    mysqli_query($conn, "INSERT INTO daftar VALUES ('', '$nama', '$email','$tanggal','$mekanik', '$no_telepon')");
    return mysqli_affected_rows($conn);
}
?>