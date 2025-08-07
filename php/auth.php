<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents('php://input'), true);

switch ($action) {
    case 'register':
        $name = $data['name'] ?? '';
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Semua kolom harus diisi.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT ID_Pengguna FROM tb_pengguna WHERE Email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar.']);
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO tb_pengguna (Nama_Pengguna, Email, Password) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $hashedPassword])) {
            echo json_encode(['success' => true, 'message' => 'Registrasi berhasil!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Registrasi gagal.']);
        }
        break;

    case 'login':
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM tb_pengguna WHERE Email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['Password'])) {
            $_SESSION['user_id'] = $user['ID_Pengguna'];
            $_SESSION['user_name'] = $user['Nama_Pengguna'];
            echo json_encode(['success' => true, 'user' => ['name' => $user['Nama_Pengguna']]]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Email atau password salah.']);
        }
        break;

    case 'logout':
        session_destroy();
        echo json_encode(['success' => true]);
        break;

    case 'check_session':
        if (isset($_SESSION['user_id'])) {
            echo json_encode(['loggedIn' => true, 'user' => ['name' => $_SESSION['user_name']]]);
        } else {
            echo json_encode(['loggedIn' => false]);
        }
        break;
}
?>