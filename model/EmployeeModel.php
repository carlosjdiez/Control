<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

final class EmployeeModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    // Devuelve lista de empleados (con filtro opcional por nombre o DNI) 
    public function list(string $q = ''): array
    {
        if ($q !== '') {
            $sql  = "SELECT id, nombre_completo, dni, pin, activo
                     FROM empleados
                     WHERE nombre_completo LIKE ? OR dni LIKE ?
                     ORDER BY nombre_completo ASC";
            $like = "%{$q}%";
            $st = $this->db->prepare($sql);
            $st->bind_param('ss', $like, $like);
            $st->execute();
            $res = $st->get_result();
        } else {
            $res = $this->db->query("SELECT id, nombre_completo, dni, pin, activo
                                     FROM empleados
                                     ORDER BY nombre_completo ASC");
        }
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Activa/desactiva un empleado
    public function setActivo(int $id, bool $activo): void
    {
        $v = $activo ? 1 : 0;
        $st = $this->db->prepare("UPDATE empleados SET activo=? WHERE id=?");
        $st->bind_param('ii', $v, $id);
        $st->execute();
    }

    public function getById(int $id): ?array
    {
        $st = $this->db->prepare("SELECT id, nombre_completo, dni, pin, activo FROM empleados WHERE id=?");
        $st->bind_param('i', $id);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        return $r ?: null;
    }

    public function update(int $id, string $nombre, string $dni, string $pin, bool $activo): void
    {
        $v = $activo ? 1 : 0;
        $st = $this->db->prepare("UPDATE empleados SET nombre_completo=?, dni=?, pin=?, activo=? WHERE id=?");
        $st->bind_param('sssii', $nombre, $dni, $pin, $v, $id);
        $st->execute();
    }

    // Inserta empleado activo=1. Lanza mysqli_sql_exception si DNI duplica
    public function create(string $nombre, string $dni, string $pin): void
    {
        $st = $this->db->prepare(
            "INSERT INTO empleados (nombre_completo, dni, pin, activo) VALUES (?,?,?,1)"
        );
        $st->bind_param('sss', $nombre, $dni, $pin);
        $st->execute();
    }


}
