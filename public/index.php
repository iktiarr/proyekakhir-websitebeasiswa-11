<?php
include '../config/database.php';
include '../includes/header.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$query  = "SELECT * FROM beasiswa WHERE status_beasiswa='Buka'";
if(!empty($search)){
    $query .= " AND (nama_beasiswa LIKE '%$search%' OR penyelenggara LIKE '%$search%')";
}
$query .= " ORDER BY id_beasiswa DESC";
$res = mysqli_query($conn, $query);
?>
<header class="bg-indigo-950 text-white py-16 px-4 text-center">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">Gerbang Utama Informasi Beasiswa Nasional</h1>
        <p class="mt-4 text-lg text-indigo-200">Akses transparan untuk melacak status seleksi secara real-time dan terintegrasi.</p>
        <div class="mt-8 max-w-xl mx-auto">
            <form action="" method="GET" class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Masukkan nama program / instansi..." class="w-full px-5 py-3 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-yellow-400 font-medium">
                <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-indigo-950 font-bold px-6 py-3 rounded-lg transition duration-150">Cari Informasi</button>
            </form>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold text-slate-800 mb-6">Program Pendanaan Terbuka Saat Ini</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if(mysqli_num_rows($res) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
                <div class="bg-white rounded-xl shadow-sm border p-6 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-md border border-indigo-100"><?= htmlspecialchars($row['penyelenggara']) ?></span>
                            <span class="text-xs font-semibold text-slate-400">Min. IPK: <?= $row['persyaratan_min_ipk'] ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2"><?= htmlspecialchars($row['nama_beasiswa']) ?></h3>
                        <p class="text-sm text-slate-600 line-clamp-3 mb-4"><?= htmlspecialchars($row['deskripsi']) ?></p>
                    </div>
                    <div class="pt-4 border-t flex items-center justify-between">
                        <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded">Batas: <?= date('d M Y', strtotime($row['tanggal_tutup'])) ?></span>
                        <a href="detail.php?id=<?= $row['id_beasiswa'] ?>" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded font-bold transition">Lihat Ketentuan</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-span-full bg-white text-center p-12 rounded-xl border text-slate-400">Tidak ada program beasiswa yang sesuai dengan parameter pencarian Anda.</div>
        <?php endif; ?>
    </div>
</main>
<?php include '../includes/footer.php'; ?>