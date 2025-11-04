<?php
include 'koneksi.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku=$id");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Buku</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <div class="max-w-md mx-auto bg-white p-8 mt-10 rounded shadow">
    <h2 class="text-2xl font-semibold mb-6 text-center">✏️ Ubah Buku</h2>

    <form action="" method="post" class="space-y-4">
      <input type="hidden" name="id_buku" value="<?= $row['id_buku']; ?>">

      <div>
        <label class="block mb-1 font-medium">Judul</label>
        <input type="text" name="judul" value="<?= $row['judul']; ?>" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block mb-1 font-medium">Stok</label>
        <input type="number" name="stok" value="<?= $row['stok']; ?>" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label class="block mb-1 font-medium">Kategori</label>
        <input type="text" name="kategori" value="<?= $row['kategori']; ?>" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
      </div>

      <div class="flex justify-between">
        <a href="index.php" class="text-gray-600 hover:underline">← Kembali</a>
        <button type="submit" name="update" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Update</button>
      </div>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $id_buku = $_POST['id_buku'];
        $judul = $_POST['judul'];
        $stok = $_POST['stok'];
        $kategori = $_POST['kategori'];

        $query = "UPDATE buku SET judul='$judul', stok='$stok', kategori='$kategori' WHERE id_buku=$id_buku";
        mysqli_query($conn, $query);

        echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
    }
    ?>
  </div>

</body>
</html>
