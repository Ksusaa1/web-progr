<?php

class AuthorController extends Controller
{
    public function index(): void
    {
        $this->render('authors/v_index', [
            'title' => 'Список авторів',
            'items' => Author::all($this->pdo)
        ]);
    }

    public function show(int $id): void
    {
        $item = Author::find($this->pdo, $id);

        if ($item === null) {
            $this->error(404, 'Автора не знайдено.');
            return;
        }

        $this->render('authors/v_show', [
            'title' => $item->name,
            'item' => $item,
            'books' => $item->books()
        ]);
    }

    public function create(): void
    {
        $this->render('authors/v_create', [
            'title' => 'Додавання автора',
            'name' => '',
            'error' => ''
        ]);
    }

    public function store(): void
    {
        if (!$this->checkCsrf()) {
            return;
        }

        $name = $_POST['name'] ?? '';
        $name = is_string($name) ? trim($name) : '';

        if ($name === '' || mb_strlen($name) > 80) {
            http_response_code(422);

            $this->render('authors/v_create', [
                'title' => 'Додавання автора',
                'name' => $name,
                'error' => 'Введіть назву від 1 до 80 символів.'
            ]);
            return;
        }

        $item = Author::create($this->pdo, [
            'name' => $name
        ]);

        $this->redirect(url('authors', 'show', $item->id));
    }

    public function edit(int $id): void
    {
        $item = Author::find($this->pdo, $id);

        if ($item === null) {
            $this->error(404, 'Автора не знайдено.');
            return;
        }

        $this->render('authors/v_edit', [
            'title' => 'Редагування автора',
            'item' => $item,
            'name' => $item->name,
            'error' => ''
        ]);
    }

    public function update(int $id): void
    {
        if (!$this->checkCsrf()) {
            return;
        }

        $item = Author::find($this->pdo, $id);

        if ($item === null) {
            $this->error(404, 'Автора не знайдено.');
            return;
        }

        $name = $_POST['name'] ?? '';
        $name = is_string($name) ? trim($name) : '';

        if ($name === '' || mb_strlen($name) > 80) {
            http_response_code(422);

            $this->render('authors/v_edit', [
                'title' => 'Редагування автора',
                'item' => $item,
                'name' => $name,
                'error' => 'Введіть назву від 1 до 80 символів.'
            ]);
            return;
        }

        $item->name = $name;
        $item->save();

        $this->redirect(url('authors', 'show', $item->id));
    }

    public function delete(int $id): void
    {
        if (!$this->checkCsrf()) {
            return;
        }

        $item = Author::find($this->pdo, $id);

        if ($item === null) {
            $this->error(404, 'Автора не знайдено.');
            return;
        }

        $item->delete();

        $this->redirect(url('authors', 'index'));
    }
}