<?php

class Author extends Model
{
    protected static string $defaultTable = 'authors';

    public function books(): array
    {
        return $this->hasMany(Book::class, 'author_id');
    }
}