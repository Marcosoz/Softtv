<?php

class Contrato
{
    private $conn;

    private $id_ab_ct;
    private $id_pe_ct;
    private $nom_ct;
    private $dir_ct;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /* ============================================================
       GETTERS
       ============================================================ */

    public function getIdAbCt()
    {
        return $this->id_ab_ct;
    }

    public function getIdPeCt()
    {
        return $this->id_pe_ct;
    }

    public function getNomCt()
    {
        return $this->nom_ct;
    }

    public function getDirCt()
    {
        return $this->dir_ct;
    }

    /* ============================================================
       SETTERS
       ============================================================ */

    public function setIdAbCt($value)
    {
        $this->id_ab_ct = $value;
    }

    public function setIdPeCt($value)
    {
        $this->id_pe_ct = $value;
    }

    public function setNomCt($value)
    {
        $this->nom_ct = $value;
    }

    public function setDirCt($value)
    {
        $this->dir_ct = $value;
    }

    /* ============================================================
       OBTENER TODOS
       ============================================================ */

    public static function obtenerTodos()
    {
        require_once __DIR__ . '/../config/conexion.php';
        $db = new Conexion();

        $sql = "SELECT * FROM contrato ORDER BY id_ab_ct DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();

        $lista = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new self($db);

            $obj->id_ab_ct = $row['id_ab_ct'];
            $obj->id_pe_ct = $row['id_pe_ct'];
            $obj->nom_ct   = $row['nom_ct'];
            $obj->dir_ct   = $row['dir_ct'];

            $lista[] = $obj;
        }

        return $lista;
    }

    /* ============================================================
       CARGAR POR ID
       ============================================================ */

    public function load($id)
    {
        $sql = "SELECT * FROM contrato WHERE id_ab_ct = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $this->id_ab_ct = $row['id_ab_ct'];
            $this->id_pe_ct = $row['id_pe_ct'];
            $this->nom_ct   = $row['nom_ct'];
            $this->dir_ct   = $row['dir_ct'];
            return true;
        }

        return false;
    }

    /* ============================================================
       INSERTAR
       ============================================================ */

    public function insert()
    {
        $sql = "INSERT INTO contrato (id_pe_ct, nom_ct, dir_ct)
                VALUES (:id_pe_ct, :nom_ct, :dir_ct)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id_pe_ct', $this->id_pe_ct);
        $stmt->bindParam(':nom_ct', $this->nom_ct);
        $stmt->bindParam(':dir_ct', $this->dir_ct);

        if ($stmt->execute()) {
            $this->id_ab_ct = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /* ============================================================
       ACTUALIZAR
       ============================================================ */

    public function update()
    {
        $sql = "UPDATE contrato SET
                    id_pe_ct = :id_pe_ct,
                    nom_ct   = :nom_ct,
                    dir_ct   = :dir_ct
                WHERE id_ab_ct = :id_ab_ct";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id_ab_ct', $this->id_ab_ct);
        $stmt->bindParam(':id_pe_ct', $this->id_pe_ct);
        $stmt->bindParam(':nom_ct', $this->nom_ct);
        $stmt->bindParam(':dir_ct', $this->dir_ct);

        return $stmt->execute();
    }

    /* ============================================================
       ELIMINAR
       ============================================================ */

    public function delete()
    {
        $sql = "DELETE FROM contrato WHERE id_ab_ct = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $this->id_ab_ct, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
