<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

final class FichajesModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    // Empleados activos para selectores
    public function empleadosActivos(): array
    {
        $res = $this->db->query(
            "SELECT id, nombre_completo 
               FROM empleados 
              WHERE activo = 1 
           ORDER BY nombre_completo"
        );
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    /*
     Listado con filtros básicos (empleado, fechas, horas y búsqueda por nombre/DNI).
     Devuelve también total_horas para poder marcar incidencias en la vista.
     */
    public function filtrar(array $f): array
    {
        $sql = "SELECT f.id, f.fecha, f.entrada, f.salida, f.observacion, f.total_horas,
                       e.nombre_completo, e.dni
                  FROM fichajes f
                  JOIN empleados e ON e.id = f.empleado_id
                 WHERE 1";
        $types  = '';
        $params = [];

        // Búsqueda por nombre o DNI
        if (!empty($f['q'])) {
            $sql  .= " AND (e.nombre_completo LIKE ? OR e.dni LIKE ?)";
            $like  = '%' . $f['q'] . '%';
            $types .= 'ss';
            $params[] = $like;
            $params[] = $like;
        }

        // Filtro por empleado
        if (!empty($f['emp'])) {
            $sql    .= " AND f.empleado_id = ?";
            $types  .= 'i';
            $params[] = (int)$f['emp'];
        }

        // Rango de fechas (DATE en columna fecha)
        if (!empty($f['d1'])) {
            $sql    .= " AND f.fecha >= ?";
            $types  .= 's';
            $params[] = $f['d1'];
        }
        if (!empty($f['d2'])) {
            $sql    .= " AND f.fecha <= ?";
            $types  .= 's';
            $params[] = $f['d2'];
        }

        // Rango de hora (sobre TIME(entrada))
        if (!empty($f['h1'])) {
            $sql    .= " AND TIME(f.entrada) >= ?";
            $types  .= 's';
            $params[] = $f['h1'] . ':00';
        }
        if (!empty($f['h2'])) {
            $sql    .= " AND TIME(f.entrada) <= ?";
            $types  .= 's';
            $params[] = $f['h2'] . ':00';
        }

        // Orden básico: últimos primero
        $sql .= " ORDER BY f.id DESC";

        $st = $this->db->prepare($sql);
        if ($types !== '') {
            $st->bind_param($types, ...$params);
        }
        $st->execute();
        $r = $st->get_result();

        return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Lee un fichaje por id con datos de empleado
    public function getById(int $id): ?array
    {
        $sql = "SELECT f.id, f.entrada, f.salida, f.observacion, f.total_horas,
                       e.nombre_completo, e.dni
                  FROM fichajes f
                  JOIN empleados e ON e.id = f.empleado_id
                 WHERE f.id = ?
                 LIMIT 1";
        $st = $this->db->prepare($sql);
        $st->bind_param('i', $id);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();

        return $row ?: null;
    }

    // Solo cambia la observación (p.ej. “Anulado / no computable”)
    public function setObservacion(int $id, string $obs): bool
    {
        $st = $this->db->prepare("UPDATE fichajes SET observacion = ? WHERE id = ?");
        $st->bind_param('si', $obs, $id);
        return $st->execute();
    }

    /*
      Actualiza entrada/salida/observación y recalcula:
      - total_horas = TRUNCATE(TIMESTAMPDIFF(MINUTE, entrada, salida)/60, 2) si hay salida; NULL si no
      - estado = 'cerrado' si hay salida; 'en curso' si no
     */
    public function updateTimes(int $id, ?string $entrada, ?string $salida, string $obs): bool
    {
        // Normaliza cadenas vacías a NULL
        $entrada = ($entrada !== null && $entrada !== '') ? $entrada : null;
        $salida  = ($salida  !== null && $salida  !== '') ? $salida  : null;

        if ($salida === null) {
            // En curso: sin total_horas y estado en curso. Sincroniza fecha = DATE(entrada)
            $sql = "UPDATE fichajes
                   SET entrada = ?,
                       salida = NULL,
                       observacion = ?,
                       total_horas = NULL,
                       estado = 'en curso',
                       fecha = DATE(?)
                 WHERE id = ?";
            $st = $this->db->prepare($sql);
            // tipos: entrada(s), obs(s), entrada para DATE(s), id(i)  => 'sssi'
            $st->bind_param('sssi', $entrada, $obs, $entrada, $id);
        } else {
            // Cerrado: recalcula total_horas truncando a minutos y sincroniza fecha = DATE(entrada)
            $sql = "UPDATE fichajes
                   SET entrada = ?,
                       salida = ?,
                       observacion = ?,
                       total_horas = TRUNCATE(TIMESTAMPDIFF(MINUTE, entrada, salida)/60, 2),
                       estado = 'cerrado',
                       fecha = DATE(?)
                 WHERE id = ?";
            $st = $this->db->prepare($sql);
            // tipos: entrada(s), salida(s), obs(s), entrada para DATE(s), id(i) => 'ssssi'
            $st->bind_param('ssssi', $entrada, $salida, $obs, $entrada, $id);
        }

        return $st->execute();
    }

    public function insertManual(int $empId, string $entrada, string $salida, string $obs): bool
    {
        // Recuperar datos del empleado
        $stEmp = $this->db->prepare("SELECT nombre_completo, dni FROM empleados WHERE id=? AND activo=1");
        $stEmp->bind_param('i', $empId);
        $stEmp->execute();
        $e = $stEmp->get_result()->fetch_assoc();
        if (!$e) return false;

        $soloFecha = in_array($obs, ['IT (baja médica)', 'Vacaciones'], true);

        if ($soloFecha) {
            $fecha = $entrada; // aún formato date
            $entrada = null;
            $salida = null;
            $estado = 'cerrado';
        } else {
            $entrada = str_replace('T',' ',$entrada) . ':00';
            $fecha = substr($entrada,0,10);
            $estado = $salida !== '' ? 'cerrado' : 'en curso';
            $salida = $salida !== '' ? str_replace('T',' ',$salida) . ':00' : null;
        }

        $sql = "INSERT INTO fichajes
            (empleado_id, nombre_completo, dni, fecha, entrada, salida, observacion, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $st = $this->db->prepare($sql);
        $st->bind_param('isssssss', $empId, $e['nombre_completo'], $e['dni'],
            $fecha, $entrada, $salida, $obs, $estado);
        return $st->execute();
    }


}
