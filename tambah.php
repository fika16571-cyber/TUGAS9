<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-xl p-6 w-96">
    <h2 class="text-xl font-bold mb-4">➕ Tambah Buku</h2>
    <form method="post" class="space-y-4">
      <div>
        <label class="block">Judul:</label>
        <input type="text" name="judul" required class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block">Stok:</label>
        <input type="number" name="stok" required class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block">Kategori:</label>
        <input type="text" name="kategori" required class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <button type="submit" name="simpan" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Simpan</button>
    </form>
    <a href="index.php" class="block mt-4 text-blue-600 hover:underline">⬅ Kembali</a>

    <?php
    if(isset($_POST['simpan'])){
      $judul = $_POST['judul'];
      $stok = $_POST['stok'];
      $kategori = $_POST['kategori'];

      $sql = "INSERT INTO buku (judul, stok, kategori) VALUES ('$judul','$stok','$kategori')";
      if(mysqli_query($koneksi, $sql)){
          echo "<p class='text-green-600 mt-3'>✅ Data berhasil ditambahkan!</p>";
      } else {
          echo "<p class='text-red-600 mt-3'>❌ Error: ".mysqli_error($koneksi)."</p>";
      }
    }
    ?>
  </div>
</body>
</html>