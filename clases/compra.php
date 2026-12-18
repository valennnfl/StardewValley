<?php
class Compra
{
    private $id;
    private $id_usuario;
    private $fecha;
    private $importe;
    private $nombre_usuario;
    private $detalle;

    public function getId() { return $this->id; }
    public function getIdUsuario() { return $this->id_usuario; }
    public function getFecha() { return $this->fecha; }
    public function getImporte() { return $this->importe; }
    public function getNombreUsuario() { return $this->nombre_usuario; }
    public function getDetalle() { return $this->detalle; }

    // select de todas las compras de un usuario
    public static function listarPorUsuario(int $idUsuario): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT c.id, c.id_usuario, c.fecha, c.importe, u.nombre_usuario,
                         GROUP_CONCAT(CONCAT(ic.cantidad, 'x ', p.nombre) ORDER BY p.nombre SEPARATOR ', ') AS detalle
                  FROM compras c
                  JOIN usuarios u ON u.id = c.id_usuario
                  JOIN producto_compra ic ON ic.id_compra = c.id
                  JOIN productos p ON p.id = ic.id_producto
                  WHERE c.id_usuario = :id_usuario
                  GROUP BY c.id, c.id_usuario, c.fecha, c.importe, u.nombre_usuario
                  ORDER BY c.fecha DESC, c.id DESC";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id_usuario' => $idUsuario]);

        return $PDOStatement->fetchAll();
    }

    // select de todas las compras de todos los usuarios para el admin
    public static function listar(): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT c.id, c.id_usuario, c.fecha, c.importe, u.nombre_usuario,
                         GROUP_CONCAT(CONCAT(ic.cantidad, 'x ', p.nombre) ORDER BY p.nombre SEPARATOR ', ') AS detalle
                  FROM compras c
                  JOIN usuarios u ON u.id = c.id_usuario
                  JOIN producto_compra ic ON ic.id_compra = c.id
                  JOIN productos p ON p.id = ic.id_producto
                  GROUP BY c.id, c.id_usuario, c.fecha, c.importe, u.nombre_usuario
                  ORDER BY c.fecha DESC, c.id DESC";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        return $PDOStatement->fetchAll();
    }
}
