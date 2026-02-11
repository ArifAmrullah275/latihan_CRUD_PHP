<?php
session_start();
require "koneksidb.php";

$message = "";

// Jika sudah login
if (isset($_SESSION['id_user'])) {
    header("Location: crudmatakuliah.php");
    exit();
}

// PROSES LOGIN
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM tbl_user WHERE username='$username' LIMIT 1");

    if (mysqli_num_rows($cek) === 1) {
        $data = mysqli_fetch_assoc($cek);

        if (password_verify($password, $data['password'])) {

            $_SESSION['username'] = $data['username'];
            $_SESSION['id_user'] = $data['id_user'];

            header("Location: crudmatakuliah.php");
            exit();
        } else {
            $message = "Password salah!";
        }
    } else {
        $message = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>

    <style>
        body {
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('gambar/bg_login.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen flex justify-center items-center">

    <div class="bg-white/30 backdrop-blur-lg shadow-2xl border border-white/40 
                p-8 rounded-2xl w-full max-w-md text-gray-800">

        <h2 class="text-3xl font-bold text-center mb-6 text-[#1a4a44] drop-shadow-sm">
            LOGIN USER
        </h2>

        <?php if (isset($_GET['register']) && $_GET['register'] == 'success') { ?>
            <p class="text-green-800 bg-green-200/80 p-2 rounded text-center text-sm mb-3 font-semibold border border-green-400">
                ✔ Pendaftaran berhasil! Silakan login.
            </p>
        <?php } ?>

        <?php if ($message != "") { ?>
            <p class="text-red-800 bg-red-200/80 p-2 rounded text-center text-sm mb-3 font-semibold border border-red-400">
                <?= $message ?>
            </p>
        <?php } ?>

        <form method="POST" class="space-y-4">

            <div>
                <label class="font-bold text-[#1a4a44]">Username</label>
                <input type="text" name="username" required
                    class="w-full p-2 mt-1 rounded-lg bg-white/60 text-gray-900 placeholder-gray-600
                    border border-white/50 focus:bg-white focus:border-[#4DAF9E] focus:outline-none transition-all"
                    placeholder="Masukkan username">
            </div>

            <div>
                <label class="font-bold text-[#1a4a44]">Password</label>
                <input type="password" name="password" required
                    class="w-full p-2 mt-1 rounded-lg bg-white/60 text-gray-900 placeholder-gray-600
                    border border-white/50 focus:bg-white focus:border-[#4DAF9E] focus:outline-none transition-all"
                    placeholder="Masukkan password">
            </div>

            <button type="submit" name="login"
                class="w-full bg-[#66C7B4] hover:bg-[#5ABDAC] transition-all py-2 rounded-lg font-bold text-white shadow-lg hover:shadow-xl border border-white/20">
                LOGIN
            </button>

            <p class="text-center text-sm mt-2 text-[#1a4a44] font-medium">
                Belum punya akun?
                <a href="registrasi.php" class="text-white font-bold hover:underline drop-shadow-md">
                    Daftar Sekarang
                </a>
            </p>

        </form>
    </div>

</body>
</html>