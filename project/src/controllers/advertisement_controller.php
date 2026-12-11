<?php

declare(strict_types=1);

class AdvertisementController
{
    private Advertisement $model;
    private PDO $pdo;
    private string $uploadsDir;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new Advertisement($pdo);
        $this->uploadsDir = __DIR__ . '/../../uploads';
    }

    public function index(): void
    {
        $ads = $this->model->getAll($_GET);

        $cities = (new City($this->pdo))->getAll();
        $types = (new AdType($this->pdo))->getAll();
        $statuses = (new AdStatus($this->pdo))->getAll();
        $clients = (new Client($this->pdo))->getAll();

        $errors = $_SESSION['flash_errors'] ?? [];
        $old = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_errors'], $_SESSION['flash_old']);
        $title = 'Объявления';
        include __DIR__ . '/../../views/advertisements/index.php';
    }

    public function show(int $id): void
    {
        $ad = $this->model->getById($id);
        if ($ad === null) {
            render_error('Объявление не найдено', 404);
        }
        $title = 'Объявление #' . $ad['id'];
        include __DIR__ . '/../../views/advertisements/show.php';
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?controller=advertisement&action=index');
            return;
        }
        try {
            verify_csrf_token($_POST['csrf_token'] ?? null);
            $this->validateGeneralInput($_POST);
            $data = $this->prepareData($_POST);
            if (!empty($_FILES['photo']['name'])) {
                $data['photo'] = save_uploaded_photo($_FILES['photo'], $this->uploadsDir);
            }
            $this->model->create($data);

            set_flash('Объявление успешно создано!');
            redirect('index.php?controller=advertisement&action=index');
            return;
        } catch (Throwable $e) {
            $_SESSION['flash_errors'] = [$e->getMessage()];
            $_SESSION['flash_old']    = $_POST;
            redirect('index.php?controller=advertisement&action=index');
            return;
        }
    }
    
    public function edit(int $id): void
    {
        $ad = $this->model->getById($id);
        if ($ad === null) {
            render_error('Объявление не найдено', 404);
            return;
        }

        $errors = [];
        $old = $ad;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            $uploadedPhoto = null;

            try {
                verify_csrf_token($_POST['csrf_token'] ?? null);
                $this->validateGeneralInput($_POST);

                $data = $this->prepareData($_POST);
                $data['photo'] = $ad['photo'];

                if (!empty($_FILES['photo']['name'])) {
                    $uploadedPhoto = save_uploaded_photo($_FILES['photo'], $this->uploadsDir);
                    if ($uploadedPhoto === null) {
                        throw new InvalidArgumentException('Не удалось загрузить файл.');
                    }
                    $data['photo'] = $uploadedPhoto;
                }

                $this->model->update($id, $data);

                if ($uploadedPhoto !== null && !empty($ad['photo'])) {
                    $this->removePhoto($ad['photo']);
                }

                set_flash('Объявление обновлено!');
                redirect('index.php?controller=advertisement&action=show&id=' . $id);
                return;

            } catch (Throwable $e) {
                if ($uploadedPhoto !== null) {
                    $this->removePhoto($uploadedPhoto);
                }

                if ($e instanceof InvalidArgumentException) {
                    $errors[] = $e->getMessage();
                } else {
                    error_log((string) $e);
                    $errors[] = 'Не удалось сохранить объявление. Попробуйте позже.';
                }
            }
        }

        $cities = (new City($this->pdo))->getAll();
        $types = (new AdType($this->pdo))->getAll();
        $statuses = (new AdStatus($this->pdo))->getAll();
        $clients = (new Client($this->pdo))->getAll();

        $title = 'Редактирование объявления';
        include __DIR__ . '/../../views/advertisements/edit.php';
    }

    private function removePhoto(string $name): void
    {
        if ($name === '') {
            return;
        }
        $path = $this->uploadsDir . '/' . $name;
        if (is_file($path) && !unlink($path)) {
            error_log("Не удалось удалить файл: {$path}");
        }
    }

    public function delete(int $id): void
    {
        try {
            verify_csrf_token($_GET['csrf_token'] ?? null);
            $ad = $this->model->getById($id);
            if ($ad === null) {
                render_error('Объявление не найдено', 404);
                return;
            }
            if (!empty($ad['photo'])) {
                $filePath = $this->uploadsDir . '/' . $ad['photo'];
                if (file_exists($filePath) && is_file($filePath)) {
                    @unlink($filePath);
                }
            }
            $this->model->delete($id);
            set_flash('Объявление и его фотография удалены!');
            redirect('index.php?controller=advertisement&action=index');
            return;
        } catch (Throwable $e) {
            render_error($e->getMessage(), 403);
            return;
        }
    }

    public function changeStatus(int $id): void
    {
        $statusId = isset($_GET['status_id']) ? (int)$_GET['status_id'] : 1;
        $this->model->updateStatus($id, $statusId);
        set_flash('Статус объявления успешно изменен!');
        redirect('index.php?controller=advertisement&action=index');
        return;
    }

    private function validateGeneralInput(array $post): array
    {

        $required = ['title', 'city_id', 'type_id', 'client_id'];
        foreach ($required as $field) {
            $value = $post[$field] ?? null;
            if (!is_scalar($value) || trim((string)$value) === '') {
                throw new InvalidArgumentException("Поле «{$field}» обязательно для заполнения.");
            }
        }

        $title = trim((string)$post['title']);
        if (mb_strlen($title) < 2) {
            throw new InvalidArgumentException('Название должно содержать минимум 2 символа.');
        }
        if (mb_strlen($title) > 255) {
            throw new InvalidArgumentException('Название не должно превышать 255 символов.');
        }

        $ids = [];
        foreach (['city_id', 'type_id', 'client_id'] as $field) {
            $value = filter_var($post[$field], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            if ($value === false) {
                throw new InvalidArgumentException("Поле «{$field}» должно быть целым положительным числом.");
            }
            $ids[$field] = $value;
        }

        $rawPrice = $post['price'] ?? null;
        if (!is_scalar($rawPrice) || !is_numeric((string)$rawPrice)) {
            throw new InvalidArgumentException('Стоимость должна быть числом.');
        }
        $price = (float)$rawPrice;
        if ($price <= 0) {
            throw new InvalidArgumentException('Стоимость должна быть больше нуля.');
        }
        if ($price > 10000000) {
            throw new InvalidArgumentException('Стоимость слишком велика (макс. 10 000 000).');
        }
        $description = '';
        if (isset($post['description'])) {
            if (!is_scalar($post['description'])) {
                throw new InvalidArgumentException('Некорректное значение поля «Описание».');
            }
            $description = trim((string)$post['description']);
            if (mb_strlen($description) > 2000) {
                throw new InvalidArgumentException('Описание не должно превышать 2000 символов.');
            }
        }

        return [
            'title'       => $title,
            'price'       => $price,
            'description' => $description,
            'city_id'     => $ids['city_id'],
            'type_id'     => $ids['type_id'],
            'client_id'   => $ids['client_id'],
        ];
    }

    private function prepareData(array $post): array
    {
        return [
            'title'       => trim((string) $post['title']),
            'description' => trim((string) ($post['description'] ?? '')),
            'price'       => (float) $post['price'],
            'photo'       => null,
            'client_id'   => (int) $post['client_id'],
            'city_id'     => (int) $post['city_id'],
            'type_id'     => (int) $post['type_id'],
            'status_id'   => (int) ($post['status_id'] ?? 1),
        ];
    }
}
