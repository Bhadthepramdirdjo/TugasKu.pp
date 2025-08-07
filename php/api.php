<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents('php://input'), true);

switch ($action) {
    case 'get_data':
        $stmt = $pdo->prepare("SELECT ID_Kategori, Nama_Kategori FROM tb_kategori WHERE ID_Pengguna = ?");
        $stmt->execute([$user_id]);
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($categories as $key => $category) {
            $stmtTasks = $pdo->prepare("SELECT ID_Tugas, Judul_Tugas, Deskripsi, Tanggal_Tenggat, Status, Prioritas 
                                        FROM tb_tugas 
                                        WHERE ID_Kategori = ?");
            $stmtTasks->execute([$category['ID_Kategori']]);
            $categories[$key]['tasks'] = $stmtTasks->fetchAll(PDO::FETCH_ASSOC);
        }

        echo json_encode($categories);
        break;

    case 'add_category':
        $name = trim($data['name'] ?? 'Kategori Baru');
        $stmt = $pdo->prepare("INSERT INTO tb_kategori (ID_Pengguna, Nama_Kategori) VALUES (?, ?)");
        if ($stmt->execute([$user_id, $name])) {
            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId(),
                'name' => $name
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambah kategori']);
        }
        break;

    case 'update_category_name':
        $id = $data['id'] ?? 0;
        $name = trim($data['name'] ?? '');
        $stmt = $pdo->prepare("UPDATE tb_kategori SET Nama_Kategori = ? WHERE ID_Kategori = ? AND ID_Pengguna = ?");
        if ($stmt->execute([$name, $id, $user_id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui nama kategori']);
        }
        break;

    case 'delete_category':
        $id = $data['id'] ?? 0;

        // Hapus semua tugas terlebih dahulu (jika tidak ada foreign key ON DELETE CASCADE)
        $pdo->prepare("DELETE FROM tb_tugas WHERE ID_Kategori = ?")->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM tb_kategori WHERE ID_Kategori = ? AND ID_Pengguna = ?");
        if ($stmt->execute([$id, $user_id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus kategori']);
        }
        break;

    case 'add_task':
        $categoryId = $data['categoryId'] ?? 0;
        $taskData = $data['taskData'] ?? [];

        $stmt = $pdo->prepare("INSERT INTO tb_tugas (ID_Kategori, Judul_Tugas, Deskripsi, Tanggal_Tenggat, Prioritas) 
                               VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([
            $categoryId,
            $taskData['name'],
            $taskData['description'],
            $taskData['due_date'],
            $taskData['priority']
        ])) {
            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambah tugas']);
        }
        break;

    case 'update_task':
        $taskData = $data['taskData'] ?? [];

        $stmt = $pdo->prepare("UPDATE tb_tugas 
                               SET Judul_Tugas = ?, Deskripsi = ?, Tanggal_Tenggat = ?, Prioritas = ? 
                               WHERE ID_Tugas = ?");
        if ($stmt->execute([
            $taskData['name'],
            $taskData['description'],
            $taskData['due_date'],
            $taskData['priority'],
            $taskData['id']
        ])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui tugas']);
        }
        break;

    case 'update_task_status':
        $id = $data['id'] ?? 0;
        $completed = $data['completed'] ?? 0;

        $stmt = $pdo->prepare("UPDATE tb_tugas SET Status = ? WHERE ID_Tugas = ?");
        if ($stmt->execute([$completed, $id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status tugas']);
        }
        break;

    case 'delete_task':
        $id = $data['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM tb_tugas WHERE ID_Tugas = ?");
        if ($stmt->execute([$id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus tugas']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal']);
        break;
}
?>
