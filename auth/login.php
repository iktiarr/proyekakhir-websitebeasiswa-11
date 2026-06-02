<?php
include '../config/database.php';
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']); 

    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM users WHERE username = '$username'";
        $res = mysqli_query($conn, $query);
        
        if ($res && mysqli_num_rows($res) == 1) {
            $user = mysqli_fetch_assoc($res);
            
            $db_password = isset($user['PASSWORD']) ? $user['PASSWORD'] : $user['password'];
            $db_role     = isset($user['ROLE']) ? $user['ROLE'] : $user['role'];

            if (password_verify($password, $db_password)) {
              
                $_SESSION['id_user']      = isset($user['id_user']) ? $user['id_user'] : (isset($user['ID_USER']) ? $user['ID_USER'] : 1);
                $_SESSION['username']     = isset($user['username']) ? $user['username'] : $user['USERNAME'];
                $_SESSION['nama_lengkap']  = isset($user['nama_lengkap']) ? $user['nama_lengkap'] : $user['NAMA_LENGKAP'];
                $_SESSION['role']         = strtolower($db_role); 

           
                if (strtolower($db_role) == 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../mahasiswa/dashboard.php");
                }
                exit();
            }
        }
        $error = "Identitas otentikasi salah. Silakan periksa kembali.";
    } else {
        $error = "Seluruh form login wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Masuk - Portal Beasiswa</title>
</head>
<body class="bg-gradient-to-br from-slate-100 to-slate-200 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-lg border max-w-md w-full">
        <h3 class="text-2xl font-extrabold text-slate-800 text-center mb-1">Selamat Datang</h3>
        <p class="text-xs text-slate-500 text-center mb-6">Gunakan akun Anda untuk masuk ke sistem</p>
        
        <?php if(!empty($error)): ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-lg border border-red-200 text-xs mb-4 font-medium"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Username</label>
                <input type="text" name="username" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Password</label>
                <input type="password" name="password" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg transition text-sm shadow-md shadow-indigo-100">Autentikasi Masuk</button>
        </form>
        <div class="mt-6 pt-4 border-t text-center text-xs text-slate-600">
            Belum memiliki akun? <a href="register.php" class="text-indigo-600 font-bold hover:underline">Registrasi Akun</a>
        </div>
    </div>
</body>
</html>