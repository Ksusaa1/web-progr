<?php

class Book extends Model
{
    protected static string $defaultTable = 'books';

    public function author(): ?Author
    {
        return $this->belongsTo(Author::class, 'author_id');
    }
}