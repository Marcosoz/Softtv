<?php

require_once '../config/conexion.php';

class RegDiarioAbonados
{
    private ?int $idRda;
    private string $estadoRda;
    private int $cantidadRda;
    private \DateTime $fechaRda;

    public function __construct(?int $idRda, string $estadoRda, int $cantidadRda, \DateTime $fechaRda)
    {
        $this->idRda = $idRda;
        $this->estadoRda = $estadoRda;
        $this->cantidadRda = $cantidadRda;
        $this->fechaRda = $fechaRda;
    }

    // Getters
    public function getIdRda(): ?int
    {
        return $this->idRda;
    }
    public function getEstadoRda(): string
    {
        return $this->estadoRda;
    }
    public function getCantidadRda(): int
    {
        return $this->cantidadRda;
    }
    public function getFechaRda(): \DateTime
    {
        return $this->fechaRda;
    }

    // CRUD
    public function guardar(): bool
    {
        try {
            $pdo = new Conexion();

            if ($this->idRda === null) {
                // Insert
                $stmt = $pdo->prepare("
                    INSERT INTO regdiarioabonados (estado_rda, cantidad_rda, fecha_rda)
                    VALUES (:estado, :cantidad, :fecha)
                ");
            } else {
                // Update
                $stmt = $pdo->prepare("
                    UPDATE regdiarioabonados 
                    SET estado_rda = :estado, cantidad_rda = :cantidad, fecha_rda = :fecha
                    WHERE id_rda = :id
                ");
                $stmt->bindValue(":id", $this->idRda, PDO::PARAM_INT);
            }

            $stmt->bindValue(":estado", $this->estadoRda, PDO::PARAM_STR);
            $stmt->bindValue(":cantidad", $this->cantidadRda, PDO::PARAM_INT);
            $stmt->bindValue(":fecha", $this->fechaRda->format("Y-m-d"));

            $stmt->execute();

            if ($this->idRda === null) {
                $this->idRda = $pdo->lastInsertId();
            }

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function eliminar(int $id): bool
    {
        try {
            $pdo = new Conexion();
            $stmt = $pdo->prepare("DELETE FROM regdiarioabonados WHERE id_rda = :id");
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function recuperarPorId(int $id): ?RegDiarioAbonados
    {
        try {
            $pdo = new Conexion();
            $stmt = $pdo->prepare("SELECT * FROM regdiarioabonados WHERE id_rda = :id");
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$fila) return null;

            return new RegDiarioAbonados(
                $fila["id_rda"],
                $fila["estado_rda"],
                intval($fila["cantidad_rda"]),
                new \DateTime($fila["fecha_rda"])
            );
        } catch (PDOException $e) {
            return null;
        }
    }

    public static function recuperarTodos(?string $desde = null, ?string $hasta = null): array
    {
        try {
            $pdo = new Conexion();

            if ($desde && $hasta) {
                $stmt = $pdo->prepare("
                    SELECT * FROM regdiarioabonados 
                    WHERE fecha_rda BETWEEN :desde AND :hasta
                    ORDER BY fecha_rda DESC
                ");
                $stmt->bindValue(":desde", $desde);
                $stmt->bindValue(":hasta", $hasta);
            } else {
                $stmt = $pdo->prepare("
                    SELECT * FROM regdiarioabonados 
                    ORDER BY fecha_rda DESC
                ");
            }

            $stmt->execute();
            $lista = [];

            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lista[] = new RegDiarioAbonados(
                    $fila["id_rda"],
                    $fila["estado_rda"],
                    intval($fila["cantidad_rda"]),
                    new \DateTime($fila["fecha_rda"])
                );
            }

            return $lista;
        } catch (PDOException $e) {
            return [];
        }
    }

    public static function recuperarPorRangoFechas(?string $desde, ?string $hasta): array
    {
        $conexion = new Conexion();

        // Si no se especifica rango, devolver todo
        if (empty($desde) && empty($hasta)) {
            return self::recuperarTodos();
        }

        $sql = "SELECT * FROM regdiarioabonados WHERE 1";
        $params = [];

        if (!empty($desde)) {
            $sql .= " AND fecha_rda >= :desde";
            $params[':desde'] = $desde;
        }

        if (!empty($hasta)) {
            $sql .= " AND fecha_rda <= :hasta";
            $params[':hasta'] = $hasta;
        }

        $sql .= " ORDER BY fecha_rda DESC";

        $stmt = $conexion->prepare($sql);
        $stmt->execute($params);

        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $objetos = [];

        foreach ($filas as $fila) {
            $objetos[] = new RegDiarioAbonados(
                $fila['id_rda'],
                $fila['estado_rda'],
                $fila['cantidad_rda'],
                new DateTime($fila['fecha_rda'])
            );
        }

        return $objetos;
    }
}
