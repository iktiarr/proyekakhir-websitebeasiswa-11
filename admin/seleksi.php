<?php
include '../config/database.php';
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { die("Otoritas Terbatas!"); }

if(isset($_POST['update_seleksi_action'])) {
    $id_pendaftaran = (int)$_POST['id_pendaftaran'];
    $id_user        = (int)$_POST['id_user'];
    $tahap_baru     = $_POST['status_tahap'];
    $status_final   = $_POST['status_kelulusan'];
    $catatan        = mysqli_real_escape_string($conn, trim($_POST['catatan_reviewer']));

    $update = "UPDATE pendaftaran SET status_tahap='$tahap_baru', status_kelulusan='$status_final', catatan_reviewer='$catatan' WHERE id_pendaftaran=$id_pendaftaran";
    if(mysqli_query($conn, $update)){
        
        $msg_notif = "Berkas pendaftaran Anda telah dievaluasi ke tahap [$tahap_baru] dengan status kelulusan [$status_final]. Catatan tim penilai: $catatan";
        mysqli_query($conn, "INSERT INTO notifikasi (id_user, judul, pesan) VALUES ($id_user, 'Pembaruan Berkas Evaluasi', '$msg_notif')");
    }
}

$query = "SELECT p.*, u.nama_lengkap, b.nama_beasiswa, pr.ipk 
          FROM pendaftaran p
          JOIN users u ON p.id_user = u.id_user
          JOIN beasiswa b ON p.id_beasiswa = b.id_beasiswa
          LEFT JOIN mahasiswa_profile pr ON u.id_user = pr.id_user 
          ORDER BY p.id_pendaftaran DESC";
$pendaftar_res = mysqli_query($conn, $query);

include '../includes/header.php';
?>
<div class="flex flex-col md:flex-row min-h-screen">
    <?php include '../includes/sidebar_admin.php'; ?>
    <main class="flex-1 p-6 md:p-10">
        <h2 class="text-2xl font-black text-slate-900 mb-6">Sistem Sidang Evaluasi & Penilaian Berkas</h2>
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-700 uppercase font-bold border-b">
                        <tr>
                            <th class="p-3">Nama Mahasiswa (IPK)</th>
                            <th class="p-3">Pilihan Program Beasiswa</th>
                            <th class="p-3">Tahap Alur</th>
                            <th class="p-3">Keputusan</th>
                            <th class="p-3">Catatan Tambahan</th>
                            <th class="p-3 text-center">Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-slate-600">
                        <?php while($row = mysqli_fetch_assoc($pendaftar_res)): ?>
                            <tr class="hover:bg-slate-50">
                                <form action="" method="POST">
                                    <input type="hidden" name="id_pendaftaran" value="<?= $row['id_pendaftaran'] ?>">
                                    <input type="hidden" name="id_user" value="<?= $row['id_user'] ?>">
                                    <td class="p-3 font-semibold text-slate-900"><?= htmlspecialchars($row['nama_lengkap']) ?> <span class="text-slate-400 font-mono">(<?= $row['ipk'] ?? '0.00' ?>)</span></td>
                                    <td class="p-3"><?= htmlspecialchars($row['nama_beasiswa']) ?></td>
                                    <td class="p-3">
                                        <select name="status_tahap" class="border p-1 rounded bg-white text-[11px]">
                                            <option value="Administrasi" <?= $row['status_tahap']=='Administrasi'?'selected':'' ?>>Administrasi</option>
                                            <option value="Wawancara" <?= $row['status_tahap']=='Wawancara'?'selected':'' ?>>Wawancara</option>
                                            <option value="Pengumuman_Final" <?= $row['status_tahap']=='Pengumuman_Final'?'selected':'' ?>>Pengumuman Final</option>
                                        </select>
                                    </td>
                                    <td class="p-3">
                                        <select name="status_kelulusan" class="border p-1 rounded bg-white text-[11px] font-bold">
                                            <option value="Pending" class="text-yellow-600" <?= $row['status_kelulusan']=='Pending'?'selected':'' ?>>Pending</option>
                                            <option value="Lolos" class="text-green-600" <?= $row['status_kelulusan']=='Lolos'?'selected':'' ?>>Lolos</option>
                                            <option value="Gagal" class="text-red-600" <?= $row['status_kelulusan']=='Gagal'?'selected':'' ?>>Gagal</option>
                                        </select>
                                    </td>
                                    <td class="p-3">
                                        <input type="text" name="catatan_reviewer" value="<?= htmlspecialchars($row['catatan_reviewer'] ?? '') ?>" class="border p-1 rounded w-full text-[11px]">
                                    </td>
                                    <td class="p-3 text-center">
                                        <button type="submit" name="update_seleksi_action" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-2.5 py-1.5 rounded text-[10px] uppercase transition">Apply</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>