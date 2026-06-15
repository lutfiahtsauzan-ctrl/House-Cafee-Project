<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

include 'db.php'; // Pastikan file ini benar

// Mengambil data saran
$suggestions = mysqli_query($conn, "SELECT * FROM suggestions");

if (!$suggestions) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans">
    <div class="container mx-auto mt-10">
        <div class="bg-gray-800 shadow-lg rounded-lg p-8">
            <h1 class="text-4xl font-bold text-white mb-6 text-center">Dashboard Saran</h1>
            <h2 class="text-lg font-semibold text-gray-300 mb-4">Daftar Saran</h2>
            
            <table class="table-auto w-full border-collapse border border-gray-700">
                <thead>
                    <tr class="bg-gray-700">
                        <th class="border border-gray-600 px-4 py-2">ID</th>
                        <th class="border border-gray-600 px-4 py-2">Nama</th>
                        <th class="border border-gray-600 px-4 py-2">Email</th>
                        <th class="border border-gray-600 px-4 py-2">Saran</th>
                        <th class="border border-gray-600 px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($suggestions && mysqli_num_rows($suggestions) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($suggestions)): ?>
                        <tr class="hover:bg-gray-700">
                            <td class="border border-gray-600 px-4 py-2"><?php echo $row['id']; ?></td>
                            <td class="border border-gray-600 px-4 py-2"><?php echo $row['name']; ?></td>
                            <td class="border border-gray-600 px-4 py-2"><?php echo $row['email']; ?></td>
                            <td class="border border-gray-600 px-4 py-2"><?php echo $row['message']; ?></td>
                            <td class="border border-gray-600 px-4 py-2">
                                <a href="edit_suggestion.php?id=<?php echo $row['id']; ?>"
                                   class="text-blue-400 hover:text-blue-600">Edit</a>
                                |
                                <a href="proses_del.php?type=suggestion&id=<?php echo $row['id']; ?>" 
                                   class="text-red-400 hover:text-red-600">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="border border-gray-600 px-4 py-2 text-center">
                                Tidak ada data saran
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="mt-6 flex justify-between">
                <a href="dashboard.html" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-200 ease-in-out">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
