<?php
declare(strict_types=1);

class AdStatusController
{
    private AdStatus $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new AdStatus($pdo);
    }

    public function index(): void
    {
        $statuses = $this->model->getAll();
        $title = 'Статусы объявлений';
        include __DIR__ . '/../../views/ad_statuses/index.php';
    }

    public function show(int $id): void
    {
        $status = $this->model->getById($id);
        if (!$status) {
            render_error('Статус не найден', 404);
            return;
        }
        $title = 'Статус: ' . $status['name'];
        include __DIR__ . '/../../views/ad_statuses/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            try {
                $data = $this->validateInput($_POST);
                $this->model->create($data);
                set_flash('Статус успешно создан!');
                redirect('index.php?controller=ad_status&action=index');
                return;
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $title = 'Новый статус';
        include __DIR__ . '/../../views/ad_statuses/create.php';
    }

    public function edit(int $id): void
    {
        $status = $this->model->getById($id);
        if (!$status) {
            render_error('Статус не найден', 404);
            return;
        }
        $errors = [];
        $old = $status;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            try {
                $data = $this->validateInput($_POST, $id);
                $this->model->update($id, $data);
                set_flash('Статус успешно изменен!');
                redirect('index.php?controller=ad_status&action=index');
                return;
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $title = 'Редактирование статуса';
        include __DIR__ . '/../../views/ad_statuses/edit.php';
    }

    private function validateInput(array $data, ?int $exceptId = null): array
    {
        $rawName = $data['name'] ?? '';
        if (!is_scalar($rawName)) {
            throw new InvalidArgumentException('Некорректное значение поля «Название».');
        }
        $name = trim((string)$rawName);

        if ($name === '') {
            throw new InvalidArgumentException('Название статуса обязательно.');
        }
        if (!preg_match('/^[а-яА-ЯёЁa-zA-Z \-]+$/u', $name)) {
            throw new InvalidArgumentException('Название статуса может содержать только буквы, пробелы и дефис.');
        }
        if (mb_strlen($name) > 50) {
            throw new InvalidArgumentException('Название статуса не должно превышать 50 символов.');
        }
        if ($this->model->existsByName($name, $exceptId)) {
            throw new InvalidArgumentException('Статус с таким названием уже существует.');
        }

        return ['name' => $name];
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            set_flash('Статус успешно удален!');
            redirect('index.php?controller=ad_status&action=index');
        } catch (RuntimeException $e) {
            render_error($e->getMessage(), 409);
        }
    }
}