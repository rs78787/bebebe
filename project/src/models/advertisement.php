<?php

declare(strict_types=1);

class Advertisement
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(array $filters = []): array
    {
        $sql = "SELECT a.id, a.title, a.description, a.price, a.photo,
                   a.client_id, a.city_id, a.type_id, a.status_id,
                   c.name  AS client_name,
                   ci.name AS city_name,
                   t.name  AS type_name,
                   s.name  AS status_name
            FROM advertisements a
            JOIN clients  c  ON a.client_id = c.id
            JOIN cities   ci ON a.city_id   = ci.id
            JOIN ad_types t  ON a.type_id   = t.id
            LEFT JOIN ad_statuses s ON a.status_id = s.id
            WHERE 1=1";

        $bindings = [];

        if (!empty($filters['search'])) {
            $sql .= " AND a.title LIKE :search";
            $bindings['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY a.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, 
                   c.name AS client_name, 
                   ci.name AS city_name, 
                   t.name AS type_name, 
                   s.name AS status_name
            FROM advertisements a
            JOIN clients c ON a.client_id = c.id
            JOIN cities ci ON a.city_id = ci.id
            JOIN ad_types t ON a.type_id = t.id
            LEFT JOIN ad_statuses s ON a.status_id = s.id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByClientId(int $clientId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, 
                   c.name AS client_name, 
                   ci.name AS city_name,
                   t.name AS type_name, 
                   s.name AS status_name
            FROM advertisements a
            JOIN clients c ON a.client_id = c.id
            JOIN cities ci ON a.city_id = ci.id
            JOIN ad_types t ON a.type_id = t.id
            LEFT JOIN ad_statuses s ON a.status_id = s.id
            WHERE a.client_id = ?
            ORDER BY a.id DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $this->validateDomainRules($data);
        $sql = "INSERT INTO advertisements
                    (title, description, price, photo, client_id, city_id, type_id, status_id)
                VALUES
                    (:title, :description, :price, :photo, :client_id, :city_id, :type_id, :status_id)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->validateDomainRules($data);
        $sql = "UPDATE advertisements
                   SET title = :title, description = :description, price = :price,
                       photo = :photo, client_id = :client_id, city_id = :city_id,
                       type_id = :type_id, status_id = :status_id 
                 WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM advertisements WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function updateStatus(int $id, int $statusId): void
    {
        $stmt = $this->pdo->prepare("UPDATE advertisements SET status_id = ? WHERE id = ?");
        $stmt->execute([$statusId, $id]);
    }

    private function validateDomainRules(array $data): void
    {
        if ((float) $data['price'] <= 0) {
            throw new InvalidArgumentException('Стоимость должна быть больше нуля.');
        }
        $checks = [
            'client_id' => 'clients',
            'city_id'   => 'cities',
            'type_id'   => 'ad_types',
        ];
        foreach ($checks as $field => $table) {
            $stmt = $this->pdo->prepare("SELECT 1 FROM {$table} WHERE id = ?");
            $stmt->execute([$data[$field]]);
            if (!$stmt->fetchColumn()) {
                throw new InvalidArgumentException("Связанная запись в таблице {$table} не найдена.");
            }
        }
    }
}
