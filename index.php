<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Buku</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <div class="container mx-auto p-8">
    <h2 class="text-3xl font-bold mb-6 text-center">📚 Daftar Buku</h2>
    
    <div class="flex justify-end mb-4">
      <a href="tambah.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Buku</a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
      <table class="min-w-full text-sm text-left border-collapse">
        <thead class="bg-blue-100">
          <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Judul</th>
            <th class="px-4 py-2 border">Stok</th>
            <th class="px-4 py-2 border">Kategori</th>
            <th class="px-4 py-2 border text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM buku");
        while ($row = mysqli_fetch_assoc($result)) :
        ?>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border"><?= $row['id_buku']; ?></td>
            <td class="px-4 py-2 border"><?= $row['judul']; ?></td>
            <td class="px-4 py-2 border"><?= $row['stok']; ?></td>
            <td class="px-4 py-2 border"><?= $row['kategori']; ?></td>
            <td class="px-4 py-2 border text-center">
              <a href="ubah.php?id=<?= $row['id_buku']; ?>" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Ubah</a>
              <a href="hapus.php?id=<?= $row['id_buku']; ?>" onclick="return confirm('Yakin hapus?');" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded ml-2">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
