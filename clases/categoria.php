<?php
class Categoria
{
    private $id;
    private $nombre;
    private $descripcion;

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getDescripcion() { return $this->descripcion; }

    public static function listar(): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT id, nombre, descripcion FROM categorias ORDER BY id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        return $PDOStatement->fetchAll();
    }

    public static function buscarPorId(int $id): ?Categoria
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT id, nombre, descripcion FROM categorias WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id' => $id]);

        $categoria = $PDOStatement->fetch();
        if ($categoria) {
            return $categoria;
        }
        return null;
    }

    public static function insert(string $nombre, string $descripcion): int
    {
        $conexion = (new Conexion())->getConexion();
        $query = "INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion
        ]);
        return (int) $conexion->lastInsertId();
    }

    public function edit(string $nombre, string $descripcion): void
    {
        $conexion = (new Conexion())->getConexion();
        $query = "UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':id' => $this->id
        ]);
    }

    public function delete(): void
    {
        $conexion = (new Conexion())->getConexion();
        $PDOStatement = $conexion->prepare("DELETE FROM categorias WHERE id = :id");
        $PDOStatement->execute([':id' => $this->id]);
    }
}