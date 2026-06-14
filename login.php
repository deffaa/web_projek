<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

header('Content-Type: application/json');

// Membaca kiriman data dari JavaScript
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $input = $_POST;
}

$user = isset($input['username']) ? trim($input['username']) : '';
$pass = isset($input['password']) ? trim($input['password']) : '';

if (empty($user) || empty($pass)) {
    echo json_encode(['success' => false, 'message' => 'Username dan Password tidak boleh kosong!']);
    exit();
}

// Mencari username admin di database
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Memverifikasi kecocokan password dengan enkripsi database
    if (password_verify($pass, $row['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['username'] = $row['username'];

        echo json_encode(['success' => true]);
        exit();
    }
}

// Respons jika gagal
echo json_encode(['success' => false, 'message' => 'Username atau Password salah!']);
exit();
?>