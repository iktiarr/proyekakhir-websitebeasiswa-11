<?php
include '../config/database.php';
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email        = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $password     = trim($_POST['password']);

    if(!empty($username) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($nama_lengkap) && !empty($password)){
        $check = mysqli_query($conn, "SELECT id_user FROM users WHERE username='$username' OR email='$email'");
        if(mysqli_num_rows($check) > 0){
            $msg = "Username atau email sudah digunakan oleh entitas lain.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $ins = "INSERT INTO users (username, password, email, nama_lengkap, role) VALUES ('$username', '$hashed', '$email', '$nama_lengkap', 'mahasiswa')";
            if(mysqli_query($conn, $ins)){
                $msg = "Akun berhasil dibuat. Silakan <a href='login.php' class='underline font-bold text-green-800'>Login disini</a>";
            }
        }
    } else {
        $msg = "Validasi Gagal! Periksa kesesuaian format data input Anda.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Registrasi Mahasiswa</title>
</head>
<body class="bg-gradient-to-tr from-slate-100 to-slate-200 min-h-screen flex items-center justify-center py-10">
    <div class="bg-white p-8 rounded-xl shadow-lg border max-w-md w-full mx-4">
        <h3 class="text-2xl font-extrabold text-slate-800 text-center mb-1">Registrasi Akun</h3>
        <p class="text-xs text-slate-500 text-center mb-6">Mulai langkah pencarian beasiswa Anda saat ini</p>
        
        <?php if(!empty($msg)): ?>
            <div class="bg-blue-50 text-blue-700 p-3 rounded-lg border border-blue-200 text-xs mb-4 font-medium"><?= $msg ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Nama Lengkap Sesuai Ijazah</label>
                <input type="text" name="nama_lengkap" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Alamat Email Aktif</label>
                <input type="email" name="email" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Username Akun</label>
                <input type="text" name="username" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Password</label>
                <input type="password" name="password" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg transition text-sm shadow-md">Simpan Pendaftaran Akun</button>
        </form>
    </div>
</body>
</html>