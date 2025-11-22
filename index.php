<?php
include_once 'Fungsi PHP/index_functions.php';
include_once 'Fungsi PHP/config.php';

// Ambil parameter untuk search, sort, dan pagination (per tab)
$currentTab = $_GET['tab'] ?? 'matakuliah';

// Parameter untuk Mata Kuliah
$search_mk = isset($_GET['search_mk']) ? sanitizeInput($_GET['search_mk']) : '';
$sortBy_mk = isset($_GET['sort_mk']) ? sanitizeInput($_GET['sort_mk']) : 'id_mk';
$sortOrder_mk = isset($_GET['order_mk']) && strtoupper($_GET['order_mk']) === 'DESC' ? 'DESC' : 'ASC';
$page_mk = isset($_GET['page_mk']) ? max(1, (int)$_GET['page_mk']) : 1;

// Parameter untuk Mahasiswa
$search_mhs = isset($_GET['search_mhs']) ? sanitizeInput($_GET['search_mhs']) : '';
$sortBy_mhs = isset($_GET['sort_mhs']) ? sanitizeInput($_GET['sort_mhs']) : 'nama_mhs';
$sortOrder_mhs = isset($_GET['order_mhs']) && strtoupper($_GET['order_mhs']) === 'DESC' ? 'DESC' : 'ASC';

// Parameter untuk Dosen
$search_dosen = isset($_GET['search_dosen']) ? sanitizeInput($_GET['search_dosen']) : '';
$sortBy_dosen = isset($_GET['sort_dosen']) ? sanitizeInput($_GET['sort_dosen']) : 'nama_dosen';
$sortOrder_dosen = isset($_GET['order_dosen']) && strtoupper($_GET['order_dosen']) === 'DESC' ? 'DESC' : 'ASC';

// Parameter untuk Jurusan
$search_jurusan = isset($_GET['search_jurusan']) ? sanitizeInput($_GET['search_jurusan']) : '';
$sortBy_jurusan = isset($_GET['sort_jurusan']) ? sanitizeInput($_GET['sort_jurusan']) : 'id_jurusan';
$sortOrder_jurusan = isset($_GET['order_jurusan']) && strtoupper($_GET['order_jurusan']) === 'DESC' ? 'DESC' : 'ASC';

// Parameter untuk Prodi
$search_prodi = isset($_GET['search_prodi']) ? sanitizeInput($_GET['search_prodi']) : '';
$sortBy_prodi = isset($_GET['sort_prodi']) ? sanitizeInput($_GET['sort_prodi']) : 'id_prodi';
$sortOrder_prodi = isset($_GET['order_prodi']) && strtoupper($_GET['order_prodi']) === 'DESC' ? 'DESC' : 'ASC';

// Ambil semua data dengan filter dan sort
$mata_kuliah = getAllMataKuliahWithDetails($search_mk, $sortBy_mk, $sortOrder_mk, $page_mk);
$dosen = getAllDosenList($search_dosen, $sortBy_dosen, $sortOrder_dosen);
$mahasiswa = getAllMahasiswaList($search_mhs, $sortBy_mhs, $sortOrder_mhs);
$jurusan = getAllJurusanList($search_jurusan, $sortBy_jurusan, $sortOrder_jurusan);
$prodi = getAllProdiList($search_prodi, $sortBy_prodi, $sortOrder_prodi);
$filters = getFilterOptions();

// Hitung total untuk pagination
$totalMataKuliah = getTotalMataKuliah($search_mk);
$totalPages = ceil($totalMataKuliah / ITEMS_PER_PAGE);

if (isset($conn) && $conn instanceof mysqli) $conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kampus Database</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .tab-content { display: none; animation: fadeIn 0.3s ease-in; }
        .tab-content.active { display: block; }
        .tab-btn { 
            @apply px-8 py-4 border-b-3 border-transparent cursor-pointer transition-all duration-300;
            position: relative;
            font-size: 1.1rem;
            font-weight: 500;
            min-width: 160px;
        }
        .tab-btn:hover { 
            border-bottom-color: #3B82F6;
            color: #3B82F6;
            transform: translateY(-2px);
            background-color: rgba(59, 130, 246, 0.1);
        }
        .tab-btn.active { 
            border-bottom-color: #3B82F6;
            color: #3B82F6;
            font-semibold: true;
            background-color: rgba(59, 130, 246, 0.15);
        }
        .tab-btn i {
            font-size: 1.2rem;
            margin-right: 0.75rem;
        }
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #1E3A8A, #2563EB);
            border-radius: 2px 2px 0 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .stat-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .stat-card:hover::before {
            opacity: 1;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .stat-card {
            cursor: pointer;
        }
        .table-row {
            transition: all 0.2s ease;
        }
        .table-row:hover {
            background-color: #f8fafc;
            transform: scale(1.01);
        }
        .btn-action {
            transition: all 0.2s ease;
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
        }
        .btn-action:hover {
            transform: scale(1.05);
        }
        body {
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="text-white shadow-2xl relative overflow-hidden" style="background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 50%, #3B82F6 100%);">
        <div class="absolute inset-0 bg-black opacity-5"></div>
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="container mx-auto px-4 py-10 relative z-10">
            <div class="flex flex-col items-center justify-center text-center">
                <!-- Logo -->
                <div class="mb-6">
                    <div class="bg-white p-4 rounded-3xl shadow-2xl transform hover:scale-105 transition-transform duration-300 inline-block">
                        <img src="LogoPoliban_2d.jpg" alt="Logo Politeknik Negeri Banjarmasin" class="h-28 w-28 object-contain">
                    </div>
                </div>
                
                <!-- Judul -->
                <div class="mb-4">
                    <h1 class="text-5xl font-bold mb-3 drop-shadow-2xl tracking-tight">
                        Dashboard Politeknik Negeri Banjarmasin
                    </h1>
                </div>
                
                <!-- Subtitle -->
                <div class="flex items-center justify-center gap-2 text-xl">
                    <i class="fas fa-code" style="color: #DBEAFE;"></i>
                    <span style="color: #EFF6FF;">Sistem Manajemen Data Kampus</span>
                    <span class="text-white mx-2">•</span>
                    <span style="color: #EFF6FF;">Buatan oleh</span>
                    <span class="font-bold ml-1" style="color: #F59E0B;">Muhammad Rehan</span>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Card 1: Mata Kuliah - Blue Gradient (Poliban) -->
            <div class="stat-card bg-white rounded-2xl shadow-lg p-6 border-l-4 hover:border-opacity-100 transition-all duration-300" style="border-left-color: #2563EB; border-left-width: 5px;" onclick="showTabData('matakuliah')" title="Klik untuk melihat data Mata Kuliah">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Mata Kuliah</p>
                        <p class="text-4xl font-bold mt-3" style="color: #2563EB;"><?php echo count($mata_kuliah); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Mata kuliah tersedia</p>
                    </div>
                    <div class="p-5 rounded-2xl shadow-lg transform hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 100%);">
                        <i class="fas fa-book text-3xl text-white"></i>
                    </div>
                </div>
            </div>
            
            <!-- Card 2: Mahasiswa - Green/Teal Gradient -->
            <div class="stat-card bg-white rounded-2xl shadow-lg p-6 border-l-4 hover:border-opacity-100 transition-all duration-300" style="border-left-color: #10B981; border-left-width: 5px;" onclick="showTabData('mahasiswa')" title="Klik untuk melihat data Mahasiswa">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Mahasiswa</p>
                        <p class="text-4xl font-bold mt-3" style="color: #10B981;"><?php echo count($mahasiswa); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Mahasiswa terdaftar</p>
                    </div>
                    <div class="p-5 rounded-2xl shadow-lg transform hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
                        <i class="fas fa-user-graduate text-3xl text-white"></i>
                    </div>
                </div>
            </div>
            
            <!-- Card 3: Dosen - Navy Blue Gradient (Poliban) -->
            <div class="stat-card bg-white rounded-2xl shadow-lg p-6 border-l-4 hover:border-opacity-100 transition-all duration-300" style="border-left-color: #1E3A8A; border-left-width: 5px;" onclick="showTabData('dosen')" title="Klik untuk melihat data Dosen">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Dosen</p>
                        <p class="text-4xl font-bold mt-3" style="color: #1E3A8A;"><?php echo count($dosen); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Dosen aktif</p>
                    </div>
                    <div class="p-5 rounded-2xl shadow-lg transform hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #1E3A8A 0%, #1E40AF 100%);">
                        <i class="fas fa-chalkboard-teacher text-3xl text-white"></i>
                    </div>
                </div>
            </div>
            
            <!-- Card 4: Jurusan - Orange/Amber Gradient (Poliban) -->
            <div class="stat-card bg-white rounded-2xl shadow-lg p-6 border-l-4 hover:border-opacity-100 transition-all duration-300" style="border-left-color: #F59E0B; border-left-width: 5px;" onclick="showTabData('jurusan')" title="Klik untuk melihat data Jurusan">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Jurusan</p>
                        <p class="text-4xl font-bold mt-3" style="color: #F59E0B;"><?php echo count($jurusan); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Jurusan tersedia</p>
                    </div>
                    <div class="p-5 rounded-2xl shadow-lg transform hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);">
                        <i class="fas fa-building text-3xl text-white"></i>
                    </div>
                </div>
            </div>
            
            <!-- Card 5: Prodi - Blue Gradient (Poliban) -->
            <div class="stat-card bg-white rounded-2xl shadow-lg p-6 border-l-4 hover:border-opacity-100 transition-all duration-300" style="border-left-color: #3B82F6; border-left-width: 5px;" onclick="showTabData('prodi')" title="Klik untuk melihat data Prodi">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Prodi</p>
                        <p class="text-4xl font-bold mt-3" style="color: #3B82F6;"><?php echo count($prodi); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Program studi</p>
                    </div>
                    <div class="p-5 rounded-2xl shadow-lg transform hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #2563EB 0%, #3B82F6 100%);">
                        <i class="fas fa-graduation-cap text-3xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 border border-gray-100">
            <div class="flex flex-wrap border-b-2 border-gray-200 gap-4 justify-center md:justify-start">
                <button class="tab-btn active rounded-t-xl" onclick="switchTab('matakuliah', event)">
                    <i class="fas fa-book"></i>Mata Kuliah
                </button>
                <button class="tab-btn rounded-t-xl" onclick="switchTab('mahasiswa', event)">
                    <i class="fas fa-user-graduate"></i>Mahasiswa
                </button>
                <button class="tab-btn rounded-t-xl" onclick="switchTab('dosen', event)">
                    <i class="fas fa-chalkboard-teacher"></i>Dosen
                </button>
                <button class="tab-btn rounded-t-xl" onclick="switchTab('jurusan', event)">
                    <i class="fas fa-building"></i>Jurusan
                </button>
                <button class="tab-btn rounded-t-xl" onclick="switchTab('prodi', event)">
                    <i class="fas fa-graduation-cap"></i>Prodi
                </button>
            </div>

            <!-- Tab: Mata Kuliah -->
            <div id="matakuliah" class="tab-content active mt-6">
                <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-book" style="color: #2563EB;"></i>Data Mata Kuliah
                    </h2>
                    <a href="forms/form_matakuliah.php?action=add" class="px-6 py-3 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center gap-2" style="background: linear-gradient(135deg, #1E3A8A, #2563EB);" onmouseover="this.style.background='linear-gradient(135deg, #1E40AF, #1E3A8A)'" onmouseout="this.style.background='linear-gradient(135deg, #1E3A8A, #2563EB)'">
                        <i class="fas fa-plus"></i>Tambah Mata Kuliah
                    </a>
                </div>

                <!-- Search, Sort, dan Filter -->
                <div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-200">
                    <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                        <input type="hidden" name="tab" value="matakuliah">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-1"></i>Cari Data
                            </label>
                            <input type="text" name="search_mk" value="<?= htmlspecialchars($search_mk) ?>" 
                                   placeholder="Cari mata kuliah, prodi, atau dosen..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div class="min-w-[150px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort mr-1"></i>Urutkan
                            </label>
                            <select name="sort_mk" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="id_mk" <?= $sortBy_mk === 'id_mk' ? 'selected' : '' ?>>ID MK</option>
                                <option value="nama_mk" <?= $sortBy_mk === 'nama_mk' ? 'selected' : '' ?>>Nama Mata Kuliah</option>
                                <option value="sks" <?= $sortBy_mk === 'sks' ? 'selected' : '' ?>>SKS</option>
                                <option value="semester" <?= $sortBy_mk === 'semester' ? 'selected' : '' ?>>Semester</option>
                                <option value="nama_prodi" <?= $sortBy_mk === 'nama_prodi' ? 'selected' : '' ?>>Prodi</option>
                                <option value="nama_dosen" <?= $sortBy_mk === 'nama_dosen' ? 'selected' : '' ?>>Dosen</option>
                            </select>
                        </div>
                        <div class="min-w-[120px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort-amount-down mr-1"></i>Urutan
                            </label>
                            <select name="order_mk" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="ASC" <?= $sortOrder_mk === 'ASC' ? 'selected' : '' ?>>Naik (A-Z)</option>
                                <option value="DESC" <?= $sortOrder_mk === 'DESC' ? 'selected' : '' ?>>Turun (Z-A)</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-filter"></i>Filter
                            </button>
                            <?php if (!empty($search_mk)): ?>
                                <a href="?tab=matakuliah" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center gap-2">
                                    <i class="fas fa-times"></i>Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Mata Kuliah -->
                <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200">
                    <table class="w-full border-collapse bg-white">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">ID MK</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Mata Kuliah</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">SKS</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Semester</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Prodi</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Dosen</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (count($mata_kuliah) > 0): ?>
                                <?php foreach ($mata_kuliah as $index => $mk): ?>
                                    <tr class="table-row <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?=htmlspecialchars($mk['id_mk'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800"><?=htmlspecialchars($mk['nama_mk'])?></td>
                                        <?php 
                                            $sksColor = getSksColor($mk['sks']);
                                            $semesterColor = getSemesterColor($mk['semester']);
                                        ?>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: <?=$sksColor['bg']?>; color: <?=$sksColor['text']?>;">
                                                <?=htmlspecialchars($mk['sks'])?> SKS
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: <?=$semesterColor['bg']?>; color: <?=$semesterColor['text']?>;">
                                                <?=htmlspecialchars($mk['semester'])?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($mk['id_prodi'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($mk['nama_dosen'] ?? '-')?></td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a href="forms/form_matakuliah.php?action=edit&id=<?=urlencode($mk['id_mk'])?>&tab=matakuliah" class="btn-action mr-2 rounded-lg" style="color: #3B82F6;" onmouseover="this.style.color='white'; this.style.backgroundColor='#3B82F6';" onmouseout="this.style.color='#3B82F6'; this.style.backgroundColor='transparent';">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <a href="crud/matakuliah/delete.php?id=<?=urlencode($mk['id_mk'])?>" class="btn-action rounded-lg" style="color: #E62727;" onmouseover="this.style.color='white'; this.style.backgroundColor='#E62727';" onmouseout="this.style.color='#E62727'; this.style.backgroundColor='transparent';" onclick="return confirm('Hapus?')">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-2 block"></i>Tidak ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="mt-6 flex justify-center items-center gap-2">
                            <?php if ($page_mk > 1): ?>
                            <a href="?tab=matakuliah&page_mk=<?= $page_mk - 1 ?>&search_mk=<?= urlencode($search_mk) ?>&sort_mk=<?= $sortBy_mk ?>&order_mk=<?= $sortOrder_mk ?>" 
                               class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fas fa-chevron-left"></i> Sebelumnya
                            </a>
                        <?php endif; ?>
                        
                        <div class="flex gap-1">
                            <?php for ($i = max(1, $page_mk - 2); $i <= min($totalPages, $page_mk + 2); $i++): ?>
                                <a href="?tab=matakuliah&page_mk=<?= $i ?>&search_mk=<?= urlencode($search_mk) ?>&sort_mk=<?= $sortBy_mk ?>&order_mk=<?= $sortOrder_mk ?>" 
                                   class="px-4 py-2 <?= $i === $page_mk ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300' ?> rounded-lg hover:bg-blue-100 transition-colors">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                        
                        <?php if ($page_mk < $totalPages): ?>
                            <a href="?tab=matakuliah&page_mk=<?= $page_mk + 1 ?>&search_mk=<?= urlencode($search_mk) ?>&sort_mk=<?= $sortBy_mk ?>&order_mk=<?= $sortOrder_mk ?>" 
                               class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                Selanjutnya <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4 text-center text-sm text-gray-600">
                        Menampilkan <?= count($mata_kuliah) ?> dari <?= $totalMataKuliah ?> data (Halaman <?= $page_mk ?> dari <?= $totalPages ?>)
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab: Mahasiswa -->
            <div id="mahasiswa" class="tab-content mt-6">
                <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-user-graduate" style="color: #10B981;"></i>Data Mahasiswa
                    </h2>
                    <a href="forms/form_mahasiswa.php?action=add" class="px-6 py-3 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center gap-2" style="background: linear-gradient(135deg, #10B981, #059669);" onmouseover="this.style.background='linear-gradient(135deg, #059669, #047857)'" onmouseout="this.style.background='linear-gradient(135deg, #10B981, #059669)'">
                        <i class="fas fa-plus"></i>Tambah Mahasiswa
                    </a>
                </div>

                <!-- Search, Sort, dan Filter -->
                <div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-200">
                    <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                        <input type="hidden" name="tab" value="mahasiswa">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-1"></i>Cari Data
                            </label>
                            <input type="text" name="search_mhs" value="<?= htmlspecialchars($search_mhs) ?>" 
                                   placeholder="Cari NIM, nama mahasiswa, atau prodi..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>
                        <div class="min-w-[150px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort mr-1"></i>Urutkan
                            </label>
                            <select name="sort_mhs" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="nim" <?= $sortBy_mhs === 'nim' ? 'selected' : '' ?>>NIM</option>
                                <option value="nama_mhs" <?= $sortBy_mhs === 'nama_mhs' ? 'selected' : '' ?>>Nama Mahasiswa</option>
                                <option value="kelas" <?= $sortBy_mhs === 'kelas' ? 'selected' : '' ?>>Kelas</option>
                                <option value="semester" <?= $sortBy_mhs === 'semester' ? 'selected' : '' ?>>Semester</option>
                                <option value="status" <?= $sortBy_mhs === 'status' ? 'selected' : '' ?>>Status</option>
                                <option value="nama_prodi" <?= $sortBy_mhs === 'nama_prodi' ? 'selected' : '' ?>>Prodi</option>
                            </select>
                        </div>
                        <div class="min-w-[120px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort-amount-down mr-1"></i>Urutan
                            </label>
                            <select name="order_mhs" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="ASC" <?= $sortOrder_mhs === 'ASC' ? 'selected' : '' ?>>Naik (A-Z)</option>
                                <option value="DESC" <?= $sortOrder_mhs === 'DESC' ? 'selected' : '' ?>>Turun (Z-A)</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-filter"></i>Filter
                            </button>
                            <?php if (!empty($search_mhs)): ?>
                                <a href="?tab=mahasiswa" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center gap-2">
                                    <i class="fas fa-times"></i>Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Mahasiswa -->
                <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200">
                    <table class="w-full border-collapse bg-white">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">NIM</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Nama</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Jenis Kelamin</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Prodi</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">ID Jurusan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Kelas</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Semester</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (count($mahasiswa) > 0): ?>
                                <?php foreach ($mahasiswa as $index => $m): ?>
                                    <tr class="table-row <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?=htmlspecialchars($m['nim'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800"><?=htmlspecialchars($m['nama_mhs'])?></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold <?=($m['jenis_kelamin']??'')==='L'?'bg-blue-100 text-blue-800':(($m['jenis_kelamin']??'')==='P'?'bg-pink-100 text-pink-800':'bg-gray-100 text-gray-800')?>">
                                                <?=htmlspecialchars($m['jenis_kelamin'] ?? '-')?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($m['nama_prodi'] ?? $m['id_prodi'] ?? '-')?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($m['id_jurusan'] ?? '-')?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($m['kelas'] ?? '-')?></td>
                                        <td class="px-6 py-4 text-center"><span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: rgba(59, 130, 246, 0.1); color: #3B82F6;"><?=htmlspecialchars($m['semester'] ?? '-')?></span></td>
                                        <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold <?=($m['status']==='aktif')?'bg-green-100 text-green-800':'bg-red-100 text-red-800'?>"><?=htmlspecialchars($m['status'] ?? 'aktif')?></span></td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a href="forms/form_mahasiswa.php?action=edit&nim=<?=urlencode($m['nim'])?>&tab=mahasiswa" class="btn-action mr-2 rounded-lg" style="color: #10B981;" onmouseover="this.style.color='white'; this.style.backgroundColor='#10B981';" onmouseout="this.style.color='#10B981'; this.style.backgroundColor='transparent';">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <a href="crud/mahasiswa/delete.php?nim=<?=urlencode($m['nim'])?>" class="btn-action rounded-lg" style="color: #E62727;" onmouseover="this.style.color='white'; this.style.backgroundColor='#E62727';" onmouseout="this.style.color='#E62727'; this.style.backgroundColor='transparent';" onclick="return confirm('Hapus?')">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="9" class="px-6 py-12 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-2 block"></i>Tidak ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab: Dosen -->
            <div id="dosen" class="tab-content mt-6">
                <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-chalkboard-teacher" style="color: #1E3A8A;"></i>Data Dosen
                    </h2>
                    <a href="forms/form_dosen.php?action=add" class="px-6 py-3 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center gap-2" style="background: linear-gradient(135deg, #1E3A8A, #1E40AF);" onmouseover="this.style.background='linear-gradient(135deg, #1E40AF, #1E3A8A)'" onmouseout="this.style.background='linear-gradient(135deg, #1E3A8A, #1E40AF)'">
                        <i class="fas fa-plus"></i>Tambah Dosen
                    </a>
                </div>

                <!-- Search, Sort, dan Filter -->
                <div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-200">
                    <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                        <input type="hidden" name="tab" value="dosen">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-1"></i>Cari Data
                            </label>
                            <input type="text" name="search_dosen" value="<?= htmlspecialchars($search_dosen) ?>" 
                                   placeholder="Cari ID atau nama dosen..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div class="min-w-[150px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort mr-1"></i>Urutkan
                            </label>
                            <select name="sort_dosen" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="id_dosen" <?= $sortBy_dosen === 'id_dosen' ? 'selected' : '' ?>>ID Dosen</option>
                                <option value="nama_dosen" <?= $sortBy_dosen === 'nama_dosen' ? 'selected' : '' ?>>Nama Dosen</option>
                                <option value="jenis_kelamin" <?= $sortBy_dosen === 'jenis_kelamin' ? 'selected' : '' ?>>Jenis Kelamin</option>
                            </select>
                        </div>
                        <div class="min-w-[120px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort-amount-down mr-1"></i>Urutan
                            </label>
                            <select name="order_dosen" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="ASC" <?= $sortOrder_dosen === 'ASC' ? 'selected' : '' ?>>Naik (A-Z)</option>
                                <option value="DESC" <?= $sortOrder_dosen === 'DESC' ? 'selected' : '' ?>>Turun (Z-A)</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-filter"></i>Filter
                            </button>
                            <?php if (!empty($search_dosen)): ?>
                                <a href="?tab=dosen" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center gap-2">
                                    <i class="fas fa-times"></i>Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Dosen -->
                <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200">
                    <table class="w-full border-collapse bg-white">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Nama Dosen</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Jenis Kelamin</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (count($dosen) > 0): ?>
                                <?php foreach ($dosen as $index => $d): ?>
                                    <tr class="table-row <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?=htmlspecialchars($d['id_dosen'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800"><?=htmlspecialchars($d['nama_dosen'])?></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold <?=($d['jenis_kelamin']??'')==='L'?'bg-blue-100 text-blue-800':(($d['jenis_kelamin']??'')==='P'?'bg-pink-100 text-pink-800':'bg-gray-100 text-gray-800')?>">
                                                <?=htmlspecialchars($d['jenis_kelamin'] ?? '-')?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a href="forms/form_dosen.php?action=edit&id=<?=urlencode($d['id_dosen'])?>&tab=dosen" class="btn-action mr-2 rounded-lg" style="color: #3B82F6;" onmouseover="this.style.color='white'; this.style.backgroundColor='#3B82F6';" onmouseout="this.style.color='#3B82F6'; this.style.backgroundColor='transparent';">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <a href="crud/dosen/delete.php?id=<?=urlencode($d['id_dosen'])?>" class="btn-action rounded-lg" style="color: #E62727;" onmouseover="this.style.color='white'; this.style.backgroundColor='#E62727';" onmouseout="this.style.color='#E62727'; this.style.backgroundColor='transparent';" onclick="return confirm('Hapus?')">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-2 block"></i>Tidak ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab: Jurusan -->
            <div id="jurusan" class="tab-content mt-6">
                <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-building" style="color: #F59E0B;"></i>Data Jurusan
                    </h2>
                    <a href="forms/form_jurusan.php?action=add" class="px-6 py-3 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center gap-2" style="background: linear-gradient(135deg, #F59E0B, #D97706);" onmouseover="this.style.background='linear-gradient(135deg, #D97706, #B45309)'" onmouseout="this.style.background='linear-gradient(135deg, #F59E0B, #D97706)'">
                        <i class="fas fa-plus"></i>Tambah Jurusan
                    </a>
                </div>

                <!-- Search, Sort, dan Filter -->
                <div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-200">
                    <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                        <input type="hidden" name="tab" value="jurusan">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-1"></i>Cari Data
                            </label>
                            <input type="text" name="search_jurusan" value="<?= htmlspecialchars($search_jurusan) ?>" 
                                   placeholder="Cari ID, nama jurusan, atau kepala jurusan..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>
                        <div class="min-w-[150px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort mr-1"></i>Urutkan
                            </label>
                            <select name="sort_jurusan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                                <option value="id_jurusan" <?= $sortBy_jurusan === 'id_jurusan' ? 'selected' : '' ?>>ID Jurusan</option>
                                <option value="nama_jurusan" <?= $sortBy_jurusan === 'nama_jurusan' ? 'selected' : '' ?>>Nama Jurusan</option>
                                <option value="kepala_jurusan" <?= $sortBy_jurusan === 'kepala_jurusan' ? 'selected' : '' ?>>Kepala Jurusan</option>
                            </select>
                        </div>
                        <div class="min-w-[120px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort-amount-down mr-1"></i>Urutan
                            </label>
                            <select name="order_jurusan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                                <option value="ASC" <?= $sortOrder_jurusan === 'ASC' ? 'selected' : '' ?>>Naik (A-Z)</option>
                                <option value="DESC" <?= $sortOrder_jurusan === 'DESC' ? 'selected' : '' ?>>Turun (Z-A)</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-filter"></i>Filter
                            </button>
                            <?php if (!empty($search_jurusan)): ?>
                                <a href="?tab=jurusan" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center gap-2">
                                    <i class="fas fa-times"></i>Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Jurusan -->
                <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200">
                    <table class="w-full border-collapse bg-white">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">ID Jurusan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Nama Jurusan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Kepala Jurusan</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (count($jurusan) > 0): ?>
                                <?php foreach ($jurusan as $index => $j): ?>
                                    <tr class="table-row <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?=htmlspecialchars($j['id_jurusan'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800"><?=htmlspecialchars($j['nama_jurusan'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($j['kepala_jurusan'] ?? '-')?></td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a href="forms/form_jurusan.php?action=edit&id=<?=urlencode($j['id_jurusan'])?>&tab=jurusan" class="btn-action mr-2 rounded-lg" style="color: #3B82F6;" onmouseover="this.style.color='white'; this.style.backgroundColor='#3B82F6';" onmouseout="this.style.color='#3B82F6'; this.style.backgroundColor='transparent';">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <a href="crud/jurusan/delete.php?id=<?=urlencode($j['id_jurusan'])?>" class="btn-action rounded-lg" style="color: #E62727;" onmouseover="this.style.color='white'; this.style.backgroundColor='#E62727';" onmouseout="this.style.color='#E62727'; this.style.backgroundColor='transparent';" onclick="return confirm('Hapus?')">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-2 block"></i>Tidak ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab: Prodi -->
            <div id="prodi" class="tab-content mt-6">
                <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-graduation-cap" style="color: #3B82F6;"></i>Data Prodi
                    </h2>
                    <a href="forms/form_prodi.php?action=add" class="px-6 py-3 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center gap-2" style="background: linear-gradient(135deg, #2563EB, #3B82F6);" onmouseover="this.style.background='linear-gradient(135deg, #1E40AF, #2563EB)'" onmouseout="this.style.background='linear-gradient(135deg, #2563EB, #3B82F6)'">
                        <i class="fas fa-plus"></i>Tambah Prodi
                    </a>
                </div>

                <!-- Search, Sort, dan Filter -->
                <div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-200">
                    <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                        <input type="hidden" name="tab" value="prodi">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-1"></i>Cari Data
                            </label>
                            <input type="text" name="search_prodi" value="<?= htmlspecialchars($search_prodi) ?>" 
                                   placeholder="Cari ID, nama prodi, atau jurusan..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div class="min-w-[150px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort mr-1"></i>Urutkan
                            </label>
                            <select name="sort_prodi" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="id_prodi" <?= $sortBy_prodi === 'id_prodi' ? 'selected' : '' ?>>ID Prodi</option>
                                <option value="nama_prodi" <?= $sortBy_prodi === 'nama_prodi' ? 'selected' : '' ?>>Nama Prodi</option>
                                <option value="id_jurusan" <?= $sortBy_prodi === 'id_jurusan' ? 'selected' : '' ?>>ID Jurusan</option>
                                <option value="nama_jurusan" <?= $sortBy_prodi === 'nama_jurusan' ? 'selected' : '' ?>>Nama Jurusan</option>
                            </select>
                        </div>
                        <div class="min-w-[120px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort-amount-down mr-1"></i>Urutan
                            </label>
                            <select name="order_prodi" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="ASC" <?= $sortOrder_prodi === 'ASC' ? 'selected' : '' ?>>Naik (A-Z)</option>
                                <option value="DESC" <?= $sortOrder_prodi === 'DESC' ? 'selected' : '' ?>>Turun (Z-A)</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-filter"></i>Filter
                            </button>
                            <?php if (!empty($search_prodi)): ?>
                                <a href="?tab=prodi" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center gap-2">
                                    <i class="fas fa-times"></i>Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Prodi -->
                <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200">
                    <table class="w-full border-collapse bg-white">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">ID Prodi</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Nama Prodi</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">ID Jurusan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Jurusan</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (count($prodi) > 0): ?>
                                <?php foreach ($prodi as $index => $p): ?>
                                    <tr class="table-row <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?=htmlspecialchars($p['id_prodi'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800"><?=htmlspecialchars($p['nama_prodi'])?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: rgba(59, 130, 246, 0.1); color: #3B82F6;">
                                                <?=htmlspecialchars($p['id_jurusan'] ?? '-')?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700"><?=htmlspecialchars($p['nama_jurusan'] ?? '-')?></td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a href="forms/form_prodi.php?action=edit&id=<?=urlencode($p['id_prodi'])?>&tab=prodi" class="btn-action mr-2 rounded-lg" style="color: #64748B;" onmouseover="this.style.color='white'; this.style.backgroundColor='#64748B';" onmouseout="this.style.color='#64748B'; this.style.backgroundColor='transparent';">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <a href="crud/prodi/delete.php?id=<?=urlencode($p['id_prodi'])?>" class="btn-action rounded-lg" style="color: #E62727;" onmouseover="this.style.color='white'; this.style.backgroundColor='#E62727';" onmouseout="this.style.color='#E62727'; this.style.backgroundColor='transparent';" onclick="return confirm('Hapus?')">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-2 block"></i>Tidak ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName, event) {
            if (event) {
                event.preventDefault();
            }
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));

            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Find and activate the correct button
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => {
                const onclick = btn.getAttribute('onclick');
                if (onclick && onclick.includes(`'${tabName}'`)) {
                    btn.classList.add('active');
                }
            });
            
            // Update URL tanpa reload
            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.pushState({}, '', url);
        }

        // Function to show tab data when card is clicked
        function showTabData(tabName) {
            // Switch to the selected tab
            switchTab(tabName, null);
            
            // Scroll to the tab content smoothly
            setTimeout(() => {
                const tabContent = document.getElementById(tabName);
                if (tabContent) {
                    const tabContainer = document.querySelector('.bg-white.rounded-2xl.shadow-xl');
                    if (tabContainer) {
                        tabContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            }, 100);
        }

        // Check URL parameter on page load
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tabParam = urlParams.get('tab');
            if (tabParam) {
                // Valid tab names
                const validTabs = ['matakuliah', 'mahasiswa', 'dosen', 'jurusan', 'prodi'];
                if (validTabs.includes(tabParam)) {
                    switchTab(tabParam, null);
                }
            }
        });
    </script>
</body>
</html>
