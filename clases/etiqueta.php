<?php
class Etiqueta
{
    private $id;
    private $nombre;

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }

    public static function listar(): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT id, nombre FROM etiquetas ORDER BY nombre";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        return $PDOStatement->fetchAll();
    }

    public static function listarPorProducto(int $idProducto): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT e.id, e.nombre
                  FROM etiquetas e
                  JOIN producto_etiqueta pe ON pe.id_etiqueta = e.id
                  WHERE pe.id_producto = :id
                  ORDER BY e.nombre";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id' => $idProducto]);

        return $PDOStatement->fetchAll();
    }



    public static function guardarEnProducto(int $idProducto, array $idsEtiquetas): void
    {
        $conexion = (new Conexion())->getConexion();

        $PDOStatement = $conexion->prepare("DELETE FROM producto_etiqueta WHERE id_producto = :id");
        $PDOStatement->execute([':id' => $idProducto]);

        $PDOStatement = $conexion->prepare("INSERT INTO producto_etiqueta (id_producto, id_etiqueta)
                                            VALUES (:id_producto, :id_etiqueta)");
        foreach ($idsEtiquetas as $idEtiqueta) {
            $PDOStatement->execute([
                ':id_producto' => $idProducto,
                ':id_etiqueta' => $idEtiqueta
            ]);
        }
    }



    // select de una etiqueta por id
    public static function buscarPorId(int $id): ?Etiqueta
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT id, nombre FROM etiquetas WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id' => $id]);

        $etiqueta = $PDOStatement->fetch();
        if ($etiqueta) {
            return $etiqueta;
        }
        return null;
    }

    // insert de una etiqueta
    public static function insert(string $nombre): int
    {
        $conexion = (new Conexion())->getConexion();
        $PDOStatement = $conexion->prepare("INSERT INTO etiquetas (nombre) VALUES (:nombre)");
        $PDOStatement->execute([':nombre' => $nombre]);
        return (int) $conexion->lastInsertId();
    }

    // update de la etiqueta que llama al metodo
    public function edit(string $nombre): void
    {
        $conexion = (new Conexion())->getConexion();
        $PDOStatement = $conexion->prepare("UPDATE etiquetas SET nombre = :nombre WHERE id = :id");
        $PDOStatement->execute([':nombre' => $nombre, ':id' => $this->id]);
    }

    // delete de la etiqueta
    public function delete(): void
    {
        $conexion = (new Conexion())->getConexion();
        $PDOStatement = $conexion->prepare("DELETE FROM etiquetas WHERE id = :id");
        $PDOStatement->execute([':id' => $this->id]);
    }
}