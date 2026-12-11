<?php
declare(strict_types=1);

class AdType
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT id, name FROM ad_types ORDER BY name")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, name FROM ad_types WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        if (trim((string)($data['name'] ?? '')) === '') {
            throw new InvalidArgumentException('Название вида не может быть пустым.');
        }
        $stmt = $this->pdo->prepare("INSERT INTO ad_types (name) VALUES (?)");
        $stmt->execute([$data['name']]);
    }

    public function update(int $id, array $data): void
    {
        if (trim((string)($data['name'] ?? '')) === '') {
            throw new InvalidArgumentException('Название вида не может быть пустым.');
        }
        $stmt = $this->pdo->prepare("UPDATE ad_types SET name = ? WHERE id = ?");
        $stmt->execute([$data['name'], $id]);
    }

    public function delete(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM ad_types WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Невозможно удалить вид: на него ссылаются объявления.');
            }
            throw $e;
        }
    }

    public function existsByName(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM ad_types WHERE name = :name';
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