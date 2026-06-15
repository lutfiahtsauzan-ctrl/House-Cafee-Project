<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

include 'db.php'; // Koneksi ke database

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data reservasi berdasarkan ID
    $result = mysqli_query($conn, "SELECT * FROM reservations WHERE id = $id");
    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
    $reservation = mysqli_fetch_assoc($result);
    if (!$reservation) {
        die("Data tidak ditemukan.");
    }

    // Update data ketika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $date = mysqli_real_escape_string($conn, $_POST['date']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $updateQuery = "UPDATE reservations SET name='$name', email='$email', phone='$phone', date='$date', message='$message' WHERE id=$id";
        if (mysqli_query($conn, $updateQuery)) {
            header("Location: reservasi.php");
            exit();
        } else {
            $error = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: reservasi.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-gold {
            background-color: #cc9966;
        }
        .text-gold {
            color: #cc9966;
        }
    </style>
</head>
<body class="bg-black text-white font-sans">
    <div class="container mx-auto mt-10">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-lg mx-auto border border-gold">
            <h1 class="text-3xl font-bold text-gold mb-6 text-center">Edit Reservasi</h1>
            <?php if (isset($error)): ?>
                <p class="text-red-400 mb-4"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-4">
                    <label for="name" class="block text-gold font-semibold mb-2 text-sm">Nama</label>
                    <input type="text" name="name" id="name" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm" value="<?php echo htmlspecialchars($reservation['name']); ?>">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gold font-semibold mb-2 text-sm">Email</label>
                    <input type="email" name="email" id="email" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm" value="<?php echo htmlspecialchars($reservation['email']); ?>">
                </div>
                <div class="mb-4">
                    <label for="phone" class="block text-gold font-semibold mb-2 text-sm">Telepon</label>
                    <input type="text" name="phone" id="phone" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm" value="<?php echo htmlspecialchars($reservation['phone']); ?>">
                </div>
                <div class="mb-4">
                    <label for="date" class="block text-gold font-semibold mb-2 text-sm">Tanggal</label>
                    <input type="date" name="date" id="date" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm" value="<?php echo htmlspecialchars($reservation['date']); ?>">
                </div>
                <div class="mb-4">
                    <label for="message" class="block text-gold font-semibold mb-2 text-sm">Pesan</label>
                    <textarea name="message" id="message" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm"><?php echo htmlspecialchars($reservation['message']); ?></textarea>
                </div>
                <div class="flex justify-between mt-6">
                    <a href="reservasi.php" class="bg-black border border-gold text-gold font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out text-sm hover:bg-gold hover:text-white">Kembali</a>
                    <button type="submit" class="bg-gold text-black font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out text-sm hover:bg-white hover:text-gold border border-gold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
