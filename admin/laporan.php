<?php
include '../config/database.php';
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { die("Otoritas Terbatas!"); }

if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Rekap_Laporan_Penerima_Beasiswa_2026.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, array('Nama Mahasiswa', 'Program Beasiswa', 'Tahapan Akhir', 'Status Seleksi'));
    
    $data_export = mysqli_query($conn, "SELECT u.nama_lengkap, b.nama_beasiswa, p.status_tahap, p.status_kelulusan FROM pendaftaran p JOIN users u ON p.id_user=u.id_user JOIN beasiswa b ON p.id_beasiswa=b.id_beasiswa");
    while($row_csv = mysqli_fetch_assoc($data_export)) {
        fputcsv($output, $row_csv);
    }
    fclose($output);
    exit();
}

$report_sql = "SELECT b.nama_beasiswa, b.penyelenggara, COUNT(p.id_pendaftaran) as total_pelamar,
               SUM(CASE WHEN p.status_kelulusan = 'Lolos' THEN 1 ELSE 0 END) as total_diterima
               FROM beasiswa b
               LEFT JOIN pendaftaran p ON b.id_beasiswa = p.id_beasiswa
               GROUP BY b.id_beasiswa";
$report_res = mysqli_query($conn, $report_sql);

include '../includes/header.php';
?>
<div class="flex flex-col md:flex-row min-h-screen">
    <?php include '../includes/sidebar_admin.php'; ?>
    <main class="flex-1 p-6 md:p-10">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-black text-slate-900">Rekapitulasi Konsolidasi Laporan</h2>
                <p class="text-xs text-slate-500">Unduh data komprehensif pelamar dalam format spreadsheet terstruktur.</p>
            </div>
            <a href="laporan.php?export=csv" class="bg-green-600 hover:bg-green-700 text-white font-bold text-xs px-4 py-2.5 rounded-lg transition shadow-md">Export File CSV (Excel)</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-100 text-slate-700 uppercase font-bold border-b">
                    <tr>
                        <th class="p-3">Nama Kluster Program Beasiswa</th>
                        <th class="p-3">Pihak Penyelenggara</th>
                        <th class="p-3 text-center">Jumlah Berkas Masuk</th>
                        <th class="p-3 text-center">Kuota Mahasiswa Lolos</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-slate-600">
                    <?php while($rep = mysqli_fetch_assoc($report_res)): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-bold text-slate-900"><?= htmlspecialchars($rep['nama_beasiswa']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($rep['penyelenggara']) ?></td>
                            <td class="p-3 text-center font-mono text-indigo-600 font-bold"><?= $rep['total_pelamar'] ?></td>
                            <td class="p-3 text-center font-mono text-green-600 font-bold"><?= $rep['total_diterima'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>