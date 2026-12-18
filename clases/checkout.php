<?php
class Checkout
{
    public static function registrar_compra(int $idUsuario, array $items): int
    {
        if (empty($items)) {
            throw new Exception('Tu carrito está vacío.');
        }

        // arma las líneas con los datos actuales de cada producto
        $lineas = [];
        $total = 0;
        foreach ($items as $idProducto => $item) {
            $producto = Producto::buscarPorId((int) $idProducto);

            if ($producto == null) {
                throw new Exception('Uno de los productos de tu carrito ya no está disponible: ' . $item['nombre'] . '.');
            }

            $lineas[] = [
                'id_producto' => $producto->getId(),
                'cantidad' => (int) $item['cantidad'],
                'precio_unitario' => (int) $producto->getPrecio()
            ];
            $total = $total + ((int) $producto->getPrecio() * (int) $item['cantidad']);
        }

        // guarda la compra
        $conexion = (new Conexion())->getConexion();
        $query = "INSERT INTO compras (id_usuario, importe) VALUES (:id_usuario, :importe)";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':id_usuario' => $idUsuario,
            ':importe' => $total
        ]);

        $idCompra = (int) $conexion->lastInsertId();

        // guarda un registro en la tabla pivot por cada producto
        try {
            $query = "INSERT INTO producto_compra (id_compra, id_producto, cantidad, precio_unitario)
                      VALUES (:id_compra, :id_producto, :cantidad, :precio_unitario)";
            $PDOStatement = $conexion->prepare($query);

            foreach ($lineas as $linea) {
                $PDOStatement->execute([
                    ':id_compra' => $idCompra,
                    ':id_producto' => $linea['id_producto'],
                    ':cantidad' => $linea['cantidad'],
                    ':precio_unitario' => $linea['precio_unitario']
                ]);
            }
        } catch (Exception $e) {
            // si falla en medio, se borra la compra
            $PDOStatement = $conexion->prepare("DELETE FROM compras WHERE id = :id");
            $PDOStatement->execute([':id' => $idCompra]);
            throw $e;
        }

        return $idCompra;
    }
}
