<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

final class CalendarModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    // Empleados activos (id, nombre, dni) 
    public function empleadosActivos(): array
    {
        $res = $this->db->query("SELECT id, nombre_completo, dni FROM empleados WHERE activo=1 ORDER BY nombre_completo");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Crea registros de 'Festivo' para todos los empleados activos, evitando duplicados por (empleado_id, fecha). Devuelve cuántos insertó
    public function crearFestivoParaTodos(string $fecha): int
    {
        $empleados = $this->empleadosActivos();
        if (!$empleados) return 0;

        $stCheck = $this->db->prepare("
            SELECT id FROM fichajes
            WHERE empleado_id=? AND fecha=? AND observacion='Festivo' LIMIT 1
        ");
        $stIns = $this->db->prepare("
            INSERT INTO fichajes (empleado_id, nombre_completo, dni, fecha, entrada, salida, observacion, estado)
            VALUES (?, ?, ?, ?, NULL, NULL, 'Festivo', 'cerrado')
        ");

        $ins = 0;
        foreach ($empleados as $e) {
            $id  = (int)$e['id'];
            $dni = (string)$e['dni'];
            $nom = (string)$e['nombre_completo'];

            $stCheck->bind_param('is', $id, $fecha);
            $stCheck->execute();
            if ($stCheck->get_result()->fetch_assoc()) continue;

            $stIns->bind_param('isss', $id, $nom, $dni, $fecha);
            if ($stIns->execute()) $ins++;
        }
        return $ins;
    }

    // Elimina todos los 'Festivo' de una fecha. Devuelve true/false.
    public function eliminarFestivoPorFecha(string $fecha): bool
    {
        $st = $this->db->prepare("DELETE FROM fichajes WHERE fecha=? AND observacion='Festivo'");
        $st->bind_param('s', $fecha);
        return $st->execute();
    }

    // Fechas con festivo (distintas), ordenadas desc.
    public function listarFechasFestivo(): array
    {
        $st = $this->db->prepare("
            SELECT DISTINCT fecha
            FROM fichajes
            WHERE observacion='Festivo'
            ORDER BY fecha DESC
        ");
        $st->execute();
        $r = $st->get_result();
        return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
    }
}
