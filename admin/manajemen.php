<?php
include '../config/database.php';
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { die("Otoritas Terbatas!"); }

$msg = '';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_create'])) {
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama_beasiswa']));
    $inst  = mysqli_real_escape_string($conn, trim($_POST['penyelenggara']));
    $desk  = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $ipk   = filter_var($_POST['persyaratan_min_ipk'], FILTER_VALIDATE_FLOAT);
    $kuota = filter_var($_POST['kuota'], FILTER_VALIDATE_INT);
    $tgl   = $_POST['tanggal_tutup'];

    if(!empty($nama) && $ipk && $kuota){
        $sql = "INSERT INTO beasiswa (nama_beasiswa, penyelenggara, deskripsi, persyaratan_min_ipk, kuota, tanggal_tutup, status_beasiswa) VALUES ('$nama', '$inst', '$desk', $ipk, $kuota, '$tgl', 'Buka')";
        if(mysqli_query($conn, $sql)) $msg = "Program beasiswa baru berhasil di-publish.";
    }
}

if(isset($_GET['delete'])) {
    $del_id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    mysqli_query($conn, "DELETE FROM beasiswa WHERE id_beasiswa = $del_id");
    header("Location: manajemen.php"); exit();
}

$beasiswa_list = mysqli_query($conn, "SELECT * FROM beasiswa ORDER BY id_beasiswa DESC");
include '../includes/header.php';
?>
<div class="flex flex-col md:flex-row min-h-screen">
    <?php include '../includes/sidebar_admin.php'; ?>
    <main class="flex-1 p-6 md:p-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
            <h3 class="text-md font-black text-slate-900 border-b pb-2 mb-4">Rilis Kategori Beasiswa Baru</h3>
            <?php if(!empty($msg)): ?>
                <div class="bg-green-50 text-green-700 p-2.5 rounded text-xs mb-4 border font-medium"><?= $msg ?></div>
            <?php endif; ?>
            <form action="" method="POST" class="space-y-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Nama Beasiswa</label>
                    <input type="text" name="nama_beasiswa" class="w-full p-2 bg-slate-50 border rounded text-xs" required>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Instansi Penyelenggara</label>
                    <input type="text" name="penyelenggara" class="w-full p-2 bg-slate-50 border rounded text-xs" required>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Batas IPK</label>
                        <input type="text" name="persyaratan_min_ipk" placeholder="3.50" class="w-full p-2 bg-slate-50 border rounded text-xs" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Kuota Penerima</label>
                        <input type="number" name="kuota" class="w-full p-2 bg-slate-50 border rounded text-xs" required>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Tanggal Penutupan</label>
                    <input type="date" name="tanggal_tutup" class="w-full p-2 bg-slate-50 border rounded text-xs" required>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Deskripsi Ringkas</label>
                    <textarea name="deskripsi" rows="3" class="w-full p-2 bg-slate-50 border rounded text-xs" required></textarea>
                </div>
                <button type="submit" name="action_create" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 rounded text-xs transition">Simpan & Publikasikan</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="p-4 bg-slate-50 border-b">
                <h3 class="text-sm font-bold text-slate-800">Daftar Komparasi Program Beasiswa Aktif</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-600 uppercase font-bold border-b">
                        <tr>
                            <th class="p-3">Detail Program</th>
                            <th class="p-3">Instansi</th>
                            <th class="p-3 text-center">Min. IPK</th>
                            <th class="p-3 text-center">Kuota</th>
                            <th class="p-3 text-center">Operasional</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-slate-600">
                        <?php while($row = mysqli_fetch_assoc($beasiswa_list)): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="p-3 font-bold text-slate-900"><?= htmlspecialchars($row['nama_beasiswa']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['penyelenggara']) ?></td>
                                <td class="p-3 text-center font-mono"><?= $row['persyaratan_min_ipk'] ?></td>
                                <td class="p-3 text-center font-mono"><?= $row['kuota'] ?></td>
                                <td class="p-3 text-center">
                                    <a href="manajemen.php?delete=<?= $row['id_beasiswa'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus program ini secara permanen dari server?')" class="text-red-600 hover:underline font-bold">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>