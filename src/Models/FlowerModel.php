<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class FlowerModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM flowers ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById(int $id): ?object {
        $stmt = $this->pdo->prepare("SELECT * FROM flowers WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $flower = $stmt->fetch(PDO::FETCH_OBJ);
        return $flower ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO flowers 
            (name, scientific, image, alt, type, description, origin, climate, color, fact)
            VALUES 
            (:name, :scientific, :image, :alt, :type, :description, :origin, :climate, :color, :fact)
        ");
        return $stmt->execute($data);
    }

    public function update(array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE flowers SET
                name = :name,
                scientific = :scientific,
                image = :image,
                alt = :alt,
                type = :type,
                description = :description,
                origin = :origin,
                climate = :climate,
                color = :color,
                fact = :fact,
                updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute($data);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM flowers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function count(): int {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM flowers")->fetchColumn();
    }
}
?>
