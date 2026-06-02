<?php
include '../config/database.php';
include '../includes/header.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../auth/login.php"); exit();
}

$id_beasiswa = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$id_user     = $_SESSION['id_user'];
$msg         = '';
$can_apply   = true;

$prof_check = mysqli_query($conn, "SELECT * FROM mahasiswa_profile WHERE id_user = $id_user");
if(mysqli_num_rows($prof_check) == 0){
    $msg = "Form pendaftaran terkunci! Anda wajib melengkapi profil akademik dasar terlebih dahulu sebelum mengajukan beasiswa.";
    $can_apply = false;
} else {
    $profil = mysqli_fetch_assoc($prof_check);

    $bsw_check = mysqli_query($conn, "SELECT * FROM beasiswa WHERE id_beasiswa = $id_beasiswa");
    $beasiswa  = mysqli_fetch_assoc($bsw_check);

    if($profil['ipk'] < $beasiswa['persyaratan_min_ipk']){
        $msg = "Pendaftaran Ditolak Otomatis oleh Sistem: Nilai IPK Anda (" . $profil['ipk'] . ") berada di bawah kriteria minimum program (" . $beasiswa['persyaratan_min_ipk'] . ").";
        $can_apply = false;
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST" && $can_apply) {
    $dup = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user=$id_user AND id_beasiswa=$id_beasiswa");
    if(mysqli_num_rows($dup) > 0){
        $msg = "Anda telah terdaftar pada program beasiswa ini sebelumnya.";
    } else {
        $ins = "INSERT INTO pendaftaran (id_user, id_beasiswa, status_tahap, status_kelulusan) VALUES ($id_user, $id_beasiswa, 'Administrasi', 'Pending')";
        if(mysqli_query($conn, $ins)){
        
            mysqli_query($conn, "INSERT INTO notifikasi (id_user, judul, pesan) VALUES ($id_user, 'Submit Berkas Sukses', 'Berkas pendaftaran Anda untuk " . mysqli_real_escape_string($conn, $beasiswa['nama_beasiswa']) . " sukses disimpan di database.')");
            header("Location: dashboard.php");
            exit();
        }
    }
}
?>
<main class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white p-8 rounded-xl shadow-sm border">
        <h2 class="text-xl font-black text-slate-900 mb-1">Konfirmasi Berkas Pengajuan</h2>
        <p class="text-xs text-slate-500 mb-6">Sistem memvalidasi rekam medis data profil Anda secara otomatis.</p>

        <?php if(!empty($msg)): ?>
            <div class="bg-orange-50 text-orange-800 p-4 rounded-xl border border-orange-200 text-xs font-semibold mb-6 leading-relaxed"><?= $msg ?></div>
        <?php endif; ?>

        <?php if($can_apply): ?>
            <div class="bg-slate-50 p-4 rounded-xl border mb-6 text-xs space-y-2 text-slate-700">
                <p><strong>Nama Program:</strong> <?= htmlspecialchars($beasiswa['nama_beasiswa']) ?></p>
                <p><strong>Penyelenggara:</strong> <?= htmlspecialchars($beasiswa['penyelenggara']) ?></p>
                <p><strong>Nilai IPK Anda:</strong> <?= $profil['ipk'] ?></p>
            </div>
            <form action="" method="POST">
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-lg text-sm transition shadow-md">Kirim Berkas Sekarang</button>
            </form>
        <?php else: ?>
            <a href="profil.php" class="w-full inline-block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg text-sm transition shadow-md">Perbarui Data Profil Berkas</a>
        <?php endif; ?>
    </div>
</main>
<?php include '../includes/footer.php'; ?>