<?php
// File: editdata.php
include 'koneksi.php';

// Fungsi untuk mengambil data mahasiswa berdasarkan NIM
function getMahasiswaByNim($nim) {
    global $conn;
    
    $nim = mysqli_real_escape_string($conn, $nim);
    $sql = "SELECT * FROM mahasiswa WHERE nim = '$nim'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    } else {
        return null;
    }
}

// Fungsi untuk update data mahasiswa
function updateMahasiswa($nim, $nama, $jurusan) {
    global $conn;
    
    $nim = mysqli_real_escape_string($conn, $nim);
    $nama = mysqli_real_escape_string($conn, $nama);
    $jurusan = mysqli_real_escape_string($conn, $jurusan);
    
    $sql = "UPDATE mahasiswa SET nama = '$nama', jurusan = '$jurusan' WHERE nim = '$nim'";
    
    if (mysqli_query($conn, $sql)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "Data mahasiswa berhasil diupdate!<br>";
            return true;
        } else {
            echo "Tidak ada perubahan data atau NIM tidak ditemukan.<br>";
            return false;
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        return false;
    }
}

// Proses edit data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'update') {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        
        updateMahasiswa($nim, $nama, $jurusan);
    }
}

// Ambil data untuk form edit (jika ada parameter GET)
$mahasiswa = null;
if (isset($_GET['nim'])) {
    $mahasiswa = getMahasiswaByNim($_GET['nim']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
        .success {
            color: green;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    
    <?php if ($mahasiswa): ?>
    <form method="POST" action="">
        <input type="hidden" name="action" value="update">
        
        <div class="form-group">
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" value="<?php echo htmlspecialchars($mahasiswa['nim']); ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($mahasiswa['nama']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="jurusan">Jurusan:</label>
            <input type="text" id="jurusan" name="jurusan" value="<?php echo htmlspecialchars($mahasiswa['jurusan']); ?>" required>
        </div>
        
        <button type="submit">Update Data</button>
    </form>
    <?php else: ?>
    <p class="error">Data mahasiswa tidak ditemukan. Pastikan NIM yang Anda cari sudah benar.</p>
    <p>Contoh: edit_data.php?nim=12345678</p>
    <?php endif; ?>
    
    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>
</body>
</html>