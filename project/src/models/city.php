<?php
declare(strict_types=1);

class City
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT id, name FROM cities ORDER BY name")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, name FROM cities WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $this->validateDomainRules($data);
        $stmt = $this->pdo->prepare("INSERT INTO cities (name) VALUES (:name)");
        $stmt->execute(['name' => $data['name']]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->validateDomainRules($data);
        $stmt = $this->pdo->prepare("UPDATE cities SET name = :name WHERE id = :id");
        $stmt->execute(['name' => $data['name'], 'id' => $id]);
    }

    public function delete(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM cities WHERE id = ?");
            $stmt->execute([$id]);
        }
        catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException(
                    'Невозможно удалить город: на него ссылаются объявления.'
                );
            }
            throw $e;
        }
    }

    private function validateDomainRules(array $data): void
    {
        if (trim((string) ($data['name'] ?? '')) === '') {
            throw new InvalidArgumentException('Название города не может быть пустым.');
        }
    }

        public function existsByName(string $name, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM cities WHERE name = :name";
        $params = [':name' => $name];

        if ($exceptId !== null) {
            $sql .= " AND id <> :id";
            $params[':id'] = $exceptId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }
}