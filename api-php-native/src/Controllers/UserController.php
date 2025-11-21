<?php
namespace Src\Controllers;

use Config\Database;
use PDO;

require_once __DIR__ . '/../../config/database.php';

class UserController
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // ✅ GET /users
    public function index()
    {
        $stmt = $this->conn->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => $users
        ]);
    }

    // ✅ GET /users/{id}
    public function show($id)
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
            return;
        }

        echo json_encode(['success' => true, 'data' => $user]);
    }

    // ✅ POST /users
    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        try {
            $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$data['name'], $data['email'], $password]);

            echo json_encode(['success' => true, 'message' => 'User berhasil dibuat']);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal membuat user: ' . $e->getMessage()]);
        }
    }

    // ✅ PUT /users/{id}
    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $fields = [];
        $values = [];

        if (!empty($data['name'])) {
            $fields[] = "name = ?";
            $values[] = $data['name'];
        }

        if (!empty($data['email'])) {
            $fields[] = "email = ?";
            $values[] = $data['email'];
        }

        if (!empty($data['password'])) {
            $fields[] = "password = ?";
            $values[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            echo json_encode(['success' => false, 'message' => 'Tidak ada data untuk diperbarui']);
            return;
        }

        $values[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);

        echo json_encode(['success' => true, 'message' => 'User berhasil diperbarui']);
    }

    // ✅ DELETE /users/{id}
    public function destroy($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'User berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        }
    }
}