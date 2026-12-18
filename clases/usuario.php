<?php
class Usuario
{
    private $id;
    private $nombre_usuario;
    private $nombre_completo;
    private $email;
    private $password;
    private $rol;

    public function getId() { return $this->id; }
    public function getNombreUsuario() { return $this->nombre_usuario; }
    public function getNombreCompleto() { return $this->nombre_completo; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getRol() { return $this->rol; }

    // select de todos los usuarios
    public static function listar(): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT id, nombre_usuario, nombre_completo, email, rol FROM usuarios ORDER BY id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        return $PDOStatement->fetchAll();
    }

    // select de un usuario por id
    public static function buscarPorId(int $id): ?Usuario
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT * FROM usuarios WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':id' => $id]);

        $usuario = $PDOStatement->fetch();
        if ($usuario) {
            return $usuario;
        }
        return null;
    }

    // select de un usuario por nombre de usuario (lo usa el login)
    public static function buscarPorUsername(string $username): ?Usuario
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT * FROM usuarios WHERE nombre_usuario = :username";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':username' => $username]);

        $usuario = $PDOStatement->fetch();
        if ($usuario) {
            return $usuario;
        }
        return null;
    }

    // select de un usuario por email (para evitar emails repetidos)
    public static function buscarPorEmail(string $email): ?Usuario
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT * FROM usuarios WHERE email = :email";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([':email' => $email]);

        $usuario = $PDOStatement->fetch();
        if ($usuario) {
            return $usuario;
        }
        return null;
    }

    // insert de un usuario, devuelve el id nuevo. La contraseña tiene que llegar YA hasheada
    public static function insert(string $nombre_usuario, string $nombre_completo, string $email, string $passwordHash, string $rol): int
    {
        $conexion = (new Conexion())->getConexion();
        $query = "INSERT INTO usuarios (nombre_usuario, nombre_completo, email, password, rol)
                  VALUES (:nombre_usuario, :nombre_completo, :email, :password, :rol)";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':nombre_usuario' => $nombre_usuario,
            ':nombre_completo' => $nombre_completo,
            ':email' => $email,
            ':password' => $passwordHash,
            ':rol' => $rol
        ]);

        return (int) $conexion->lastInsertId();
    }

    // update del usuario que llama al metodo
    public function edit(string $nombre_completo, string $email, string $rol): void
    {
        $conexion = (new Conexion())->getConexion();
        $query = "UPDATE usuarios
                  SET nombre_completo = :nombre_completo, email = :email, rol = :rol
                  WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            ':nombre_completo' => $nombre_completo,
            ':email' => $email,
            ':rol' => $rol,
            ':id' => $this->id
        ]);
    }

    // update de la contraseña hasheada
    public function cambiarPassword(string $passwordHash): void
    {
        $conexion = (new Conexion())->getConexion();
        $PDOStatement = $conexion->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
        $PDOStatement->execute([
            ':password' => $passwordHash,
            ':id' => $this->id
        ]);
    }

    // delete del usuario que llama al metodo
    public function delete(): void
    {
        $conexion = (new Conexion())->getConexion();
        $PDOStatement = $conexion->prepare("DELETE FROM usuarios WHERE id = :id");
        $PDOStatement->execute([':id' => $this->id]);
    }
}
