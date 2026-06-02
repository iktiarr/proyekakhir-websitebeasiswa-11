<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Portal Beasiswa</title>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen font-sans">
    <nav class="bg-indigo-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="../public/index.php" class="text-xl font-extrabold tracking-wider text-yellow-400">SCHOLARPATH</a>
                    <div class="hidden md:block ml-10 flex items-baseline space-x-4">
                        <a href="../public/index.php" class="hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium">Beranda Publik</a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'mahasiswa'): ?>
                            <a href="../mahasiswa/dashboard.php" class="hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium">Dashboard Anda</a>
                            <a href="../mahasiswa/profil.php" class="hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium">Profil & Berkas</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="text-xs bg-indigo-800 px-3 py-1.5 rounded-full border border-indigo-600">Halo, <strong class="text-yellow-300"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong> (<?= $_SESSION['role'] ?>)</span>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <a href="../admin/dashboard.php" class="bg-yellow-500 hover:bg-yellow-600 text-indigo-950 text-xs font-bold px-3 py-2 rounded transition">Panel Admin</a>
                        <?php endif; ?>
                        <a href="../auth/login.php?action=logout" class="text-sm bg-red-600 hover:bg-red-700 px-3 py-2 rounded transition">Keluar</a>
                    <?php else: ?>
                        <a href="../auth/login.php" class="text-sm bg-transparent hover:bg-indigo-800 px-3 py-2 rounded transition">Masuk</a>
                        <a href="../auth/register.php" class="text-sm bg-yellow-400 hover:bg-yellow-500 text-indigo-950 font-bold px-3 py-2 rounded transition">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div class="flex-grow">