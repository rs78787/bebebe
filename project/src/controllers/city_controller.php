<?php
declare(strict_types=1);

class CityController
{
    private City $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new City($pdo);
    }

    public function index(): void
    {
        $cities = $this->model->getAll();
        $title = 'Города';
        include __DIR__ . '/../../views/cities/index.php';
    }

    public function show(int $id): void
    {
        $city = $this->model->getById($id);
        if (!$city) render_error('Город не найден', 404);
        $title = 'Город: ' . $city['name'];
        include __DIR__ . '/../../views/cities/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            try {
                $this->validateInput($_POST);
                $this->model->create($_POST);
                set_flash('Город успешно добавлен!');
                redirect('index.php?controller=city&action=index');
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $title = 'Новый город';
        include __DIR__ . '/../../views/cities/create.php';
    }

    public function edit(int $id): void
    {
        $city = $this->model->getById($id);
        if (!$city) render_error('Город не найден', 404);

        $errors = [];
        $old = $city;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            try {
                $this->validateInput($_POST, $id);
                $this->model->update($id, $_POST);
                set_flash('Город обновлен!');
                redirect('index.php?controller=city&action=index');
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $title = 'Редактирование города';
        include __DIR__ . '/../../views/cities/edit.php';
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            set_flash('Город удален!');
            redirect('index.php?controller=city&action=index');
        } catch (RuntimeException $e) {
            set_flash($e->getMessage(), 'error');
            redirect('index.php?controller=city&action=index');
        }
    }

    private function validateInput(array $data, ?int $exceptId = null): void
    {
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Название города обязательно.');
        }

        if (!preg_match('/^[А-Яа-яЁё\s\-]+$/u', $name)) {
            throw new InvalidArgumentException('Название города может содержать только русские буквы, пробелы и дефис.');
        }

        if (mb_strlen($name) > 255) {
            throw new InvalidArgumentException('Название города слишком длинное.');
        }

        if ($this->model->existsByName($name, $exceptId)) {
            throw new InvalidArgumentException('Город с таким названием уже существует.');
        }
    }
}