<?php
session_start();

if (!isset($_SESSION['dosen_list'])) {
    $_SESSION['dosen_list'] = [
        ['nip' => 'DSN-001', 'nama' => 'Dr. Siti Rahmawati', 'bidang' => 'Sistem Informasi', 'email' => 'siti.rahmawati@campus.ac.id', 'no_telp' => '081234567890', 'status' => 'Aktif'],
        ['nip' => 'DSN-002', 'nama' => 'Prof. Budi Santoso', 'bidang' => 'Kecerdasan Buatan', 'email' => 'budi.santoso@campus.ac.id', 'no_telp' => '081234567891', 'status' => 'Aktif'],
        ['nip' => 'DSN-003', 'nama' => 'Dewi Lestari, M.Kom', 'bidang' => 'Rekayasa Perangkat Lunak', 'email' => 'dewi.lestari@campus.ac.id', 'no_telp' => '081234567892', 'status' => 'Cuti'],
    ];
}

$successMessage = '';
$errorMessage = '';
$editing = false;
$editIndex = null;
$formData = [
    'nip' => '',
    'nama' => '',
    'bidang' => '',
    'email' => '',
    'no_telp' => '',
    'status' => 'Aktif',
];

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editIndex = (int) $_GET['id'];
    if (isset($_SESSION['dosen_list'][$editIndex])) {
        $editing = true;
        $formData = $_SESSION['dosen_list'][$editIndex];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $editIndex = isset($_POST['id']) ? (int) $_POST['id'] : null;

    $nip = trim($_POST['nip'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $bidang = trim($_POST['bidang'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $noTelp = trim($_POST['no_telp'] ?? '');
    $status = trim($_POST['status'] ?? 'Aktif');

    $formData = [
        'nip' => $nip,
        'nama' => $nama,
        'bidang' => $bidang,
        'email' => $email,
        'no_telp' => $noTelp,
        'status' => $status,
    ];

    if ($nama === '' || $bidang === '' || $email === '' || $noTelp === '') {
        $errorMessage = 'Semua field wajib diisi.';
    } else {
        $dosenList = $_SESSION['dosen_list'];

        if ($action === 'edit' && $editIndex !== null && isset($dosenList[$editIndex])) {
            $dosenList[$editIndex] = $formData;
            $_SESSION['dosen_list'] = $dosenList;
            header('Location: dosen.php?success=' . urlencode('Data dosen berhasil diperbarui.'));
            exit;
        }

        if ($nip === '' || !preg_match('/^DSN-\d{3}$/', $nip)) {
            $dataDosen = $_SESSION['dosen_list'];
            $nipTerakhir = end($dataDosen)['nip'] ?? 'DSN-000';
            $nomor = (int) substr($nipTerakhir, 4) + 1;
            $nip = 'DSN-' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
        }

        $formData['nip'] = $nip;
        $dosenList[] = $formData;
        $_SESSION['dosen_list'] = $dosenList;
        header('Location: dosen.php?success=' . urlencode('Data dosen berhasil ditambahkan.'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $editing ? 'Edit Dosen' : 'Tambah Dosen'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Sistem Tugas Akhir & Skripsi</h1>
        <p>Modul Data Dosen</p>
    </header>

    <nav>
        <a href="index.php">Topik & Bidang Minat</a>
        <a href="dosen.php">Data Dosen</a>
        <a href="form-dosen.php">Tambah Dosen</a>
    </nav>

    <main>
        <h2><?php echo $editing ? 'Edit Data Dosen' : 'Tambah Dosen'; ?></h2>

        <?php if ($successMessage !== ''): ?>
            <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($successMessage); ?></p>
        <?php endif; ?>

        <?php if ($errorMessage !== ''): ?>
            <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($errorMessage); ?></p>
        <?php endif; ?>

        <form action="form-dosen.php" method="post">
            <input type="hidden" name="action" value="<?php echo $editing ? 'edit' : 'create'; ?>">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $editIndex); ?>">
            <?php endif; ?>

            <label for="nip">NIP</label><br>
            <input type="text" id="nip" name="nip" value="<?php echo htmlspecialchars($formData['nip']); ?>" <?php echo $editing ? 'readonly' : ''; ?>><br><br>

            <label for="nama">Nama Dosen</label><br>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($formData['nama']); ?>"><br><br>

            <label for="bidang">Bidang Keahlian</label><br>
            <select id="bidang" name="bidang">
                <option value="">-- Pilih Bidang Keahlian --</option>
                <option value="Sistem Informasi" <?php echo ($formData['bidang'] === 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem Informasi</option>
                <option value="Kecerdasan Buatan" <?php echo ($formData['bidang'] === 'Kecerdasan Buatan') ? 'selected' : ''; ?>>Kecerdasan Buatan</option>
                <option value="Rekayasa Perangkat Lunak" <?php echo ($formData['bidang'] === 'Rekayasa Perangkat Lunak') ? 'selected' : ''; ?>>Rekayasa Perangkat Lunak</option>
                <option value="Jaringan & Keamanan" <?php echo ($formData['bidang'] === 'Jaringan & Keamanan') ? 'selected' : ''; ?>>Jaringan & Keamanan</option>
                <option value="Data Science" <?php echo ($formData['bidang'] === 'Data Science') ? 'selected' : ''; ?>>Data Science</option>
            </select><br><br>

            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>"><br><br>

            <label for="no_telp">No. Telepon</label><br>
            <input type="text" id="no_telp" name="no_telp" value="<?php echo htmlspecialchars($formData['no_telp']); ?>"><br><br>

            <label for="status">Status</label><br>
            <select id="status" name="status">
                <option value="Aktif" <?php echo ($formData['status'] === 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="Cuti" <?php echo ($formData['status'] === 'Cuti') ? 'selected' : ''; ?>>Cuti</option>
                <option value="Tidak Aktif" <?php echo ($formData['status'] === 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select><br><br>

            <input type="submit" value="Simpan">
            <a href="dosen.php">Batal</a>
        </form>
    </main>

    <footer>
        <h3>Identitas Mahasiswa</h3>
        <p>Nama: Mohamad Rasya Dharmawan</p>
        <p>NIM: 10202250026</p>
        <p>Kelas: SI4907</p>
        <p>Kelompok: 11</p>
        <p>Modul Data Dosen</p>
        <p><a href="dosen.php">Kembali ke Daftar Dosen</a></p>
    </footer>

</body>
</html>
