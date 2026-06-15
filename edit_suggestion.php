<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

include 'db.php'; // Koneksi ke database

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data suggestion berdasarkan ID
    $result = mysqli_query($conn, "SELECT * FROM suggestions WHERE id = $id");
    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
    $suggestion = mysqli_fetch_assoc($result);
    if (!$suggestion) {
        die("Data tidak ditemukan.");
    }

    // Update data ketika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $updateQuery = "UPDATE suggestions SET name='$name', email='$email', message='$message' WHERE id=$id";
        if (mysqli_query($conn, $updateQuery)) {
            header("Location: saran.php");
            exit();
        } else {
            $error = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: saran.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Saran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-gold {
            background-color: #cc9966;
        }
        .text-gold {
            color: #cc9966;
        }
        .border-gold {
            border-color: #cc9966;
        }
    </style>
</head>
<body class="bg-black text-white font-sans">
    <div class="container mx-auto mt-10">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-lg mx-auto border border-gold">
            <h1 class="text-3xl font-bold text-gold mb-6 text-center">Edit Saran</h1>
            <?php if (isset($error)): ?>
                <p class="text-red-400 mb-4"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-4">
                    <label for="name" class="block text-gold font-semibold mb-2 text-sm">Nama</label>
                    <input type="text" name="name" id="name" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm" value="<?php echo htmlspecialchars($suggestion['name']); ?>">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gold font-semibold mb-2 text-sm">Email</label>
                    <input type="email" name="email" id="email" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm" value="<?php echo htmlspecialchars($suggestion['email']); ?>">
                </div>
                <div class="mb-4">
                    <label for="message" class="block text-gold font-semibold mb-2 text-sm">Saran</label>
                    <textarea name="message" id="message" class="w-full p-2 bg-black border border-gold rounded-lg text-white text-sm"><?php echo htmlspecialchars($suggestion['message']); ?></textarea>
                </div>
                <div class="flex justify-between mt-6">
                    <a href="saran.php" class="bg-black border border-gold text-gold font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out text-sm hover:bg-gold hover:text-white">Kembali</a>
                    <button type="submit" class="bg-gold text-black font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out text-sm hover:bg-black hover:text-white border border-gold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
