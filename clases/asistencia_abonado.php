<?php
require_once "../config/conexion.php";

class AsistenciaAbonado
{

    private ?int $id_aa;
    private ?int $id_so_aa;
    private ?int $id_ab_aa;
    private ?string $desc_aa;
    private ?DateTime $fecha_aa;
    private ?string $estado_aa;
    private ?string $op_aa;
    private ?string $estado_ab_anterior;
    private ?string $estado_ab_actual;

    // Constructor
    public function __construct(array $data = [])
    {

        $this->id_aa = $data['id_aa'] ?? null;
        $this->id_so_aa = $data['id_so_aa'] ?? null;
        $this->id_ab_aa = $data['id_ab_aa'] ?? null;
        $this->desc_aa = $data['desc_aa'] ?? null;

        $this->fecha_aa = isset($data['fecha_aa']) ? new DateTime($data['fecha_aa']) : null;

        $this->estado_aa = $data['estado_aa'] ?? null;
        $this->op_aa = $data['op_aa'] ?? null;
        $this->estado_ab_anterior = $data['estado_ab_anterior'] ?? null;
        $this->estado_ab_actual = $data['estado_ab_actual'] ?? null;
    }

    // ------------------ GETTERS ------------------

    public function getIdAa(): ?int
    {
        return $this->id_aa;
    }

    public function getIdSoAa(): ?int
    {
        return $this->id_so_aa;
    }

    public function getIdAbAa(): ?int
    {
        return $this->id_ab_aa;
    }

    public function getDescAa(): ?string
    {
        return $this->desc_aa;
    }

    public function getFechaAa(): ?DateTime
    {
        return $this->fecha_aa;
    }

    public function getEstadoAa(): ?string
    {
        return $this->estado_aa;
    }

    public function getOpAa(): ?string
    {
        return $this->op_aa;
    }

    public function getEstadoAbAnterior(): ?string
    {
        return $this->estado_ab_anterior;
    }

    public function getEstadoAbActual(): ?string
    {
        return $this->estado_ab_actual;
    }

    // ------------------ SETTERS ------------------

    public function setIdAa($value): void
    {
        $this->id_aa = $value;
    }

    public function setIdSoAa($value): void
    {
        $this->id_so_aa = $value;
    }

    public function setIdAbAa($value): void
    {
        $this->id_ab_aa = $value;
    }

    public function setDescAa($value): void
    {
        $this->desc_aa = $value;
    }

    public function setFechaAa($value): void
    {
        $this->fecha_aa = new DateTime($value);
    }

    public function setEstadoAa($value): void
    {
        $this->estado_aa = $value;
    }

    public function setOpAa($value): void
    {
        $this->op_aa = $value;
    }

    public function setEstadoAbAnterior($value): void
    {
        $this->estado_ab_anterior = $value;
    }

    public function setEstadoAbActual($value): void
    {
        $this->estado_ab_actual = $value;
    }

    // ------------------ OBTENER TODOS ------------------

    public static function obtenerTodos(): array
    {
        $pdo = new Conexion();

        $sql = "SELECT * FROM asistencia_abonado ORDER BY fecha_aa DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $result = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = new AsistenciaAbonado($fila);
        }

        return $result;
    }

    // --- Array asociativo para sustituir la FK que lleva a servicios ---

    public function getServicioNombre() {
    $map = [
        1 => "Conectar",
        2 => "Desconexion",
        3 => "Reparacion de señal",
        4 => "Mudanzas",
        5 => "Notas",
        6 => "Desconexion del TAP",
        7 => "Derivado",
        8 => "Cambio de paquete",
        9 => "Problema de canalera",
        10 => "Trasladar la trampa",
        11 => "Reconexion",
        12 => "Autoprogramar",
        13 => "Sin señal",
        14 => "Cambio de titular",
        15 => "Envio carta Clearing",
        16 => "Clearing",
        17 => "Instalar Deco",
        18 => "Desinstalar Deco",
        19 => "Instalar tarjeta digital",
    ];

    return $map[$this->id_so_aa] ?? "Desconocido";
}

}
