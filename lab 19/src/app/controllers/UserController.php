<?php

class UserController extends Controller
{
    public function index(): void
    {
        $this->render('users/v_index', [
            'title' => 'Список користувачів',
            'items' => User::all($this->pdo)
        ]);
    }

    public function show(int $id): void
    {
        $item = User::find($this->pdo, $id);

        if ($item === null) {
            $this->error(404, 'Користувача не знайдено.');
            return;
        }

        $this->render('users/v_show', [
            'title' => $item->username,
            'item' => $item
        ]);
    }
}