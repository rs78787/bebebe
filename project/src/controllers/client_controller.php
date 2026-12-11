<?php
declare(strict_types=1);

class ClientController
{
    private Client $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Client($pdo);
    }

    public function index(): void
    {
        $clients = $this->model->getAll();
        $title = 'Клиенты';
        include __DIR__ . '/../../views/clients/index.php';
    }

    public function show(int $id): void
    {
        $client = $this->model->getById($id);
        if (!$client) {
            render_error('Клиент не найден', 404);
            return;
        }
        $title = 'Клиент: ' . $client['name'];
        include __DIR__ . '/../../views/clients/show.php';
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
                set_flash('Клиент успешно добавлен!');
                redirect('index.php?controller=client&action=index');
                return;
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }

        $title = 'Новый клиент';
        include __DIR__ . '/../../views/clients/create.php';
    }

    public function edit(int $id): void
    {
        $client = $this->model->getById($id);
        if (!$client) {
            render_error('Клиент не найден', 404);
            return;
        }

        $errors = [];
        $old = $client;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            try {
                $data = $this->validateInput($_POST, $id);
                $this->model->update($id, $data);
                set_flash('Данные клиента обновлены!');
                redirect('index.php?controller=client&action=index');
                return;
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            }
        }

        $title = 'Редактирование клиента';
        include __DIR__ . '/../../views/clients/edit.php';
    }

    private function validateInput(array $data, ?int $exceptId = null): array
    {
        $rawName = $data['name'] ?? '';
        if (!is_scalar($rawName)) {
            throw new InvalidArgumentException('Некорректное значение поля «Имя».');
        }
        $name = trim((string)$rawName);
        if ($name === '') {
            throw new InvalidArgumentException('Имя клиента обязательно для заполнения.');
        }
        if (mb_strlen($name) > 255) {
            throw new InvalidArgumentException('Имя не должно превышать 255 символов.');
        }
        if ($this->model->existsByName($name, $exceptId)) {
            throw new InvalidArgumentException('Клиент с таким именем уже существует.');
        }

        $rawEmail = $data['email'] ?? '';
        if (!is_scalar($rawEmail)) {
            throw new InvalidArgumentException('Некорректное значение поля «Email».');
        }
        $email = trim((string)$rawEmail);
        if ($email !== '') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Некорректный формат Email.');
            }
            if ($this->model->existsByEmail($email, $exceptId)) {
                throw new InvalidArgumentException('Клиент с таким Email уже существует.');
            }
        }

        $rawPhone = $data['phone'] ?? '';
        if (!is_scalar($rawPhone)) {
            throw new InvalidArgumentException('Некорректное значение поля «Телефон».');
        }
        $phone = trim((string)$rawPhone);
        if ($phone !== '') {
            if (!preg_match('/^\+?[0-9 ()\-]+$/', $phone) || !preg_match('/\d/', $phone)) {
                throw new InvalidArgumentException(
                    'Некорректный формат телефона. Разрешены цифры, пробелы, скобки, дефис; «+» — только в начале.'
                );
            }
            if ($this->model->existsByPhone($phone, $exceptId)) {
                throw new InvalidArgumentException('Клиент с таким телефоном уже существует.');
            }
        }

        return ['name' => $name, 'email' => $email, 'phone' => $phone];
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            set_flash('Клиент успешно удален!');
            redirect('index.php?controller=client&action=index');
        } catch (RuntimeException $e) {
            render_error($e->getMessage(), 409);
        }
    }
}