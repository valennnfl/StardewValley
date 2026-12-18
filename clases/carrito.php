<?php
class Carrito
{
    private const CANTIDAD_MAXIMA = 99;

    // devuelve los productos del carrito
    public static function get_carrito(): array
    {
        if (!empty($_SESSION['carrito'])) {
            return $_SESSION['carrito'];
        }
        return [];
    }

    // agregar un producto al carrito, si estaba suma la cantidad
    public static function add_item(int $idProducto, int $cantidad): bool
    {
        $producto = Producto::buscarPorId($idProducto);

        if ($producto == null) {
            return false;
        }

        if ($cantidad < 1) {
            $cantidad = 1;
        }

        if (isset($_SESSION['carrito'][$idProducto])) {
            $cantidad = $cantidad + $_SESSION['carrito'][$idProducto]['cantidad'];
        }

        if ($cantidad > self::CANTIDAD_MAXIMA) {
            $cantidad = self::CANTIDAD_MAXIMA;
        }

        $_SESSION['carrito'][$idProducto] = [
            'nombre' => $producto->getNombre(),
            'img' => $producto->getImg(),
            'precio' => $producto->getPrecio(),
            'cantidad' => $cantidad
        ];

        return true;
    }

    public static function remove_item(int $idProducto): void
    {
        if (isset($_SESSION['carrito'][$idProducto])) {
            unset($_SESSION['carrito'][$idProducto]);
        }
    }

    // vaciar carrito al terminar una compra
    public static function clear_items(): void
    {
        $_SESSION['carrito'] = [];
    }

    public static function actualizar_cantidades(array $cantidades): void
    {
        foreach ($cantidades as $key => $value) {
            if (!is_numeric($key) || !is_numeric($value)) {
                continue;
            }

            $key = (int) $key;
            $value = (int) $value;

            if (isset($_SESSION['carrito'][$key])) {
                if ($value < 1) {
                    unset($_SESSION['carrito'][$key]);
                } else {
                    if ($value > self::CANTIDAD_MAXIMA) {
                        $value = self::CANTIDAD_MAXIMA;
                    }
                    $_SESSION['carrito'][$key]['cantidad'] = $value;
                }
            }
        }
    }

    public static function precio_total(): int
    {
        $total = 0;
        foreach (self::get_carrito() as $item) {
            $total = $total + ($item['precio'] * $item['cantidad']);
        }
        return $total;
    }

    public static function cantidad_total(): int
    {
        $cantidad = 0;
        foreach (self::get_carrito() as $item) {
            $cantidad = $cantidad + $item['cantidad'];
        }
        return $cantidad;
    }
}
