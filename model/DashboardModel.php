<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

final class DashboardModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    // Empleados activos 
    public function totalActivos(): int
    {
        $row = $this->db->query("SELECT COUNT(*) AS c FROM empleados WHERE activo=1")->fetch_assoc();
        return (int)($row['c'] ?? 0);
    }

    // Empleados activos con fichaje en curso 
    public function activosEnCurso(): int
    {
        $sql = "
            SELECT COUNT(DISTINCT f.empleado_id) AS c
            FROM fichajes f
            INNER JOIN empleados e ON e.id = f.empleado_id
            WHERE e.activo=1 AND f.estado='en curso'
        ";
        $row = $this->db->query($sql)->fetch_assoc();
        return (int)($row['c'] ?? 0);
    }

    // Incidencias: total_horas > 8 
    public function incidencias(): int
    {
        $row = $this->db->query("
            SELECT COUNT(*) AS c
            FROM fichajes
            WHERE total_horas IS NOT NULL AND total_horas > 8
        ")->fetch_assoc();
        return (int)($row['c'] ?? 0);
    }

        // Empleados activos que tienen un fichaje abierto (dentro) 
    public function empleadosDentro(): array
    {
        $sql = "
            SELECT DISTINCT e.id, e.nombre_completo
            FROM fichajes f
            INNER JOIN empleados e ON e.id = f.empleado_id
            WHERE e.activo = 1
              AND f.estado = 'en curso'
            ORDER BY e.nombre_completo
        ";

        $res = $this->db->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    /*
      Empleados activos que están fuera:
      no tienen ningún fichaje con estado = 'en curso'
      (complemento lógico de empleadosDentro / activosEnCurso)
     */
    public function empleadosFuera(): array
    {
        $sql = "
            SELECT e.id, e.nombre_completo
            FROM empleados e
            WHERE e.activo = 1
              AND e.id NOT IN (
                  SELECT DISTINCT empleado_id
                  FROM fichajes
                  WHERE estado = 'en curso'
              )
            ORDER BY e.nombre_completo
        ";

        $res = $this->db->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

}
