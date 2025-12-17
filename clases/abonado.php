<?php
require_once '../config/conexion.php';

class Abonado
{
    // Propiedades (solo las columnas que usamos)
    private $numero_ab;
    private $nombre_ab;
    private $apellido_ab;
    private $refDom_ab;
    private $localidad_ab;
    private $telefono_ab;
    private $celular_ab;
    private $numDoc_ab;
    private $estado_ab;

    const TABLA = 'abonado';

    // ---------- GETTERS ----------
    public function getNumeroAb()
    {
        return $this->numero_ab;
    }
    public function getNombreAb()
    {
        return $this->nombre_ab;
    }
    public function getApellidoAb()
    {
        return $this->apellido_ab;
    }
    public function getRefDomAb()
    {
        return $this->refDom_ab;
    }
    public function getLocalidadAb()
    {
        return $this->localidad_ab;
    }
    public function getTelefonoAb()
    {
        return $this->telefono_ab;
    }
    public function getCelularAb()
    {
        return $this->celular_ab;
    }
    public function getNumDocAb()
    {
        return $this->numDoc_ab;
    }
    public function getEstadoAb()
    {
        return $this->estado_ab;
    }

    // ---------- SETTERS ----------
    public function setNumeroAb($numero_ab)
    {
        $this->numero_ab = $numero_ab;
    }
    public function setNombreAb($nombre_ab)
    {
        $this->nombre_ab = $nombre_ab;
    }
    public function setApellidoAb($apellido_ab)
    {
        $this->apellido_ab = $apellido_ab;
    }
    public function setRefDomAb($refDom_ab)
    {
        $this->refDom_ab = $refDom_ab;
    }
    public function setLocalidadAb($localidad_ab)
    {
        $this->localidad_ab = $localidad_ab;
    }
    public function setTelefonoAb($telefono_ab)
    {
        $this->telefono_ab = $telefono_ab;
    }
    public function setCelularAb($celular_ab)
    {
        $this->celular_ab = $celular_ab;
    }
    public function setNumDocAb($numDoc_ab)
    {
        $this->numDoc_ab = $numDoc_ab;
    }
    public function setEstadoAb($estado_ab)
    {
        $this->estado_ab = $estado_ab;
    }

    // ---------- CONSTRUCTOR ----------
    public function __construct(
        $numero_ab,
        $nombre_ab,
        $apellido_ab,
        $refDom_ab,
        $localidad_ab,
        $telefono_ab,
        $celular_ab,
        $numDoc_ab,
        $estado_ab
    ) {
        $this->numero_ab   = $numero_ab;
        $this->nombre_ab   = $nombre_ab;
        $this->apellido_ab = $apellido_ab;
        $this->refDom_ab   = $refDom_ab;
        $this->localidad_ab = $localidad_ab;
        $this->telefono_ab = $telefono_ab;
        $this->celular_ab  = $celular_ab;
        $this->numDoc_ab   = $numDoc_ab;
        $this->estado_ab   = $estado_ab;
    }

    // ---------- LISTAR CON FILTROS (solo lectura) ----------
    public static function listar($filtros = [])
    {
        $Conexion = new Conexion();

        $sql = "SELECT numero_ab, nombre_ab, apellido_ab, refDom_ab, localidad_ab,
               telefono_ab, celular_ab, numDoc_ab, estado_ab
        FROM " . self::TABLA;

        $where  = [];
        $params = [];

        if (!empty($filtros['numero_ab'])) {
            $where[] = 'numero_ab = :numero_ab';
            $params[':numero_ab'] = (int)$filtros['numero_ab'];
        }

        if (!empty($filtros['nombre_ab'])) {
            $where[] = 'nombre_ab LIKE :nombre_ab';
            $params[':nombre_ab'] = '%' . $filtros['nombre_ab'] . '%';
        }

        if (!empty($filtros['refDom_ab'])) {
            $where[] = 'refDom_ab LIKE :refDom_ab';
            $params[':refDom_ab'] = '%' . $filtros['refDom_ab'] . '%';
        }

        if (!empty($filtros['numDoc_ab'])) {
            $where[] = 'numDoc_ab LIKE :numDoc_ab';
            $params[':numDoc_ab'] = '%' . $filtros['numDoc_ab'] . '%';
        }

        if (!empty($filtros['estado_ab'])) {
            $where[] = 'estado_ab = :estado_ab';
            $params[':estado_ab'] = $filtros['estado_ab'];
        }

        if (!empty($filtros['localidad_ab'])) {
            $where[] = 'localidad_ab = :localidad_ab';
            $params[':localidad_ab'] = (int)$filtros['localidad_ab'];
        }

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= " ORDER BY apellido_ab, nombre_ab";

        $stmt = $Conexion->prepare($sql);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ---------- CONTADOR POR ESTADO ----------
    public static function contadorPorEstado()
    {
        $Conexion = new Conexion();
        $sql = "SELECT estado_ab, COUNT(*) total FROM " . self::TABLA . " GROUP BY estado_ab";
        $stmt = $Conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
