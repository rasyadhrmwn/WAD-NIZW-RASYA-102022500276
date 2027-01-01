<?php
session_start();

$successMessage = '';
$errorMessage = '';

$defaultTopik = [
    ['kode' => 'TP-001', 'nama' => 'Sistem Rekomendasi Topik Skripsi', 'rumpun' => 'Sistem Informasi', 'kata_kunci' => 'rekomendasi, minat', 'deskripsi' => 'Membantu mahasiswa memilih topik sesuai minat.'],
    ['kode' => 'TP-002', 'nama' => 'Klasifikasi Sentimen Akademik', 'rumpun' => 'Kecerdasan Buatan', 'kata_kunci' => 'NLP, sentimen', 'deskripsi' => 'Menganalisis opini mahasiswa terhadap layanan akademik.'],
    ['kode' => 'TP-003', 'nama' => 'Dashboard Progres Tugas Akhir', 'rumpun' => 'Data Science', 'kata_kunci' => 'dashboard, visualisasi', 'deskripsi' => 'Menampilkan progres bimbingan dan sidang.'],
    ['kode' => 'TP-004', 'nama' => 'Keamanan Dokumen Skripsi', 'rumpun' => 'Jaringan & Keamanan', 'kata_kunci' => 'enkripsi, akses', 'deskripsi' => 'Melindungi file proposal dan naskah skripsi.'],
];

if (!isset($_SESSION['topik_list'])) {
    $_SESSION['topik_list'] = $defaultTopik;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $rumpun = trim($_POST['rumpun'] ?? '');
    $kataKunci = trim($_POST['kata_kunci'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '' || $rumpun === '' || $kataKunci === '' || $deskripsi === '') {
        $errorMessage = 'Semua field wajib diisi.';
    } else {
        $dataTopik = $_SESSION['topik_list'];
        $kodeTerakhir = end($dataTopik)['kode'] ?? 'TP-000';
        $nomor = (int) substr($kodeTerakhir, 3) + 1;
        $kodeBaru = 'TP-' . str_pad((string)$nomor, 3, '0', STR_PAD_LEFT);

        $dataTopik[] = [
            'kode' => $kodeBaru,
            'nama' => $nama,
            'rumpun' => $rumpun,
            'kata_kunci' => $kataKunci,
            'deskripsi' => $deskripsi,
        ];

        $_SESSION['topik_list'] = $dataTopik;
        $successMessage = 'Topik berhasil ditambahkan.';

        $nama = '';
        $rumpun = '';
        $kataKunci = '';
        $deskripsi = '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Topik</title>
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
    <main>
        <h2>Tambah Topik & Bidang Minat</h2>

        <?php if ($successMessage !== ''): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($successMessage); ?></p>
        <?php endif; ?>

        <?php if ($errorMessage !== ''): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($errorMessage); ?></p>
        <?php endif; ?>

        <form action="form-topik.php" method="post">
            <label for="nama">Nama Topik</label><br>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($nama ?? ''); ?>"><br><br>

            <label for="rumpun">Rumpun Ilmu</label><br>
            <select id="rumpun" name="rumpun">
                <option value="">-- Pilih Rumpun Ilmu --</option>
                <option value="Sistem Informasi" <?php echo (($rumpun ?? '') === 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem Informasi</option>
                <option value="Kecerdasan Buatan" <?php echo (($rumpun ?? '') === 'Kecerdasan Buatan') ? 'selected' : ''; ?>>Kecerdasan Buatan</option>
                <option value="Rekayasa Perangkat Lunak" <?php echo (($rumpun ?? '') === 'Rekayasa Perangkat Lunak') ? 'selected' : ''; ?>>Rekayasa Perangkat Lunak</option>
                <option value="Jaringan & Keamanan" <?php echo (($rumpun ?? '') === 'Jaringan & Keamanan') ? 'selected' : ''; ?>>Jaringan & Keamanan</option>
                <option value="Data Science" <?php echo (($rumpun ?? '') === 'Data Science') ? 'selected' : ''; ?>>Data Science</option>
            </select><br><br>

            <label for="kata_kunci">Kata Kunci</label><br>
            <input type="text" id="kata_kunci" name="kata_kunci" value="<?php echo htmlspecialchars($kataKunci ?? ''); ?>"><br><br>

            <label for="deskripsi">Deskripsi Fokus</label><br>
            <textarea id="deskripsi" name="deskripsi" rows="4" cols="40"><?php echo htmlspecialchars($deskripsi ?? ''); ?></textarea><br><br>

            <input type="submit" value="Simpan">
            <a href="index.php">Batal</a>
        </form>
    </main>

    <footer>
        <h3>Identitas Mahasiswa</h3>
        <p>Nama: Mohamad Rasya Dharmawan</p>
        <p>NIM: 10202250026</p>
        <p>Kelas: SI4907</p>
        <p>Kelompok: 11</p>
        <p>Modul Topik & Bidang Minat</p>
        <p><a href="index.php">Kembali ke Daftar Topik</a></p>
    </footer>

</body>
</html>
