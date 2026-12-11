<?php
declare(strict_types=1);

class Client
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT * FROM clients ORDER BY name")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO clients (name, email, phone) VALUES (:name, :email, :phone)");
        $stmt->execute([
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare("UPDATE clients SET name = :name, email = :email, phone = :phone WHERE id = :id");
        $stmt->execute([
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'id'    => $id,
        ]);
    }

    public function delete(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM clients WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Невозможно удалить клиента: на него ссылаются объявления.');
            }
            throw $e;
        }
    }

    public function existsByName(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM clients WHERE name = :name';
        $params = [':name' => $name];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $exceptId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsByEmail(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM clients WHERE email = :email';
        $params = [':email' => $email];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $exceptId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsByPhone(string $phone, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM clients WHERE phone = :phone';
        $params = [':phone' => $phone];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $exceptId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }
}