<?php
// Sertakan koneksi database
require_once 'db.php';

// Periksa apakah data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
    $date = isset($_POST['date']) ? $conn->real_escape_string($_POST['date']) : '';
    $message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

    // Validasi data (jika perlu)
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($date)) {
        // Query untuk menyimpan data ke database
        $sql = "INSERT INTO reservations (name, email, phone, date, message)
                VALUES ('$name', '$email', '$phone', '$date', '$message')";

        if ($conn->query($sql) === TRUE) {
            echo "Reservasi berhasil disimpan!";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Semua field wajib diisi!";
    }
} else {
    echo "Metode pengiriman tidak valid.";
}

// Tutup koneksi database
$conn->close();
?>
