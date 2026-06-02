<?php
include '../config/database.php';
include '../includes/header.php';

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$query = "SELECT * FROM beasiswa WHERE id_beasiswa = $id";
$res = mysqli_query($conn, $query);
if(!$res || mysqli_num_rows($res) == 0){
    die("<div class='p-12 text-center text-red-600 font-bold'>Program tidak valid atau telah dihapus dari sistem.</div>");
}
$bsw = mysqli_fetch_assoc($res);
?>
<main class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border p-8 md:p-12">
        <div class="border-b pb-6 mb-6">
            <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest"><?= htmlspecialchars($bsw['penyelenggara']) ?></p>
            <h1 class="text-3xl font-black text-slate-900 mt-2"><?= htmlspecialchars($bsw['nama_beasiswa']) ?></h1>
        </div>
        <div class="prose max-w-none text-slate-700 mb-8">
            <h3 class="text-lg font-bold text-slate-800 mb-2">Deskripsi Mengenai Program:</h3>
            <p class="leading-relaxed bg-slate-50 p-4 rounded-xl border"><?= nl2br(htmlspecialchars($bsw['deskripsi'])) ?></p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="p-4 bg-indigo-50 rounded-xl text-center border border-indigo-100">
                <p class="text-xs text-indigo-600 font-bold uppercase tracking-wider">Syarat Batas IPK</p>
                <p class="text-2xl font-black text-indigo-950 mt-1"><?= $bsw['persyaratan_min_ipk'] ?></p>
            </div>
            <div class="p-4 bg-green-50 rounded-xl text-center border border-green-100">
                <p class="text-xs text-green-600 font-bold uppercase tracking-wider">Kuota Tersedia</p>
                <p class="text-2xl font-black text-green-950 mt-1"><?= $bsw['kuota'] ?> Orang</p>
            </div>
            <div class="p-4 bg-red-50 rounded-xl text-center border border-red-100">
                <p class="text-xs text-red-600 font-bold uppercase tracking-wider">Penutupan Pendaftaran</p>
                <p class="text-md font-bold text-red-950 mt-2"><?= date('d F Y', strtotime($bsw['tanggal_tutup'])) ?></p>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <a href="index.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-2.5 rounded-lg text-sm font-bold transition">Kembali</a>
            <a href="../mahasiswa/daftar.php?id=<?= $bsw['id_beasiswa'] ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold transition shadow-md shadow-indigo-100">Ajukan Berkas Pendaftaran</a>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>