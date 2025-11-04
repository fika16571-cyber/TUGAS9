<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <div class="max-w-md mx-auto bg-white p-8 mt-10 rounded shadow">
    <h2 class="text-2xl font-semibold mb-6 text-center">➕ Tambah Buku</h2>

    <form action="" method="post" class="space-y-4">
      <div>
        <label class="block mb-1 font-medium">Judul</label>
        <input type="text" name="judul" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block mb-1 font-medium">Stok</label>
        <input type="number" name="stok" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block mb-1 font-medium">Kategori</label>
        <input type="text" name="kategori" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
      </div>

      <div class="flex justify-between">
        <a href="index.php" class="text-gray-600 hover:underline">← Kembali</a>
        <button type="submit" name="simpan" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
      </div>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $judul = $_POST['judul'];
        $stok = $_POST['stok'];
        $kategori = $_POST['kategori'];

        $query = "INSERT INTO buku (judul, stok, kategori) VALUES ('$judul', '$stok', '$kategori')";
        mysqli_query($conn, $query);

        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    }
    ?>
  </div>

</body>
</html>
