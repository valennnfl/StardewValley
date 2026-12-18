<?php
class Alerta
{
    private const TIPOS = ['danger', 'warning', 'success', 'info'];

    public static function add_alerta(string $tipo, string $mensaje): void
    {
        if (!in_array($tipo, self::TIPOS)) {
            $tipo = 'info';
        }

        $_SESSION['alertas'][] = [
            'tipo' => $tipo,
            'mensaje' => $mensaje
        ];
    }

    // vaciar alertas
    public static function clear_alertas(): void
    {
        $_SESSION['alertas'] = [];
    }

    private static function print_alerta(array $alerta): string
    {
        $html = "<div class='alert alert-{$alerta['tipo']} alert-dismissible fade show mensaje-automatico' role='alert'>";
        $html = $html . htmlspecialchars($alerta['mensaje']);
        $html = $html . "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Cerrar'></button>";
        $html = $html . "</div>";

        return $html;
    }

    public static function get_alertas(): ?string
    {
        if (!empty($_SESSION['alertas'])) {
            $alertasActuales = "";
            foreach ($_SESSION['alertas'] as $alerta) {
                $alertasActuales = $alertasActuales . self::print_alerta($alerta);
            }
            self::clear_alertas();
            return $alertasActuales;
        }
        return null;
    }
}
