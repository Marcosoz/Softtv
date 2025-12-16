<?php

require_once '../config/conexion.php';

class FibraAbonado
{
    private ?int $id_ab_fib;
    private string $nro_fibra_fib;
    private string $op_tar;
    private \DateTime $fecha_recibe_cliente;

    public function __construct(
        ?int $id_ab_fib,
        string $nro_fibra_fib,
        string $op_tar,
        \DateTime $fecha_recibe_cliente
    ) {
        $this->id_ab_fib = $id_ab_fib;
        $this->nro_fibra_fib = $nro_fibra_fib;
        $this->op_tar = $op_tar;
        $this->fecha_recibe_cliente = $fecha_recibe_cliente;
    }

    // -------- GETTERS -------- //

    public function getIdAbFib(): ?int
    {
        return $this->id_ab_fib;
    }

    public function getNroFibraFib(): string
    {
        return $this->nro_fibra_fib;
    }

    public function getOpTar(): string
    {
        return $this->op_tar;
    }

    public function getFechaRecibeCliente(): \DateTime
    {
        return $this->fecha_recibe_cliente;
    }

    // -------- SETTERS -------- //

    public function setNroFibraFib(string $nro_fibra_fib): void
    {
        $this->nro_fibra_fib = $nro_fibra_fib;
    }

    public function setOpTar(string $op_tar): void
    {
        $this->op_tar = $op_tar;
    }

    public function setFechaRecibeCliente(\DateTime $fecha_recibe_cliente): void
    {
        $this->fecha_recibe_cliente = $fecha_recibe_cliente;
    }

    // -------- MÉTODOS CRUD -------- //

    // Crear nuevo registro
    public function guardar(): bool
    {
        try {
            $pdo = new Conexion();
            $stmt = $pdo->prepare("
                INSERT INTO fibra_abonado (nro_fibra_fib, op_tar, fecha_recibe_cliente)
                VALUES (:nro_fibra_fib, :op_tar, :fecha_recibe_cliente)
            ");

            $stmt->execute([
                ":nro_fibra_fib"       => $this->nro_fibra_fib,
                ":op_tar"              => $this->op_tar,
                ":fecha_recibe_cliente" => $this->fecha_recibe_cliente->format('Y-m-d'),
            ]);

            $this->id_ab_fib = (int)$pdo->lastInsertId();
            return true;
        } catch (Exception $e) {
            error_log("Error al guardar fibra_abonado: " . $e->getMessage());
            return false;
        }
    }

    // Actualizar registro existente
    public function actualizar(): bool
    {
        if (!$this->id_ab_fib) {
            return false;
        }

        try {
            $pdo = new Conexion();
            $stmt = $pdo->prepare("
                UPDATE fibra_abonado
                SET nro_fibra_fib = :nro_fibra_fib,
                    op_tar = :op_tar,
                    fecha_recibe_cliente = :fecha_recibe_cliente
                WHERE id_ab_fib = :id_ab_fib
            ");

            return $stmt->execute([
                ":nro_fibra_fib"        => $this->nro_fibra_fib,
                ":op_tar"               => $this->op_tar,
                ":fecha_recibe_cliente" => $this->fecha_recibe_cliente->format('Y-m-d'),
                ":id_ab_fib"            => $this->id_ab_fib
            ]);
        } catch (Exception $e) {
            error_log("Error al actualizar fibra_abonado: " . $e->getMessage());
            return false;
        }
    }

    // Eliminar registro
    public function eliminar(): bool
    {
        if (!$this->id_ab_fib) {
            return false;
        }

        try {
            $pdo = new Conexion();
            $stmt = $pdo->prepare("
                DELETE FROM fibra_abonado
                WHERE id_ab_fib = :id_ab_fib
            ");
            return $stmt->execute([":id_ab_fib" => $this->id_ab_fib]);
        } catch (Exception $e) {
            error_log("Error al eliminar fibra_abonado: " . $e->getMessage());
            return false;
        }
    }

    // Recuperar por ID
    public static function obtenerPorId(int $id_ab_fib): ?self
    {
        try {
            $pdo = new Conexion();
            $stmt = $pdo->prepare("
                SELECT * FROM fibra_abonado
                WHERE id_ab_fib = :id_ab_fib
            ");
            $stmt->execute([":id_ab_fib" => $id_ab_fib]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) return null;

            return new self(
                (int)$row["id_ab_fib"],
                $row["nro_fibra_fib"],
                $row["op_tar"],
                new \DateTime($row["fecha_recibe_cliente"])
            );
        } catch (Exception $e) {
            error_log("Error al obtener fibra_abonado por ID: " . $e->getMessage());
            return null;
        }
    }

    // Recuperar todos los registros
    public static function obtenerTodos(): array
    {
        try {
            $pdo = new Conexion();
            $stmt = $pdo->query("SELECT * FROM fibra_abonado ORDER BY id_ab_fib DESC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $lista = [];
            foreach ($rows as $row) {
                $lista[] = new self(
                    (int)$row["id_ab_fib"],
                    $row["nro_fibra_fib"],
                    $row["op_tar"],
                    new \DateTime($row["fecha_recibe_cliente"])
                );
            }

            return $lista;
        } catch (Exception $e) {
            error_log("Error al obtener todos los fibra_abonado: " . $e->getMessage());
            return [];
        }
    }
}
