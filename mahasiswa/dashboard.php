<?php
include '../config/database.php';
include '../includes/header.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../auth/login.php"); exit();
}

$id_user = $_SESSION['id_user'];

$notif_res = mysqli_query($conn, "SELECT * FROM notifikasi WHERE id_user=$id_user ORDER BY id_notifikasi DESC");

$query = "SELECT p.*, b.nama_beasiswa, b.penyelenggara 
          FROM pendaftaran p 
          JOIN beasiswa b ON p.id_beasiswa = b.id_beasiswa 
          WHERE p.id_user = $id_user ORDER BY p.id_pendaftaran DESC";
$history_res = mysqli_query($conn, $query);
?>
<main class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <h2 class="text-2xl font-black text-slate-900">Pelacakan Berkas Pengajuan </h2>
        
        <?php if(mysqli_num_rows($history_res) > 0): ?>
            <?php while($item = mysqli_fetch_assoc($history_res)): ?>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <div class="flex justify-between items-start border-b pb-4 mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900"><?= htmlspecialchars($item['nama_beasiswa']) ?></h3>
                            <p class="text-xs font-semibold text-slate-400 uppercase mt-0.5"><?= htmlspecialchars($item['penyelenggara']) ?></p>
                        </div>
                        <span class="text-xs font-extrabold px-3 py-1.5 rounded-full <?= $item['status_kelulusan'] == 'Lolos' ? 'bg-green-100 text-green-800 border border-green-200' : ($item['status_kelulusan'] == 'Gagal' ? 'bg-red-100 text-red-800 border border-red-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200') ?>">
                            Hasil: <?= $item['status_kelulusan'] ?>
                        </span>
                    </div>

                    <div class="flex flex-col md:flex-row justify-between items-center relative gap-4">
                        <div class="text-center w-full bg-slate-50 p-3 rounded-lg border border-dashed">
                            <div class="w-6 h-6 rounded-full mx-auto flex items-center justify-center font-bold text-xs bg-indigo-600 text-white">1</div>
                            <p class="text-xs font-bold mt-1 text-slate-700">Administrasi</p>
                            <span class="text-[10px] text-green-600 font-medium">Selesai Diverifikasi</span>
                        </div>
                        <div class="text-center w-full bg-slate-50 p-3 rounded-lg border border-dashed">
                            <div class="w-6 h-6 rounded-full mx-auto flex items-center justify-center font-bold text-xs <?= ($item['status_tahap']=='Wawancara' || $item['status_tahap']=='Pengumuman_Final') ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-400' ?>">2</div>
                            <p class="text-xs font-bold mt-1 text-slate-700">Wawancara</p>
                            <span class="text-[10px] text-slate-500"><?= $item['status_tahap'] == 'Wawancara' ? 'Tahap Aktif' : '-' ?></span>
                        </div>
                        <div class="text-center w-full bg-slate-50 p-3 rounded-lg border border-dashed">
                            <div class="w-6 h-6 rounded-full mx-auto flex items-center justify-center font-bold text-xs <?= $item['status_tahap']=='Pengumuman_Final' ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-400' ?>">3</div>
                            <p class="text-xs font-bold mt-1 text-slate-700">Sidang Pleno Final</p>
                            <span class="text-[10px] text-slate-500"><?= $item['status_tahap'] == 'Pengumuman_Final' ? 'Selesai Dinilai' : '-' ?></span>
                        </div>
                    </div>

                    <?php if(!empty($item['catatan_reviewer'])): ?>
                        <div class="mt-5 p-3.5 bg-yellow-50 text-yellow-900 border border-yellow-200 rounded-lg text-xs font-medium">
                            <strong>Catatan Reviewer:</strong> <?= htmlspecialchars($item['catatan_reviewer']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="bg-white p-12 text-center rounded-xl border text-slate-400 font-medium">Anda belum mengajukan berkas pendaftaran ke beasiswa mana pun.</div>
        <?php endif; ?>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-lg font-black text-slate-900 mb-4 border-b pb-2">Pusat Notifikasi</h3>
        <div class="space-y-4 max-h-96 overflow-y-auto">
            <?php if(mysqli_num_rows($notif_res) > 0): ?>
                <?php while($ntf = mysqli_fetch_assoc($notif_res)): ?>
                    <div class="p-3 bg-indigo-50 rounded-lg border border-indigo-100 text-xs">
                        <p class="font-bold text-indigo-950 mb-0.5"><?= htmlspecialchars($ntf['judul']) ?></p>
                        <p class="text-slate-600 mb-1 leading-normal"><?= htmlspecialchars($ntf['pesan']) ?></p>
                        <span class="text-[9px] text-slate-400 font-mono"><?= $ntf['created_at'] ?></span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-xs text-slate-400 text-center py-4">Belum ada kotak masuk notifikasi.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>