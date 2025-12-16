<?php
require_once '../config/conexion.php';

class EstadoAB
{
    private $id_ea;
    private $id_ab_ea;
    private $fecha_ea;
    private $estado_ea;

    const TABLA = 'estado_ab';

    // ----- Getters -----
    public function getIdEa()
    {
        return $this->id_ea;
    }

    public function getIdAbEa()
    {
        return $this->id_ab_ea;
    }

    public function getFechaEa()
    {
        return $this->fecha_ea;
    }

    public function getEstadoEa()
    {
        return $this->estado_ea;
    }

    // ----- Setters -----
    public function setIdAbEa($id_ab_ea)
    {
        $this->id_ab_ea = $id_ab_ea;
    }

    public function setFechaEa($fecha_ea)
    {
        $this->fecha_ea = $fecha_ea;
    }

    public function setEstadoEa($estado_ea)
    {
        $this->estado_ea = $estado_ea;
    }

    // ----- Constructor -----
    public function __construct($id_ab_ea, $fecha_ea, $estado_ea, $id_ea = null)
    {
        $this->id_ab_ea = $id_ab_ea;
        $this->fecha_ea = $fecha_ea;
        $this->estado_ea = $estado_ea;
        $this->id_ea = $id_ea;
    }

    // ----- Guardar (insertar o actualizar) -----
    public function guardar()
    {
        $Conexion = new Conexion();

        if ($this->id_ea) {
            // Actualizar
            $sql = 'UPDATE ' . self::TABLA . ' SET 
                    id_ab_ea = :id_ab_ea,
                    fecha_ea = :fecha_ea,
                    estado_ea = :estado_ea
                    WHERE id_ea = :id_ea';

            $consulta = $Conexion->prepare($sql);
            $consulta->bindParam(':id_ea', $this->id_ea);
        } else {
            // Insertar
            $sql = 'INSERT INTO ' . self::TABLA . ' (id_ab_ea, fecha_ea, estado_ea)
                    VALUES (:id_ab_ea, :fecha_ea, :estado_ea)';

            $consulta = $Conexion->prepare($sql);
        }

        $consulta->bindParam(':id_ab_ea', $this->id_ab_ea);
        $consulta->bindParam(':fecha_ea', $this->fecha_ea);
        $consulta->bindParam(':estado_ea', $this->estado_ea);

        $consulta->execute();

        if (!$this->id_ea) {
            $this->id_ea = $Conexion->lastInsertId();
        }
    }

    // ----- Buscar por ID -----
    public static function buscarPorId($id_ea)
    {
        $Conexion = new Conexion();
        $consulta = $Conexion->prepare('SELECT * FROM ' . self::TABLA . ' WHERE id_ea = :id_ea');
        $consulta->bindParam(':id_ea', $id_ea);
        $consulta->execute();

        $registro = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($registro) {
            return new self(
                $registro['id_ab_ea'],
                $registro['fecha_ea'],
                $registro['estado_ea'],
                $registro['id_ea']
            );
        }

        return false;
    }

    // ----- Recuperar todos Agregamos para recuperar desde el numero de abonados -----
    public static function recuperarTodos($desde = null, $hasta = null, $id_ab_ea = null)
    {
        $pdo = new Conexion();

        $sql = "SELECT * FROM estado_ab WHERE 1=1";
        $params = [];

        if (!empty($desde)) {
            $sql .= " AND fecha_ea >= :desde";
            $params[":desde"] = $desde;
        }

        if (!empty($hasta)) {
            $sql .= " AND fecha_ea <= :hasta";
            $params[":hasta"] = $hasta;
        }

        if ($id_ab_ea !== null && $id_ab_ea !== "") {
            $sql .= " AND id_ab_ea = :id_ab_ea";
            $params[":id_ab_ea"] = (int)$id_ab_ea;
        }


        $sql .= " ORDER BY fecha_ea DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $lista = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lista[] = new EstadoAB(
                $fila["id_ea"],
                $fila["id_ab_ea"],
                new \DateTime($fila["fecha_ea"]),
                $fila["estado_ea"]
            );
        }

        return $lista;
    }


    // ----- Borrar -----
    public static function borrar($id_ea)
    {
        $Conexion = new Conexion();
        $sql = 'DELETE FROM ' . self::TABLA . ' WHERE id_ea = ?';
        $consulta = $Conexion->prepare($sql);
        $consulta->bindParam(1, $id_ea);
        $consulta->execute();
    }

    // ----- Recuperar por rango de fechas -----
    public static function recuperarPorRangoFechas($desde, $hasta, $id_ab_ea = null, $estado_ea = null, $solo_ultimo = null)
    {
        $Conexion = new Conexion();

        // Si se pidió solo el último estado
        if ($solo_ultimo == "1") {

            $sql = "
            SELECT ea.*
            FROM estado_ab ea
            INNER JOIN (
                SELECT id_ab_ea, MAX(fecha_ea) AS ultima_fecha
                FROM estado_ab
                GROUP BY id_ab_ea
            ) x ON ea.id_ab_ea = x.id_ab_ea AND ea.fecha_ea = x.ultima_fecha
            WHERE 1=1
        ";

            $params = [];

            // Aplicar filtros opcionales
            if (!empty($id_ab_ea)) {
                $sql .= " AND ea.id_ab_ea = :id_ab_ea";
                $params[":id_ab_ea"] = (int)$id_ab_ea;
            }

            if (!empty($estado_ea)) {
                $sql .= " AND ea.estado_ea = :estado_ea";
                $params[":estado_ea"] = $estado_ea;
            }

            $sql .= " ORDER BY ea.id_ab_ea ASC";

            $consulta = $Conexion->prepare($sql);

            foreach ($params as $key => $value) {
                $consulta->bindValue($key, $value);
            }

            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        }

        // Si NO se pidió último estado → consulta normal
        $sql = "SELECT * FROM estado_ab WHERE 1=1";
        $params = [];

        if (!empty($desde)) {
            $sql .= " AND fecha_ea >= :desde";
            $params[":desde"] = $desde;
        }

        if (!empty($hasta)) {
            $sql .= " AND fecha_ea <= :hasta";
            $params[":hasta"] = $hasta;
        }

        if (!empty($id_ab_ea)) {
            $sql .= " AND id_ab_ea = :id_ab_ea";
            $params[":id_ab_ea"] = (int)$id_ab_ea;
        }

        if (!empty($estado_ea)) {
            $sql .= " AND estado_ea = :estado_ea";
            $params[":estado_ea"] = $estado_ea;
        }

        $sql .= " ORDER BY fecha_ea DESC";

        $consulta = $Conexion->prepare($sql);

        foreach ($params as $key => $value) {
            $consulta->bindValue($key, $value);
        }

        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // ----- Recuperar últimos estados por cliente (opcionalmente filtrado por rango/estado/id) -----
    public static function recuperarUltimosEstados($desde = null, $hasta = null, $id_ab_ea = null, $estado_ea = null)
    {
        $Conexion = new Conexion();

        // Subconsulta: para cada id_ab_ea obtener la última fecha (con filtros de fecha si se pasaron)
        $subSql = "SELECT id_ab_ea, MAX(fecha_ea) AS max_fecha
               FROM " . self::TABLA . " WHERE 1=1";
        $subParams = [];

        if (!empty($desde)) {
            $subSql .= " AND fecha_ea >= :sub_desde";
            $subParams[':sub_desde'] = $desde;
        }
        if (!empty($hasta)) {
            $subSql .= " AND fecha_ea <= :sub_hasta";
            $subParams[':sub_hasta'] = $hasta;
        }
        if ($id_ab_ea !== null && $id_ab_ea !== "") {
            $subSql .= " AND id_ab_ea = :sub_id_ab_ea";
            $subParams[':sub_id_ab_ea'] = (int)$id_ab_ea;
        }

        $subSql .= " GROUP BY id_ab_ea";

        // Query principal: juntamos con la tabla original por id_ab_ea y fecha = max_fecha
        $sql = "SELECT t.*
            FROM " . self::TABLA . " t
            INNER JOIN (" . $subSql . ") s
               ON t.id_ab_ea = s.id_ab_ea AND t.fecha_ea = s.max_fecha
            WHERE 1=1";

        $params = [];
        // Podés filtrar por estado en la consulta final (opcional)
        if ($estado_ea !== null && $estado_ea !== "") {
            $sql .= " AND t.estado_ea = :estado_ea";
            $params[':estado_ea'] = $estado_ea;
        }

        // Preparar la sentencia
        $consulta = $Conexion->prepare($sql);

        // Bind de parámetros: primero los del subquery (nombres únicos :sub_*)
        foreach ($subParams as $k => $v) {
            $consulta->bindValue($k, $v);
        }
        // Luego los de la parte final (estado)
        foreach ($params as $k => $v) {
            $consulta->bindValue($k, $v);
        }

        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
