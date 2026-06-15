<?php
// Sertakan koneksi ke database
require_once 'db.php'; // Pastikan file db.php sudah sesuai

// Periksa apakah data dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

    // Validasi data
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Query untuk menyimpan data ke database
        $sql = "INSERT INTO suggestions (name, email, message) VALUES ('$name', '$email', '$message')";

        if ($conn->query($sql) === TRUE) {
            echo "Data berhasil disimpan ke database.";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Semua field wajib diisi.";
    }
} else {
    echo "Metode pengiriman tidak valid.";
}

// Tutup koneksi
$conn->close();
?>
