 <?php

class Model
{
    protected PDO $pdo;
    protected string $table;
    protected array $attributes;
    protected static string $defaultTable = '';

    public function __construct(
        PDO $pdo,
        array $attributes = [],
        string $table = ''
    ) {
        $this->pdo = $pdo;
        $this->attributes = $attributes;
        $this->table = $table ?: static::$defaultTable;
    }

    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    public static function all(PDO $pdo, string $table = ''): array
    {
        $table = $table ?: static::$defaultTable;

        $stmt = $pdo->query("SELECT * FROM `$table`");

        $result = [];

        foreach ($stmt->fetchAll() as $row) {
            $result[] = new static($pdo, $row, $table);
        }

        return $result;
    }

    public static function find(
        PDO $pdo,
        int $id,
        string $table = ''
    ): ?static {
        $table = $table ?: static::$defaultTable;

        $stmt = $pdo->prepare(
            "SELECT * FROM `$table` WHERE id = ?"
        );

        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? new static($pdo, $row, $table) : null;
    }

    public static function create(
        PDO $pdo,
        array $data,
        string $table = ''
    ): static {
        $model = new static($pdo, $data, $table);
        $model->save();

        return $model;
    }

    public function update(array $data): bool
    {
        unset($data['id']);

        foreach ($data as $key => $value) {
            $this->attributes[$key] = $value;
        }

        return $this->save();
    }

    public function save(): bool
    {
        $data = $this->attributes;
        unset($data['id']);

        if (empty($data)) {
            return false;
        }

        $columns = array_keys($data);

        if (isset($this->attributes['id'])) {
            $fields = [];

            foreach ($columns as $column) {
                $fields[] = "`$column` = ?";
            }

            $sql = "UPDATE `{$this->table}` SET "
                . implode(', ', $fields)
                . " WHERE id = ?";

            $values = array_values($data);
            $values[] = $this->attributes['id'];

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute($values);
        }

        $fields = '`' . implode('`, `', $columns) . '`';

        $placeholders = implode(
            ', ',
            array_fill(0, count($columns), '?')
        );

        $sql = "INSERT INTO `{$this->table}` ($fields)
                VALUES ($placeholders)";

        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute(array_values($data));

        if ($result) {
            $this->attributes['id'] =
                (int) $this->pdo->lastInsertId();
        }

        return $result;
    }

    public function delete(): bool
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "DELETE FROM `{$this->table}` WHERE id = ?"
        );

        return $stmt->execute([$this->attributes['id']]);
    }

 protected function hasMany(
        string $related,
        string $foreignKey
    ): array {
        if ($this->id === null) {
            return [];
        }

        $table = $related::$defaultTable;

        $stmt = $this->pdo->prepare(
            "SELECT * FROM `$table` WHERE `$foreignKey` = ?"
        );

        $stmt->execute([$this->id]);

        $result = [];

        foreach ($stmt->fetchAll() as $row) {
            $result[] = new $related($this->pdo, $row);
        }

        return $result;
    }

    protected function belongsTo(
        string $related,
        string $foreignKey
    ): ?Model {
        $id = $this->attributes[$foreignKey] ?? null;

        if ($id === null) {
            return null;
        }

        return $related::find($this->pdo, (int) $id);
    }
}