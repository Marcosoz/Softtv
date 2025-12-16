<?php

class SsFibraDigital
{
    private $conn;

    private $id_sfd;
    private $id_ab_sfd;
    private $fibra_sfd;
    private $paquete_sfd;
    private $accion_sfd;
    private $fecha_sol_sfd;
    private $estado_sfd;
    private $fecha_est_sfd;
    private $fecha_inicio_servicio_sfd;
    private $fecha_fin_servicio_sfd;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /* ============================================================
       GETTERS
       ============================================================ */
    public function getIdSfd()
    {
        return $this->id_sfd;
    }
    public function getIdAbSfd()
    {
        return $this->id_ab_sfd;
    }
    public function getFibraSfd()
    {
        return $this->fibra_sfd;
    }
    public function getPaqueteSfd()
    {
        return $this->paquete_sfd;
    }
    public function getAccionSfd()
    {
        return $this->accion_sfd;
    }
    public function getFechaSolSfd()
    {
        return $this->fecha_sol_sfd;
    }
    public function getEstadoSfd()
    {
        return $this->estado_sfd;
    }
    public function getFechaEstSfd()
    {
        return $this->fecha_est_sfd;
    }
    public function getFechaInicioServicioSfd()
    {
        return $this->fecha_inicio_servicio_sfd;
    }
    public function getFechaFinServicioSfd()
    {
        return $this->fecha_fin_servicio_sfd;
    }

    /* ============================================================
       SETTERS
       ============================================================ */
    public function setIdSfd($value)
    {
        $this->id_sfd = $value;
    }
    public function setIdAbSfd($value)
    {
        $this->id_ab_sfd = $value;
    }
    public function setFibraSfd($value)
    {
        $this->fibra_sfd = $value;
    }
    public function setPaqueteSfd($value)
    {
        $this->paquete_sfd = $value;
    }
    public function setAccionSfd($value)
    {
        $this->accion_sfd = $value;
    }
    public function setFechaSolSfd($value)
    {
        $this->fecha_sol_sfd = $value;
    }
    public function setEstadoSfd($value)
    {
        $this->estado_sfd = $value;
    }
    public function setFechaEstSfd($value)
    {
        $this->fecha_est_sfd = $value;
    }
    public function setFechaInicioServicioSfd($value)
    {
        $this->fecha_inicio_servicio_sfd = $value;
    }
    public function setFechaFinServicioSfd($value)
    {
        $this->fecha_fin_servicio_sfd = $value;
    }

    /* ============================================================
       CARGAR REGISTRO POR ID
       ============================================================ */
    public function load($id)
    {
        $sql = "SELECT * FROM ss_fibra_digital WHERE id_sfd = :id_sfd";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_sfd', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $this->id_sfd = $row['id_sfd'];
            $this->id_ab_sfd = $row['id_ab_sfd'];
            $this->fibra_sfd = $row['fibra_sfd'];
            $this->paquete_sfd = $row['paquete_sfd'];
            $this->accion_sfd = $row['accion_sfd'];
            $this->fecha_sol_sfd = $row['fecha_sol_sfd'];
            $this->estado_sfd = $row['estado_sfd'];
            $this->fecha_est_sfd = $row['fecha_est_sfd'];
            $this->fecha_inicio_servicio_sfd = $row['fecha_inicio_servicio_sfd'];
            $this->fecha_fin_servicio_sfd = $row['fecha_fin_servicio_sfd'];
            return true;
        }

        return false;
    }

    /* ============================================================
       INSERTAR REGISTRO
       ============================================================ */
    public function insert()
    {
        $sql = "INSERT INTO ss_fibra_digital 
                (id_ab_sfd, fibra_sfd, paquete_sfd, accion_sfd, fecha_sol_sfd, estado_sfd, fecha_est_sfd, fecha_inicio_servicio_sfd, fecha_fin_servicio_sfd)
                VALUES
                (:id_ab_sfd, :fibra_sfd, :paquete_sfd, :accion_sfd, :fecha_sol_sfd, :estado_sfd, :fecha_est_sfd, :fecha_inicio_servicio_sfd, :fecha_fin_servicio_sfd)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id_ab_sfd', $this->id_ab_sfd);
        $stmt->bindParam(':fibra_sfd', $this->fibra_sfd);
        $stmt->bindParam(':paquete_sfd', $this->paquete_sfd);
        $stmt->bindParam(':accion_sfd', $this->accion_sfd);
        $stmt->bindParam(':fecha_sol_sfd', $this->fecha_sol_sfd);
        $stmt->bindParam(':estado_sfd', $this->estado_sfd);
        $stmt->bindParam(':fecha_est_sfd', $this->fecha_est_sfd);
        $stmt->bindParam(':fecha_inicio_servicio_sfd', $this->fecha_inicio_servicio_sfd);
        $stmt->bindParam(':fecha_fin_servicio_sfd', $this->fecha_fin_servicio_sfd);

        if ($stmt->execute()) {
            $this->id_sfd = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /* ============================================================
       ACTUALIZAR REGISTRO
       ============================================================ */
    public function update()
    {
        $sql = "UPDATE ss_fibra_digital SET
                    id_ab_sfd = :id_ab_sfd,
                    fibra_sfd = :fibra_sfd,
                    paquete_sfd = :paquete_sfd,
                    accion_sfd = :accion_sfd,
                    fecha_sol_sfd = :fecha_sol_sfd,
                    estado_sfd = :estado_sfd,
                    fecha_est_sfd = :fecha_est_sfd,
                    fecha_inicio_servicio_sfd = :fecha_inicio_servicio_sfd,
                    fecha_fin_servicio_sfd = :fecha_fin_servicio_sfd
                WHERE id_sfd = :id_sfd";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id_sfd', $this->id_sfd);
        $stmt->bindParam(':id_ab_sfd', $this->id_ab_sfd);
        $stmt->bindParam(':fibra_sfd', $this->fibra_sfd);
        $stmt->bindParam(':paquete_sfd', $this->paquete_sfd);
        $stmt->bindParam(':accion_sfd', $this->accion_sfd);
        $stmt->bindParam(':fecha_sol_sfd', $this->fecha_sol_sfd);
        $stmt->bindParam(':estado_sfd', $this->estado_sfd);
        $stmt->bindParam(':fecha_est_sfd', $this->fecha_est_sfd);
        $stmt->bindParam(':fecha_inicio_servicio_sfd', $this->fecha_inicio_servicio_sfd);
        $stmt->bindParam(':fecha_fin_servicio_sfd', $this->fecha_fin_servicio_sfd);

        return $stmt->execute();
    }

    /* ============================================================
       ELIMINAR REGISTRO
       ============================================================ */
    public function delete()
    {
        $sql = "DELETE FROM ss_fibra_digital WHERE id_sfd = :id_sfd";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_sfd', $this->id_sfd, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /* ============================================================
   OBTENER TODOS LOS REGISTROS
   ============================================================ */
    public static function obtenerTodos()
    {
        require_once "../config/conexion.php";

        $db = new Conexion();
        $sql = "SELECT * FROM ss_fibra_digital ORDER BY id_sfd DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();

        $lista = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new SsFibraDigital($db);

            $obj->setIdSfd($row['id_sfd']);
            $obj->setIdAbSfd($row['id_ab_sfd']);
            $obj->setFibraSfd($row['fibra_sfd']);
            $obj->setPaqueteSfd($row['paquete_sfd']);
            $obj->setAccionSfd($row['accion_sfd']);
            $obj->setFechaSolSfd($row['fecha_sol_sfd']);
            $obj->setEstadoSfd($row['estado_sfd']);
            $obj->setFechaEstSfd($row['fecha_est_sfd']);
            $obj->setFechaInicioServicioSfd($row['fecha_inicio_servicio_sfd']);
            $obj->setFechaFinServicioSfd($row['fecha_fin_servicio_sfd']);

            $lista[] = $obj;
        }

        return $lista;
    }
}
