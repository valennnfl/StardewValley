<?php
class Producto
{
    private $id;
    private $nombre;
    private $precio;
    private $img;
    private $fecha_ingreso;
    private $descripcion;
    private $id_categoria;
    private $categoria;

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getPrecio() { return $this->precio; }
    public function getImg() { return $this->img; }
    public function getFechaIngreso() { return $this->fecha_ingreso; }
    public function getDescripcion() { return $this->descripcion; }
    public function getIdCategoria() { return $this->id_categoria; }
    public function getCategoria() { return $this->categoria; }

    public static function listar(): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT p.*, c.nombre AS categoria
                  FROM productos p
                  JOIN categorias c ON c.id = p.id_categoria
                  ORDER BY p.id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        return $PDOStatement->fetchAll();
    }

    public static function listarPorCategoria(string $categoria): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT p.*, c.nombre AS categoria
                  FROM productos p
                  JOIN categorias c ON c.id = p.id_categoria
                  WHERE c.nombre = :categoria
                  ORDER BY p.id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':categoria' => $categoria]);

        return $PDOStatement->fetchAll();
    }

    public static function listarPorEtiqueta(int $idEtiqueta): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT p.*, c.nombre AS categoria
                  FROM productos p
                  JOIN categorias c ON c.id = p.id_categoria
                  JOIN producto_etiqueta pe ON pe.id_producto = p.id
                  WHERE pe.id_etiqueta = :id_etiqueta
                  ORDER BY p.id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id_etiqueta' => $idEtiqueta]);

        return $PDOStatement->fetchAll();
    }

    public static function buscarPorId(int $id): ?Producto
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT p.*, c.nombre AS categoria
                  FROM productos p
                  JOIN categorias c ON c.id = p.id_categoria
                  WHERE p.id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id' => $id]);

        $producto = $PDOStatement->fetch();
        if ($producto) {
            return $producto;
        }
        return null;
    }

    public static function insert(string $nombre, int $precio, string $img, string $fecha_ingreso, string $descripcion, int $id_categoria): int
    {
        $conexion = (new Conexion())->getConexion();
        $query = "INSERT INTO productos (nombre, precio, img, fecha_ingreso, descripcion, id_categoria)
                  VALUES (:nombre, :precio, :img, :fecha_ingreso, :descripcion, :id_categoria)";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':nombre' => $nombre,
            ':precio' => $precio,
            ':img' => $img,
            ':fecha_ingreso' => $fecha_ingreso,
            ':descripcion' => $descripcion,
            ':id_categoria' => $id_categoria
        ]);

        return (int) $conexion->lastInsertId();
    }

    public function edit(string $nombre, int $precio, string $img, string $fecha_ingreso, string $descripcion, int $id_categoria): void
    {
        $conexion = (new Conexion())->getConexion();
        $query = "UPDATE productos
                  SET nombre = :nombre, precio = :precio, img = :img,
                      fecha_ingreso = :fecha_ingreso, descripcion = :descripcion,
                      id_categoria = :id_categoria
                  WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':nombre' => $nombre,
            ':precio' => $precio,
            ':img' => $img,
            ':fecha_ingreso' => $fecha_ingreso,
            ':descripcion' => $descripcion,
            ':id_categoria' => $id_categoria,
            ':id' => $this->id
        ]);
    }

    public function delete(): void
    {
        $conexion = (new Conexion())->getConexion();
        $query = "DELETE FROM productos WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([':id' => $this->id]);
    }
}