<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

include 'db.php'; // Menghubungkan ke database

// Periksa apakah ID tersedia
if (isset($_GET['type']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $type = $_GET['type'];

    // Query berdasarkan tipe (reservasi atau saran)
    if ($type === 'reservation') {
        $query = "SELECT * FROM reservations WHERE id = $id";
    } elseif ($type === 'suggestion') {
        $query = "SELECT * FROM suggestions WHERE id = $id";
    } else {
        die("Tipe data tidak valid.");
    }

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data tidak ditemukan.");
    }
} else {
    die("ID tidak valid.");
}

// Jika tombol konfirmasi ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($type === 'reservation') {
        $delete_query = "DELETE FROM reservations WHERE id = $id";
    } elseif ($type === 'suggestion') {
        $delete_query = "DELETE FROM suggestions WHERE id = $id";
    }

    if (mysqli_query($conn, $delete_query)) {
        if ($type === 'reservation') {
            header('Location: reservasi.php?status=success&message=Reservasi berhasil dihapus');
        } elseif ($type === 'suggestion') {
            header('Location: saran.php?status=success&message=Saran berhasil dihapus');
        }
        exit();
    } else {
        echo "Terjadi kesalahan saat menghapus data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
    body {
        font-family: 'Poppins', Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #000000;
        color: #cc9966;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        background: #000000;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(204, 153, 102, 0.3);
        text-align: center;
        max-width: 400px;
        width: 90%;
        animation: fadeIn 0.5s ease;
        border: 2px solid #cc9966;
    }

    .container h1 {
        margin: 0 0 20px;
        font-size: 1.8rem;
        color: #cc9966;
    }

    .container p {
        margin: 10px 0 20px;
        font-size: 1rem;
        color: #ffffff;
    }

    table {
        width: 100%;
        margin-bottom: 20px;
        border-collapse: collapse;
    }

    table th, table td {
        text-align: left;
        padding: 8px;
        font-size: 0.9rem;
        color: #ffffff;
    }

    table th {
        font-weight: 600;
        color: #cc9966;
    }

    .btn {
        display: inline-block;
        padding: 12px 25px;
        margin: 10px 5px 0;
        border: none;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
    }

    .btn-danger {
        background: #cc9966;
        color: #000000;
    }

    .btn-secondary {
        background: #333333;
        color: #cc9966;
        border: 1px solid #cc9966;
    }

    .btn:hover {
        transform: translateY(-3px);
    }

    .btn-danger:hover {
        background: #b3865c;
    }

    .btn-secondary:hover {
        background: #4d4d4d;
        color: #ffffff;
    }

    /* Animasi untuk fade-in efek */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    </style>
</head>
<body>
<div class="container">
    <h1>Konfirmasi Hapus</h1>
    <p>Apakah Anda yakin ingin menghapus data berikut?</p>

    <table>
        <tr>
            <th>Nama:</th>
            <td><?php echo htmlspecialchars($data['name']); ?></td>
        </tr>
        <tr>
            <th>Email:</th>
            <td><?php echo htmlspecialchars($data['email']); ?></td>
        </tr>
        <?php if ($type === 'reservation'): ?>
        <tr>
            <th>Tanggal Reservasi:</th>
            <td><?php echo htmlspecialchars($data['date']); ?></td>
        </tr>
        <tr>
            <th>Pesan:</th>
            <td><?php echo htmlspecialchars($data['message']); ?></td>
        </tr>
        <?php elseif ($type === 'suggestion'): ?>
        <tr>
            <th>Saran:</th>
            <td><?php echo htmlspecialchars($data['message']); ?></td>
        </tr>
        <?php endif; ?>
    </table>

    <form method="POST">
        <button type="submit" class="btn btn-danger">Hapus</button>
        <a href="<?php echo ($type === 'reservation') ? 'reservasi.php' : 'saran.php'; ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>

