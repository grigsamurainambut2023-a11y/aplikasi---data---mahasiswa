<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

function aman(string $data): string {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// PROSES TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $prodi = trim($_POST['prodi']);
    $angkatan = $_POST['angkatan'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO mahasiswa (nim, nama, prodi, angkatan)
         VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssss",
        $nim, $nama, $prodi, $angkatan);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?pesan=tambah");
    } else {
        header("Location: dashboard.php?pesan=gagal");
    }
    exit;
}

// PROSES UBAH DATA
if (isset($_POST['ubah'])) {
    $nim = $_POST['nim'];
    $nama = trim($_POST['nama']);
    $prodi = trim($_POST['prodi']);
    $angkatan = $_POST['angkatan'];

    $stmt = mysqli_prepare($conn,
        "UPDATE mahasiswa SET nama=?, prodi=?, angkatan=?
         WHERE nim=?");

    mysqli_stmt_bind_param($stmt, "ssss",
        $nama, $prodi, $angkatan, $nim);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?pesan=ubah");
    } else {
        header("Location: dashboard.php?pesan=gagal");
    }
    exit;
}

// PROSES HAPUS DATA
if (isset($_POST['hapus'])) {
    $nim = $_POST['nim'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM mahasiswa WHERE nim=?");

    mysqli_stmt_bind_param($stmt, "s", $nim);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?pesan=hapus");
    } else {
        header("Location: dashboard.php?pesan=gagal");
    }
    exit;
}

// PENCARIAN DAN FILTER
$cari = $_GET['cari'] ?? '';
$filter = $_GET['angkatan'] ?? '';

$sql = "SELECT * FROM mahasiswa WHERE 1=1";

if ($cari !== '') {
    $c = mysqli_real_escape_string($conn, $cari);
    $sql .= " AND (nim LIKE '%$c%' OR nama LIKE '%$c%')";
}

if ($filter !== '') {
    $f = mysqli_real_escape_string($conn, $filter);
    $sql .= " AND angkatan = '$f'";
}

$sql .= " ORDER BY nim ASC";
$data = mysqli_query($conn, $sql);

// DATA UNTUK FORM EDIT
$edit = null;

if (isset($_GET['edit'])) {
    $nimEdit = $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM mahasiswa WHERE nim=?");

    mysqli_stmt_bind_param($stmt, "s", $nimEdit);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $edit = mysqli_fetch_assoc($hasil);
}

// JUMLAH MAHASISWA
$total = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM mahasiswa")
)['jumlah'];

$pesan = $_GET['pesan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <header>
        <div>
            <h2>Data Mahasiswa</h2>
            <p>Selamat datang, Admin!</p>
        </div>
        <a href="logout.php" class="btn-logout">Logout</a>
    </header>

    <div class="summary">
        <div class="summary-card">
            <h3><?= $total ?></h3>
            <p>Total Mahasiswa</p>
        </div>
    </div>

    <?php
    $pesanTeks = [
        'tambah' => 'Data mahasiswa berhasil ditambahkan!',
        'ubah' => 'Data mahasiswa berhasil diperbarui!',
        'hapus' => 'Data mahasiswa berhasil dihapus!',
        'gagal' => 'Proses gagal! Periksa data atau NIM yang dimasukkan.'
    ];
    ?>

    <?php if (isset($pesanTeks[$pesan])): ?>
        <div class="alert <?= $pesan == 'gagal' ? 'error' : 'success' ?>">
            <?= aman($pesanTeks[$pesan]) ?>
        </div>
    <?php endif; ?>

    <section class="form-section">
        <h3><?= $edit ? 'Ubah Data Mahasiswa' : 'Tambah Mahasiswa' ?></h3>

        <form method="POST" action="dashboard.php" class="student-form">

            <label>NIM</label>
            <input type="text" name="nim"
                value="<?= aman($edit['nim'] ?? '') ?>"
                placeholder="Masukkan NIM" required>

            <label>Nama Mahasiswa</label>
            <input type="text" name="nama"
                value="<?= aman($edit['nama'] ?? '') ?>"
                placeholder="Masukkan nama" required>

            <label>Program Studi</label>
            <input type="text" name="prodi"
                value="<?= aman($edit['prodi'] ?? '') ?>"
                placeholder="Contoh: Informatika" required>

            <label>Angkatan</label>
            <select name="angkatan" required>
                <option value="">Pilih Angkatan</option>

                <?php for ($tahun = 2019; $tahun <= 2026; $tahun++): ?>
                    <option value="<?= $tahun ?>"
                        <?= isset($edit['angkatan']) && $edit['angkatan'] == $tahun ? 'selected' : '' ?>>
                        <?= $tahun ?>
                    </option>
                <?php endfor; ?>
            </select>

            <?php if ($edit): ?>
                <button type="submit" name="ubah">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn-cancel">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah">Tambah Data</button>
            <?php endif; ?>

        </form>
    </section>

    <section class="table-section">
        <h3>Daftar Mahasiswa</h3>

        <form method="GET" class="search-form">
            <input type="text" name="cari"
                placeholder="Cari NIM atau nama..."
                value="<?= aman($cari) ?>">

            <select name="angkatan">
                <option value="">Semua Angkatan</option>

                <?php for ($tahun = 2019; $tahun <= 2026; $tahun++): ?>
                    <option value="<?= $tahun ?>"
                        <?= $filter == $tahun ? 'selected' : '' ?>>
                        <?= $tahun ?>
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit">Cari</button>
            <a href="dashboard.php" class="btn-cancel">Reset</a>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($m = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= aman($m['nim']) ?></td>
                            <td><?= aman($m['nama']) ?></td>
                            <td><?= aman($m['prodi']) ?></td>
                            <td><?= aman($m['angkatan']) ?></td>
                            <td class="action">

                                <a class="btn-edit"
                                    href="dashboard.php?edit=<?= urlencode($m['nim']) ?>">
                                    Edit
                                </a>

                                <form method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <input type="hidden" name="nim"
                                        value="<?= aman($m['nim']) ?>">
                                    <button type="submit" name="hapus"
                                        class="btn-delete">Hapus</button>
                                </form>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data mahasiswa.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

</body>
</html>
