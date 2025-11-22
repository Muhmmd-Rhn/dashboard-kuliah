<?php
// Menghubungkan ke file koneksi di folder Fungsi PHP
include_once 'Fungsi PHP/koneksi.php';
include_once 'Fungsi PHP/index_functions.php';

// Menggunakan prepared statement untuk keamanan
// Mengambil data dengan JOIN untuk mendapatkan informasi lengkap
$stmt = $conn->prepare("SELECT mk.id_mk, mk.nama_mk, mk.sks, mk.semester, p.nama_prodi, d.nama_dosen, mk.id_prodi, mk.id_dosen
                        FROM mata_kuliah mk
                        LEFT JOIN prodi p ON mk.id_prodi = p.id_prodi
                        LEFT JOIN dosen d ON mk.id_dosen = d.id_dosen
                        ORDER BY mk.id_mk ASC");
$stmt->execute();
$result = $stmt->get_result();

// Menampilkan data dalam tabel HTML dengan styling modern
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen p-8">
    <div class="container mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">
            <i class="fas fa-book mr-2 text-purple-600"></i>Data Mata Kuliah
        </h1>
        
        <?php if ($result->num_rows > 0): ?>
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
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php 
                        $index = 0;
                        while($row = $result->fetch_assoc()): 
                            $index++;
                        ?>
                            <tr class="<?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?> hover:bg-gray-100 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= htmlspecialchars($row["id_mk"], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($row["nama_mk"], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: rgba(139, 92, 246, 0.1); color: #8B5CF6;">
                                        <?= htmlspecialchars($row["sks"], ENT_QUOTES, 'UTF-8') ?> SKS
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: rgba(139, 92, 246, 0.1); color: #8B5CF6;">
                                        <?= htmlspecialchars($row["semester"], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($row["nama_prodi"] ?? $row["id_prodi"] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($row["nama_dosen"] ?? ($row["id_dosen"] ? $row["id_dosen"] : '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <i class="fas fa-inbox text-6xl text-gray-400 mb-4"></i>
                <p class="text-gray-500 text-lg">Tidak ada data untuk ditampilkan.</p>
            </div>
        <?php endif; ?>
        
        <div class="mt-6">
            <a href="index.php" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
    
    <?php
    $stmt->close();
    if (isset($conn) && $conn instanceof mysqli) $conn->close();
    ?>
</body>
</html>
