<?php
// File: tambah_data.php
include 'koneksi.php';

// Fungsi untuk menambah data mahasiswa
function tambahMahasiswa($nim, $nama, $jurusan) {
    global $conn;
    
    $nim = mysqli_real_escape_string($conn, $nim);
    $nama = mysqli_real_escape_string($conn, $nama);
    $jurusan = mysqli_real_escape_string($conn, $jurusan);
    
    $sql = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES ('$nim', '$nama', '$jurusan')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Data mahasiswa berhasil ditambahkan!<br>";
        return true;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        return false;
    }
}

// Contoh penggunaan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    
    tambahMahasiswa($nim, $nama, $jurusan);
}
?>