<?php
include '../config/database.php';
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { die("Otoritas Terbatas!"); }

// Ambil Statistik Agregat Dasar
$count_mhs  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='mahasiswa'"))['total'];
$count_pendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran"))['total'];
$count_lolos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftaran WHERE status_kelulusan='Lolos'"))['total'];

include '../includes/header.php';
?>
<div class="flex flex-col md:flex-row min-h-screen">
    <?php include '../includes/sidebar_admin.php'; ?>
    <main class="flex-1 p-6 md:p-10">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Panel Ringkasan Data Utama</h2>
        <p class="text-xs text-slate-500 mb-8">Informasi ringkas mengenai statistik operasional penerimaan beasiswa aktif.</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-indigo-600">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Akun Mahasiswa Terdaftar</p>
                <p class="text-3xl font-black text-slate-900 mt-2"><?= $count_mhs ?> Entitas</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-yellow-500">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Berkas Diajukan</p>
                <p class="text-3xl font-black text-slate-900 mt-2"><?= $count_pendaftar ?> Berkas</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-green-600">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kandidat Lolos Seleksi</p>
                <p class="text-3xl font-black text-slate-900 mt-2"><?= $count_lolos ?> Mahasiswa</p>
            </div>
        </div>
        
        <div class="mt-8 bg-white p-6 rounded-2xl border shadow-sm">
            <h3 class="text-md font-bold text-slate-800 mb-4">Metrik Utilisasi Sistem Terintegrasi</h3>
            <div class="w-full bg-slate-100 h-4 rounded-full overflow-hidden flex">
                <div class="bg-green-500 h-full text-[10px] text-white flex items-center justify-center font-bold" style="width: 45%;">45% Lolos</div>
                <div class="bg-yellow-500 h-full text-[10px] text-white flex items-center justify-center font-bold" style="width: 35%;">35% Review</div>
                <div class="bg-red-500 h-full text-[10px] text-white flex items-center justify-center font-bold" style="width: 20%;">20% Gagal</div>
            </div>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>