<?php
include '../config/database.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div style='color:red; font-family:sans-serif; padding:20px;'>Otoritas Terbatas! Anda harus login sebagai Admin untuk mengakses halaman ini.</div>");
}

$msg = '';
$msg_type = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email        = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $password     = trim($_POST['password']);


    if (!empty($username) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($nama_lengkap) && !empty($password)) {
        
        $check = mysqli_query($conn, "SELECT id_user FROM users WHERE username='$username' OR email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $msg = "Gagal! Username atau Email sudah digunakan oleh pengguna lain.";
            $msg_type = 'red';
        } else {

            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            

            $query_insert = "INSERT INTO users (username, PASSWORD, email, nama_lengkap, ROLE) 
                             VALUES ('$username', '$hashed_password', '$email', '$nama_lengkap', 'admin')";
            
            if (mysqli_query($conn, $query_insert)) {
                $msg = "Sukses! Admin baru bernama <strong>" . htmlspecialchars($nama_lengkap) . "</strong> berhasil didaftarkan.";
                $msg_type = 'green';
            } else {
                $msg = "Terjadi kesalahan sistem saat menyimpan data: " . mysqli_error($conn);
                $msg_type = 'red';
            }
        }
    } else {
        $msg = "Validasi Gagal! Pastikan format email benar dan seluruh form telah diisi.";
        $msg_type = 'red';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Tambah Admin Baru - Panel Internal</title>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-md border border-slate-200">
        <div>
            <h2 class="text-center text-2xl font-black text-slate-900 tracking-tight">
                Registrasi Administrator
            </h2>
            <p class="mt-2 text-center text-xs text-slate-500">
                Menambahkan personel admin baru ke dalam sistem portal beasiswa.
            </p>
        </div>

        <?php if (!empty($msg)): ?>
            <div class="p-3 rounded-lg border text-xs font-medium <?= $msg_type === 'green' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' ?>">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <form class="mt-6 space-y-4" action="" method="POST">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="Nama asli admin baru" required>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Alamat Email Resmi</label>
                <input type="email" name="email" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="contoh@portal.id" required>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Username</label>
                <input type="text" name="username" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="Username untuk login" required>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Password</label>
                <input type="password" name="password" class="w-full p-2.5 bg-slate-50 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="Minimal 6-8 karakter cerdas" required>
            </div>

            <div class="pt-2 flex items-center justify-between gap-3">
                <a href="dashboard.php" class="w-1/3 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 rounded-lg text-xs transition border">
                    Kembali
                </a>
                <button type="submit" class="w-2/3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg text-xs transition shadow-md shadow-indigo-100">
                    Daun/Daftarkan Admin
                </button>
            </div>
        </form>
    </div>
</body>
</html>