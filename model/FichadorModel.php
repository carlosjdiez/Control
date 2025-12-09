<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

final class FichadorModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    public function empleadoActivoPorPin(string $pin): ?array
    {
        $st = $this->db->prepare(
            "SELECT id, nombre_completo, dni, activo
               FROM empleados
              WHERE pin = ? LIMIT 1"
        );
        $st->bind_param('s', $pin);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        if (!$r || (int)$r['activo'] !== 1) return null;
        return $r;
    }

    // Devuelve el id del fichaje abierto o null si no hay 
    public function fichajeAbiertoId(int $empleadoId): ?int
    {
        $st = $this->db->prepare(
            "SELECT id FROM fichajes
              WHERE empleado_id = ? AND salida IS NULL
              LIMIT 1"
        );
        $st->bind_param('i', $empleadoId);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        return $row ? (int)$row['id'] : null;
    }

    public function abrirFichaje(int $empleadoId, string $nombre, string $dni): bool
    {
        $st = $this->db->prepare(
            "INSERT INTO fichajes (empleado_id, nombre_completo, dni, fecha, entrada, estado)
             VALUES (?, ?, ?, CURDATE(), NOW(), 'en curso')"
        );
        $st->bind_param('iss', $empleadoId, $nombre, $dni);
        return $st->execute();
    }

    // Cierra fichaje: calcula total_horas (decimal redondeado) y sincroniza fecha = DATE(entrada)
    public function cerrarFichaje(int $fichajeId): bool
    {
        $st = $this->db->prepare(
            "UPDATE fichajes
                SET salida = NOW(),
                    total_horas = ROUND(TIMESTAMPDIFF(MINUTE, entrada, NOW())/60, 2),
                    estado = 'cerrado',
                    fecha = DATE(entrada)
              WHERE id = ?"
        );
        $st->bind_param('i', $fichajeId);
        return $st->execute();
    }
}
