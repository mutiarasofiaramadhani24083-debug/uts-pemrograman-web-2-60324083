<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    $_SESSION['error'] = "Akses ditolak. ID Kategori tidak valid.";
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$stmt_check = $conn->prepare("SELECT id_kategori FROM kategori WHERE id_kategori = ?");
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Data tidak ditemukan atau sudah dihapus.";
    $stmt_check->close();
    header("Location: index.php");
    exit();
}
$stmt_check->close();

$stmt_delete = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt_delete->bind_param("i", $id);

if ($stmt_delete->execute() && $stmt_delete->affected_rows > 0) {
    $_SESSION['success'] = "Kategori berhasil dihapus.";
} else {
    $_SESSION['error'] = "Gagal menghapus kategori: " . $conn->error;
}

$stmt_delete->close();
$conn->close();

header("Location: index.php");
exit();
?>