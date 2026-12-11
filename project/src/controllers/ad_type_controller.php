<?php
declare(strict_types=1);

class AdTypeController
{
    private AdType $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new AdType($pdo);
    }

    public function index(): void
    {
        $types = $this->model->getAll();
        $title = 'Виды объявлений';
        include __DIR__ . '/../../views/ad_types/index.php';
    }

    public function show(int $id): void
    {
        $type = $this->model->getById($id);
        if (!$type) {
            render_error('Вид не найден', 404);
            return;
        }
        $title = 'Вид: ' . $type['name'];
        include __DIR__ . '/../../views/ad_types/show.php';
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
                set_flash('Вид успешно создан!');
                redirect('index.php?controller=ad_type&action=index');
                return;
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $title = 'Новый вид';
        include __DIR__ . '/../../views/ad_types/create.php';
    }

    public function edit(int $id): void
    {
        $type = $this->model->getById($id);
        if (!$type) {
            render_error('Вид не найден', 404);
            return;
        }
        $errors = [];
        $old = $type;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            try {
                $data = $this->validateInput($_POST, $id);
                $this->model->update($id, $data);
                set_flash('Вид успешно изменен!');
                redirect('index.php?controller=ad_type&action=index');
                return;
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $title = 'Редактирование вида';
        include __DIR__ . '/../../views/ad_types/edit.php';
    }

    private function validateInput(array $data, ?int $exceptId = null): array
    {
        $rawName = $data['name'] ?? '';
        if (!is_scalar($rawName)) {
            throw new InvalidArgumentException('Некорректное значение поля «Название».');
        }
        $name = trim((string)$rawName);

        if ($name === '') {
            throw new InvalidArgumentException('Название вида обязательно.');
        }
        if (!preg_match('/^[а-яА-ЯёЁa-zA-Z \-]+$/u', $name)) {
            throw new InvalidArgumentException('Название может содержать только буквы, пробелы и дефис.');
        }
        if (mb_strlen($name) > 255) {
            throw new InvalidArgumentException('Название слишком длинное (макс. 255 символов).');
        }
        if ($this->model->existsByName($name, $exceptId)) {
            throw new InvalidArgumentException('Вид с таким названием уже существует.');
        }

        return ['name' => $name];
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            set_flash('Вид успешно удален!');
            redirect('index.php?controller=ad_type&action=index');
        } catch (RuntimeException $e) {
            render_error($e->getMessage(), 409);
        }
    }
}