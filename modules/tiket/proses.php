<?php
// modules/tiket/proses.php — Proses Tambah / Edit Tiket
// Catatan Keamanan Dasar:
// 1. auth_user(): hanya user terautentikasi yang dapat mengakses.
// 2. Cek REQUEST_METHOD === POST untuk mencegah GET tampering.
// 3. filter_input(): sanitasi & validasi input POST.
// 4. Validasi tanggal dengan DateTime untuk memastikan format YYYY-MM-DD.
// 5. Prepared statements (prepare + bind_param) untuk mencegah SQL Injection.
// 6. htmlspecialchars() pada output error untuk mencegah XSS.
// 7. Verifikasi kepemilikan pada UPDATE.
// 8. Segera redirect setelah operasi untuk mencegah double‐submit.

include_once '../../includes/auth.php';
auth_user();

include_once '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

// 1) Sanitasi & ambil data form
$nama    = trim(filter_input(INPUT_POST, 'nama', FILTER_UNSAFE_RAW) ?? '');
$tanggal = trim(filter_input(INPUT_POST, 'tanggal', FILTER_UNSAFE_RAW) ?? '');
$gunung  = trim(filter_input(INPUT_POST, 'gunung', FILTER_UNSAFE_RAW)  ?? '');
$jalur   = trim(filter_input(INPUT_POST, 'jalur', FILTER_UNSAFE_RAW)   ?? '');

// 2) Validasi sederhana
$errors = [];
if ($nama === '') {
    $errors[] = 'Nama harus diisi.';
}
if ($tanggal === '') {
    $errors[] = 'Tanggal harus diisi.';
} else {
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    if (!$d || $d->format('Y-m-d') !== $tanggal) {
        $errors[] = 'Format tanggal tidak valid.';
    }
}
if ($gunung === '' || $jalur === '') {
    $errors[] = 'Gunung dan jalur wajib dipilih.';
}

if ($errors) {
    // Tampilkan error dan link kembali
    foreach ($errors as $err) {
        echo "<div style='text-align:center;margin-top:1rem;color:red;'>"
           . htmlspecialchars($err, ENT_QUOTES, 'UTF-8')
           . "</div>";
    }
    echo "<div style='text-align:center;margin-top:1rem;'><a href='javascript:history.back()'>Kembali</a></div>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 3) Ambil harga dari DB (prepared statement)
$stmtHarga = $conn->prepare("
    SELECT harga
    FROM jalur_pendakian
    WHERE gunung = ? AND jalur = ?
    LIMIT 1
");
$stmtHarga->bind_param("ss", $gunung, $jalur);
$stmtHarga->execute();
$resHarga = $stmtHarga->get_result();
$rowHarga = $resHarga->fetch_assoc();
$stmtHarga->close();

$harga = isset($rowHarga['harga']) && is_numeric($rowHarga['harga'])
         ? (int)$rowHarga['harga']
         : 0;
if ($harga <= 0) {
    echo "<div style='text-align:center;margin-top:2rem;color:red;'>"
       . "Data harga tiket tidak ditemukan.<br>"
       . "<a href='form.php?gunung=" . urlencode($gunung) . "'>Kembali</a>"
       . "</div>";
    exit;
}

// 4) Insert atau Update
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id && $id > 0) {
    // UPDATE: verifikasi kepemilikan tiket
    $stmtCheck = $conn->prepare("
        SELECT 1 FROM tiket
        WHERE id = ? AND user_id = ?
        LIMIT 1
    ");
    $stmtCheck->bind_param("ii", $id, $user_id);
    $stmtCheck->execute();
    $exists = (bool)$stmtCheck->get_result()->fetch_assoc();
    $stmtCheck->close();

    if (!$exists) {
        header("Location: list.php?msg=invalid");
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE tiket
        SET nama = ?, tanggal = ?, gunung = ?, jalur = ?, harga = ?
        WHERE id = ? AND user_id = ?
    ");
    $stmt->bind_param("sssdiii", $nama, $tanggal, $gunung, $jalur, $harga, $id, $user_id);
    $success = $stmt->execute();
    $stmt->close();

    if ($success) {
        header("Location: list.php?msg=updated");
    } else {
        echo "<div style='text-align:center;margin-top:2rem;color:red;'>"
           . "Gagal memperbarui tiket.<br>"
           . "<a href='form.php?id={$id}'>Kembali</a>"
           . "</div>";
    }
    exit;
} else {
    // INSERT baru
    $created_at = date('Y-m-d H:i:s');
    $status     = 'Menunggu';

    $stmt = $conn->prepare("
        INSERT INTO tiket (user_id, nama, tanggal, gunung, jalur, harga, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "issssiss",
        $user_id,
        $nama,
        $tanggal,
        $gunung,
        $jalur,
        $harga,
        $status,
        $created_at
    );
    $success = $stmt->execute();
    $stmt->close();

    if ($success) {
        header("Location: list.php?msg=created");
    } else {
        echo "<div style='text-align:center;margin-top:2rem;color:red;'>"
           . "Gagal menyimpan tiket.<br>"
           . "<a href='form.php?gunung=" . urlencode($gunung) . "'>Kembali</a>"
           . "</div>";
    }
    exit;
}
?>
