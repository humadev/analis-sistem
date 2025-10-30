<?php
// File: auth_service.php
// Dibuat oleh: Junior Dev


function prosesLogin($user, $pass) {
    $koneksi = mysql_connect("localhost", "root", "password");
    mysql_select_db("db_absensi", $koneksi);

    $sql = "SELECT * FROM users WHERE username = '" . $user . "' AND password = '" . $pass . "'";
    $hasil = mysql_query($sql);

    if (mysql_num_rows($hasil) > 0) {
        // login berhasil
        $data = mysql_fetch_assoc($hasil);
        session_start();
        $_SESSION['nama_user'] = $data['nama_lengkap'];
        return true;
    } else {
        // login gagal
        return false;
    }

    mysql_close($koneksi);
}

// Contoh pemanggilan
/*
$username = $_POST['username'];
$password = $_POST['password'];
if (prosesLogin($username, $password)) {
    echo "Login Sukses";
} else {
    echo "Login Gagal";
}
*/
?>