<?php
class Autenticacion
{
    public static function log_in(string $usuario, string $password): ?string
    {
        $datosUsuario = Usuario::buscarPorUsername($usuario);

        if ($datosUsuario == null) {
            $datosUsuario = Usuario::buscarPorEmail($usuario);
        }

        // mensaje para usuario inexistente y contraseña incorrecta
        if ($datosUsuario && password_verify($password, $datosUsuario->getPassword())) {
            session_regenerate_id(true);

            $datosLogin = [];
            $datosLogin['id'] = (int) $datosUsuario->getId();
            $datosLogin['username'] = $datosUsuario->getNombreUsuario();
            $datosLogin['nombre_completo'] = $datosUsuario->getNombreCompleto();
            if ($datosLogin['nombre_completo'] == '') {
                $datosLogin['nombre_completo'] = $datosUsuario->getNombreUsuario();
            }
            $datosLogin['rol'] = $datosUsuario->getRol();

            $_SESSION['loggedIn'] = $datosLogin;

            return $datosLogin['rol'];
        }

        Alerta::add_alerta('danger', 'El usuario o la contraseña no son correctos.');
        return null;
    }

    public static function log_out(): void
    {
        if (isset($_SESSION['loggedIn'])) {
            unset($_SESSION['loggedIn']);
        }
    }

    public static function estaLogueado(): bool
    {
        return isset($_SESSION['loggedIn']);
    }

    public static function getUsuario(): ?array
    {
        if (self::estaLogueado()) {
            return $_SESSION['loggedIn'];
        }
        return null;
    }

    public static function getId(): ?int
    {
        if (self::estaLogueado()) {
            return (int) $_SESSION['loggedIn']['id'];
        }
        return null;
    }

    public static function esAdmin(): bool
    {
        return self::estaLogueado() && in_array($_SESSION['loggedIn']['rol'], ['admin', 'superadmin'], true);
    }

    public static function esSuperadmin(): bool
    {
        return self::estaLogueado() && $_SESSION['loggedIn']['rol'] === 'superadmin';
    }

    public static function rolesAsignables(): array
    {
        if (self::esSuperadmin()) {
            return ['usuario', 'admin', 'superadmin'];
        }
        return ['usuario', 'admin'];
    }

    // admin no puede tocar a un superadmin
    public static function puedeGestionar(Usuario $usuario): bool
    {
        return self::esSuperadmin() || $usuario->getRol() !== 'superadmin';
    }

    public static function verify(bool $admin = true, string $base = ''): bool
    {
        if (!self::estaLogueado()) {
            Alerta::add_alerta('warning', 'Tenés que iniciar sesión para acceder a esta sección.');
            header('Location: ' . $base . 'index.php?seccion=login');
            exit;
        }

        if ($admin && !self::esAdmin()) {
            Alerta::add_alerta('danger', 'No tenés permisos para acceder al panel de administración.');
            header('Location: ' . $base . 'index.php');
            exit;
        }

        return true;
    }
}
