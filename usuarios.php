<?php
require_once 'config/conexion.php';

class Usuario
{
    private $id;
    private $username;
    private $pass;
    private $rol;
    private $email;
    private $direccion;
    private $telefono;
    private $fecha_nacimiento;
    private $foto;
    private $created_at;
    private $update_at;

    const TABLA = 'usuarios';

    // ----- Getters -----
    public function getId()
    {
        return $this->id;
    }
    public function getUsername()
    {
        return $this->username;
    }
    public function getPass()
    {
        return $this->pass;
    }
    public function getRol()
    {
        return $this->rol;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getDireccion()
    {
        return $this->direccion;
    }
    public function getTelefono()
    {
        return $this->telefono;
    }
    public function getFechaNacimiento()
    {
        return $this->fecha_nacimiento;
    }
    public function getFoto()
    {
        return $this->foto;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }
    public function getUpdateAt()
    {
        return $this->update_at;
    }

    // ----- Setters -----
    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setPass($pass)
    {
        if ($pass !== null && !password_get_info($pass)['algo']) {
            $this->pass = password_hash($pass, PASSWORD_DEFAULT);
        } else {
            $this->pass = $pass;
        }
    }

    public function setRol($rol)
    {
        $this->rol = $rol;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function setFechaNacimiento($fecha)
    {
        $this->fecha_nacimiento = $fecha;
    }

    public function setFoto($foto)
    {
        $this->foto = $foto;
    }

    // ----- Constructor -----
    public function __construct($username, $pass = null, $rol = 1, $id = null, $direccion, $telefono, $fecha_nacimiento)
    {
        $this->username = $username;
        $this->setPass($pass);
        $this->rol = $rol;
        $this->id = $id;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
        $this->fecha_nacimiento = $fecha_nacimiento;
    }

    // ----- Guardar (insertar o actualizar) -----
    public function guardar()
    {
        $Conexion = new Conexion();

        if ($this->id) {
            $sql = 'UPDATE ' . self::TABLA . ' SET 
                username = :username,
                pass = :pass,
                rol = :rol,
                email = :email,
                direccion = :direccion,
                telefono = :telefono,
                fecha_nacimiento = :fecha_nacimiento,
                foto = :foto,
                update_at = CURRENT_TIMESTAMP
                WHERE id = :id';

            $consulta = $Conexion->prepare($sql);
            $consulta->bindParam(':id', $this->id);
        } else {
            $sql = 'INSERT INTO ' . self::TABLA . '
                (username, pass, rol, email, direccion, telefono, fecha_nacimiento, foto)
                VALUES
                (:username, :pass, :rol, :email, :direccion, :telefono, :fecha_nacimiento, :foto)';

            $consulta = $Conexion->prepare($sql);
        }

        $consulta->bindParam(':username', $this->username);
        $consulta->bindParam(':pass', $this->pass);
        $consulta->bindParam(':rol', $this->rol);
        $consulta->bindParam(':email', $this->email);
        $consulta->bindParam(':direccion', $this->direccion);
        $consulta->bindParam(':telefono', $this->telefono);
        $consulta->bindParam(':fecha_nacimiento', $this->fecha_nacimiento);
        $consulta->bindParam(':foto', $this->foto, PDO::PARAM_LOB);

        $consulta->execute();

        if (!$this->id) {
            $this->id = $Conexion->lastInsertId();
        }

        $Conexion = null;
    }

    // ----- Buscar por ID -----
    public static function buscarPorId($id)
    {
        $Conexion = new Conexion();
        $consulta = $Conexion->prepare('SELECT * FROM ' . self::TABLA . ' WHERE id = :id');
        $consulta->bindParam(':id', $id);
        $consulta->execute();

        $registro = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($registro) {
            $usuario = new self(
                $registro['username'],
                $registro['pass'],
                $registro['rol'],
                $registro['id'],
                $registro['direccion'],
                $registro['telefono'],
                $registro['fecha_nacimiento']
            );

            $usuario->email            = $registro['email'];
            $usuario->direccion        = $registro['direccion'];
            $usuario->telefono         = $registro['telefono'];
            $usuario->fecha_nacimiento = $registro['fecha_nacimiento'];
            $usuario->foto             = $registro['foto'];
            $usuario->created_at       = $registro['created_at'];
            $usuario->update_at        = $registro['update_at'];

            return $usuario;
        }

        return false;
    }

    // ----- Buscar por username -----
    public static function buscarPorUsername($username)
    {
        $Conexion = new Conexion();
        $consulta = $Conexion->prepare('SELECT * FROM ' . self::TABLA . ' WHERE username = :username');
        $consulta->bindParam(':username', $username);
        $consulta->execute();

        $registro = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($registro) {
            $usuario = new self(
                $registro['username'],
                $registro['pass'],
                $registro['rol'],
                $registro['id'],
                $registro['direccion'],
                $registro['telefono'],
                $registro['fecha_nacimiento']
            );

            $usuario->email = $registro['email'];
            $usuario->foto  = $registro['foto'];

            return $usuario;
        }

        return false;
    }

    // ----- Recuperar todos -----
    public static function recuperarTodos()
    {
        $Conexion = new Conexion();
        $sql = 'SELECT * FROM ' . self::TABLA . ' ORDER BY username';
        $consulta = $Conexion->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // ----- Borrar -----
    public static function borrar($id)
    {
        $Conexion = new Conexion();
        $sql = 'DELETE FROM ' . self::TABLA . ' WHERE id = ?';
        $consulta = $Conexion->prepare($sql);
        $consulta->bindParam(1, $id);
        $consulta->execute();
    }
}
