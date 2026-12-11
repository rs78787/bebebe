<?php
declare(strict_types=1);

class AdStatus
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT id, name FROM ad_statuses ORDER BY id")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, name FROM ad_statuses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        if (trim((string)($data['name'] ?? '')) === '') {
            throw new InvalidArgumentException('Название статуса не может быть пустым.');
        }
        $stmt = $this->pdo->prepare("INSERT INTO ad_statuses (name) VALUES (?)");
        $stmt->execute([$data['name']]);
    }

    public function update(int $id, array $data): void
    {
        if (trim((string)($data['name'] ?? '')) === '') {
            throw new InvalidArgumentException('Название статуса не может быть пустым.');
        }
        $stmt = $this->pdo->prepare("UPDATE ad_statuses SET name = ? WHERE id = ?");
        $stmt->execute([$data['name'], $id]);
    }

    public function delete(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM ad_statuses WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Невозможно удалить статус: на него ссылаются объявления.');
            }
            throw $e;
        }
    }

    public function existsByName(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM ad_statuses WHERE name = :name';
        $params = [':name' => $name];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $exceptId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }
}