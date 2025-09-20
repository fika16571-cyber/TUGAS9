<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Buku</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">
  <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-xl p-6">
    <h2 class="text-2xl font-bold mb-4">📚 Data Buku</h2>
    <a href="tambah.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Tambah Buku</a>
    <br><br>
    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-gray-200">
          <th class="border px-4 py-2">ID</th>
          <th class="border px-4 py-2">Judul</th>
          <th class="border px-4 py-2">Stok</th>
          <th class="border px-4 py-2">Kategori</th>
          <th class="border px-4 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM buku";
        $result = mysqli_query($koneksi, $sql);
        while($row = mysqli_fetch_assoc($result)){
          echo "<tr class='hover:bg-gray-100'>
                  <td class='border px-4 py-2'>".$row['id_buku']."</td>
                  <td class='border px-4 py-2'>".$row['judul']."</td>
                  <td class='border px-4 py-2'>".$row['stok']."</td>
                  <td class='border px-4 py-2'>".$row['kategori']."</td>
                  <td class='border px-4 py-2 text-center'>
                    <a href='ubah.php?id=".$row['id_buku']."' class='bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600'>Ubah</a>
                    <a href='hapus.php?id=".$row['id_buku']."' onclick='return confirm(\"Yakin?\")' class='bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700'>Hapus</a>
                  </td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>