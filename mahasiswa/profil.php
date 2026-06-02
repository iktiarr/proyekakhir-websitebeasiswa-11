<?php
include '../config/database.php';
include '../includes/header.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../auth/login.php"); exit();
}

$id_user = $_SESSION['id_user'];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim        = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $univ       = mysqli_real_escape_string($conn, trim($_POST['universitas']));
    $jurusan    = mysqli_real_escape_string($conn, trim($_POST['jurusan']));
    $semester   = filter_var($_POST['semester'], FILTER_VALIDATE_INT);
    $ipk        = filter_var($_POST['ipk'], FILTER_VALIDATE_FLOAT);
    $gaji_ortu  = filter_var($_POST['penghasilan_orang_tua'], FILTER_VALIDATE_FLOAT);

    if(!empty($nim) && !empty($univ) && $ipk && $gaji_ortu){
        $check = mysqli_query($conn, "SELECT id_profile FROM mahasiswa_profile WHERE id_user=$id_user");
        if(mysqli_num_rows($check) > 0){
            $sql = "UPDATE mahasiswa_profile SET nim='$nim', universitas='$univ', jurusan='$jurusan', semester=$semester, ipk=$ipk, penghasilan_orang_tua=$gaji_ortu WHERE id_user=$id_user";
        } else {
            $sql = "INSERT INTO mahasiswa_profile (id_user, nim, universitas, jurusan, semester, ipk, penghasilan_orang_tua) VALUES ($id_user, '$nim', '$univ', '$jurusan', $semester, $ipk, $gaji_ortu)";
        }
        if(mysqli_query($conn, $sql)){
            $success = "Profil akademik berhasil diperbarui di server pusat.";
        }
    }
}

$prof_query = mysqli_query($conn, "SELECT * FROM mahasiswa_profile WHERE id_user = $id_user");
$p = mysqli_fetch_assoc($prof_query) ?: ['nim'=>'','universitas'=>'','jurusan'=>'','semester'=>1,'ipk'=>'0.00','penghasilan_orang_tua'=>0];
?>
<main class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white p-8 rounded-xl shadow-sm border">
        <h2 class="text-2xl font-black text-slate-900 mb-2">Kelola Profil Akademik</h2>
        <p class="text-xs text-slate-500 mb-6">Data ini wajib diisi sebelum mengajukan program beasiswa sebagai basis validasi server otomatis.</p>
        
        <?php if(!empty($success)): ?>
            <div class="bg-green-50 text-green-700 p-3 rounded-lg border border-green-200 text-xs mb-6 font-medium"><?= $success ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">NIM / Nomor Induk Mahasiswa</label>
                    <input type="text" name="nim" value="<?= htmlspecialchars($p['nim']) ?>" class="w-full p-2.5 bg-slate-50 border rounded-lg text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Universitas / Institut</label>
                    <input type="text" name="universitas" value="<?= htmlspecialchars($p['universitas']) ?>" class="w-full p-2.5 bg-slate-50 border rounded-lg text-sm" required>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Program Studi / Jurusan</label>
                    <input type="text" name="jurusan" value="<?= htmlspecialchars($p['jurusan']) ?>" class="w-full p-2.5 bg-slate-50 border rounded-lg text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Semester Aktif</label>
                    <input type="number" name="semester" value="<?= $p['semester'] ?>" class="w-full p-2.5 bg-slate-50 border rounded-lg text-sm" required>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Indeks Prestasi Kumulatif (IPK)</label>
                    <input type="text" name="ipk" value="<?= $p['ipk'] ?>" placeholder="Contoh: 3.75" class="w-full p-2.5 bg-slate-50 border rounded-lg text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Penghasilan Orang Tua (Rupiah)</label>
                    <input type="number" name="penghasilan_orang_tua" value="<?= (int)$p['penghasilan_orang_tua'] ?>" class="w-full p-2.5 bg-slate-50 border rounded-lg text-sm" required>
                </div>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg transition text-sm shadow-md">Simpan Pembaruan Profil</button>
        </form>
    </div>
</main>
<?php include '../includes/footer.php'; ?>