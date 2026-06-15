<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

include 'db.php'; 

// Mengambil data reservasi
$reservations = mysqli_query($conn, "SELECT * FROM reservations");

if (!$reservations) {
    die("Query gagal: " . mysqli_error($conn));
}
?>
<?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
<div class="alert <?php echo ($_GET['status'] == 'success') ? 'alert-success' : 'alert-error'; ?>">
    <?php echo htmlspecialchars($_GET['message']); ?>
</div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Reservasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-200 font-sans">
    <div class="container mx-auto mt-10">
        <div class="bg-gray-800 shadow-lg rounded-xl p-8">
            <h1 class="text-3xl font-semibold text-center text-white mb-6">Dashboard Reservasi</h1>
            <h2 class="text-lg font-medium text-gray-300 mb-4">Daftar Reservasi</h2>
            
            <!-- Alert jika ada status dan pesan -->
            <?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
            <div class="alert <?php echo ($_GET['status'] == 'success') ? 'bg-green-600 text-green-100' : 'bg-red-600 text-red-100'; ?> p-4 rounded-lg mb-4">
                <?php echo htmlspecialchars($_GET['message']); ?>
            </div>
            <?php endif; ?>
            
            <!-- Tabel Reservasi -->
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="table-auto w-full border-collapse border border-gray-700">
                    <thead>
                        <tr class="bg-gray-700 text-white">
                            <th class="px-4 py-2 text-left border border-gray-600">ID</th>
                            <th class="px-4 py-2 text-left border border-gray-600">Nama</th>
                            <th class="px-4 py-2 text-left border border-gray-600">Email</th>
                            <th class="px-4 py-2 text-left border border-gray-600">Telepon</th>
                            <th class="px-4 py-2 text-left border border-gray-600">Tanggal Reservasi</th>
                            <th class="px-4 py-2 text-left border border-gray-600">Pesan</th>
                            <th class="px-4 py-2 text-left border border-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-white">
                        <?php if ($reservations && mysqli_num_rows($reservations) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($reservations)): ?>
                            <tr class="hover:bg-gray-700">
                                <td class="border border-gray-600 px-4 py-2"><?php echo $row['id']; ?></td>
                                <td class="border border-gray-600 px-4 py-2"><?php echo $row['name']; ?></td>
                                <td class="border border-gray-600 px-4 py-2"><?php echo $row['email']; ?></td>
                                <td class="border border-gray-600 px-4 py-2"><?php echo $row['phone']; ?></td>
                                <td class="border border-gray-600 px-4 py-2"><?php echo $row['date']; ?></td>
                                <td class="border border-gray-600 px-4 py-2"><?php echo $row['message']; ?></td>
                                <td class="border border-gray-600 px-4 py-2">
                                    <a href="edit_reservation.php?id=<?php echo $row['id']; ?>" 
                                        class="text-blue-400 hover:text-blue-600 font-medium">Edit</a> |
                                    <a href="proses_del.php?type=reservation&id=<?php echo $row['id']; ?>" 
                                        class="text-red-400 hover:text-red-600 font-medium">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="border-t border-white px-4 py-2 text-center text-gray-400">
                                    Tidak ada data reservasi
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Kembali ke Dashboard Button -->
            <div class="mt-6 flex justify-between">
                <a href="dashboard.html" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-200 ease-in-out">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
