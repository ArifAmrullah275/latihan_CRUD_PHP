<?php
session_start();
require "koneksidb.php";

$message = "";

if (isset($_SESSION['id_user'])) {
    header("Location: crudmatakuliah.php");
    exit();
}

// PROSES REGISTER
if (isset($_POST['register'])) {
    $username  = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password_raw = trim($_POST['password']);

    if (strlen($password_raw) < 6) {
        $message = "Password minimal 6 karakter!";
    } else {
        $password  = password_hash($password_raw, PASSWORD_DEFAULT);

        $cek = mysqli_query($conn, "SELECT * FROM tbl_user 
                                    WHERE username='$username' OR email='$email'");

        if (mysqli_num_rows($cek) > 0) {
            $message = "Username atau Email sudah digunakan!";
        } else {
            $query = mysqli_query($conn, 
                "INSERT INTO tbl_user (username, email, password, created_at)
                 VALUES ('$username', '$email', '$password', NOW())"
            );

            if ($query) {
                header("Location: login.php?register=success");
                exit();
            } else {
                $message = "Gagal mendaftar!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register User</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('gambar/bg_regist.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="bg-white/70 backdrop-blur-md shadow-2xl border border-[#A0DCD3] p-8 rounded-2xl w-full max-w-md">

        <h2 class="text-3xl font-bold text-center mb-6 text-[#2E6F67]">
            Daftar Akun Baru
        </h2>

        <?php if ($message != "") { ?>
            <p class="text-red-700 bg-red-200/80 p-2 rounded text-center text-sm mb-4 font-semibold">
                <?= $message ?>
            </p>
        <?php } ?>

        <form method="POST">

            <label class="text-[#2E6F67] font-bold block mb-2">Username</label>
            <input type="text" name="username" required
                class="w-full p-3 rounded-lg border border-[#66C7B4] bg-white/80 text-gray-700 
                       focus:border-[#4DAF9E] focus:outline-none focus:ring-2 focus:ring-[#4DAF9E] mb-4 placeholder-gray-400"
                placeholder="Masukkan username">

            <label class="text-[#2E6F67] font-bold block mb-2">Email</label>
            <input type="email" name="email" required
                class="w-full p-3 rounded-lg border border-[#66C7B4] bg-white/80 text-gray-700 
                       focus:border-[#4DAF9E] focus:outline-none focus:ring-2 focus:ring-[#4DAF9E] mb-4 placeholder-gray-400"
                placeholder="email@contoh.com">

            <label class="text-[#2E6F67] font-bold block mb-2">Password</label>
            <input type="password" name="password" required
                class="w-full p-3 rounded-lg border border-[#66C7B4] bg-white/80 text-gray-700
                       focus:border-[#4DAF9E] focus:outline-none focus:ring-2 focus:ring-[#4DAF9E] mb-6 placeholder-gray-400"
                placeholder="Minimal 6 karakter">

            <button type="submit" name="register"
                class="w-full py-3 rounded-lg bg-[#66C7B4] hover:bg-[#5ABDAC] 
                       text-white font-bold text-lg shadow-lg hover:scale-105 
                       transition-transform duration-300 backdrop-blur-sm">
                Daftar Sekarang
            </button>

            <p class="text-center text-[#1d504a] mt-4 font-medium">
                Sudah punya akun?
                <a href="login.php" class="text-[#0B7A6C] font-bold hover:underline hover:text-[#085e53]">
                    Login di sini
                </a>
            </p>

        </form>
    </div>

</body>
</html>