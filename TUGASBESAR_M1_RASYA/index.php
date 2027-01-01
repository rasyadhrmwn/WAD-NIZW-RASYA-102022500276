<?php
session_start();

if (!isset($_SESSION['topik_list'])) {
    $_SESSION['topik_list'] = [
        ['kode' => 'TP-001', 'nama' => 'Sistem Rekomendasi Topik Skripsi', 'rumpun' => 'Sistem Informasi', 'kata_kunci' => 'rekomendasi, minat', 'deskripsi' => 'Membantu mahasiswa memilih topik sesuai minat.'],
        ['kode' => 'TP-002', 'nama' => 'Klasifikasi Sentimen Akademik', 'rumpun' => 'Kecerdasan Buatan', 'kata_kunci' => 'NLP, sentimen', 'deskripsi' => 'Menganalisis opini mahasiswa terhadap layanan akademik.'],
        ['kode' => 'TP-003', 'nama' => 'Dashboard Progres Tugas Akhir', 'rumpun' => 'Data Science', 'kata_kunci' => 'dashboard, visualisasi', 'deskripsi' => 'Menampilkan progres bimbingan dan sidang.'],
        ['kode' => 'TP-004', 'nama' => 'Keamanan Dokumen Skripsi', 'rumpun' => 'Jaringan & Keamanan', 'kata_kunci' => 'enkripsi, akses', 'deskripsi' => 'Melindungi file proposal dan naskah skripsi.'],
    ];
}

$topikList = $_SESSION['topik_list'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Topik & Bidang Minat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Sistem Tugas Akhir & Skripsi</h1>
        <p>Studi Kasus 11 - Modul Topik & Bidang Minat</p>
    </header>

    <nav>
        <a href="index.php">Topik & Bidang Minat</a>
        <a href="form-topik.php">Tambah Topik</a>
    </nav>

    <main>
        <h2>Topik & Bidang Minat</h2>
        <table>
            <tr>
                <th>Kode</th>
                <th>Nama Topik</th>
                <th>Rumpun Ilmu</th>
                <th>Kata Kunci</th>
                <th>Deskripsi Fokus</th>
            </tr>

            <?php foreach ($topikList as $topik): ?>
                <tr>
                    <td><?php echo htmlspecialchars($topik['kode']); ?></td>
                    <td><?php echo htmlspecialchars($topik['nama']); ?></td>
                    <td><?php echo htmlspecialchars($topik['rumpun']); ?></td>
                    <td><?php echo htmlspecialchars($topik['kata_kunci']); ?></td>
                    <td><?php echo htmlspecialchars($topik['deskripsi']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h2>Rumpun Ilmu / Bidang Minat</h2>
        <ul>
            <li>Sistem Informasi</li>
            <li>Kecerdasan Buatan</li>
            <li>Rekayasa Perangkat Lunak</li>
            <li>Jaringan & Keamanan</li>
            <li>Data Science</li>
        </ul>

        <p><a href="form-topik.php">Tambah topik baru</a></p>
    </main>

    <footer>
        <h3>Identitas Mahasiswa</h3>
        <p>Nama: Mohamad Rasya Dharmawan</p>
        <p>NIM: 10202250026</p>
        <p>Kelas: SI4907</p>
        <p>Kelompok: 11</p>
        <p>Modul Topik & Bidang Minat</p>
    </footer>

</body>
</html>
