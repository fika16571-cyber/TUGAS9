<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ubah Buku</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-xl p-6 w-96">
    <h2 class="text-xl font-bold mb-4">✏ Ubah Buku</h2>
    <?php
    $id = $_GET['id'];
    $sql = "SELECT * FROM buku WHERE id_buku=$id";
    $result = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($result);
    ?>
    <form method="post" class="space-y-4">
      <div>
        <label class="block">Judul:</label>
        <input type="text" name="judul" value="<?= $data['judul'] ?>" required class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block">Stok:</label>
        <input type="number" name="stok" value="<?= $data['stok'] ?>" required class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block">Kategori:</label>
        <input type="text" name="kategori" value="<?= $data['kategori'] ?>" required class="w-full border px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <button type="submit" name="update" class="w-full bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600">Update</button>
    </form>
    <a href="index.php" class="block mt-4 text-blue-600 hover:underline">⬅ Kembali</a>

    <?php
    if(isset($_POST['update'])){
      $judul = $_POST['judul'];
      $stok = $_POST['stok'];
      $kategori = $_POST['kategori'];

      $sql = "UPDATE buku SET judul='$judul', stok='$stok', kategori='$kategori' WHERE id_buku=$id";
      if(mysqli_query($koneksi, $sql)){
          echo "<p class='text-green-600 mt-3'>✅ Data berhasil diupdate!</p>";
      } else {
          echo "<p class='text-red-600 mt-3'>❌ Error: ".mysqli_error($koneksi)."</p>";
      }
    }
    ?>
  </div>
</body>
</html>