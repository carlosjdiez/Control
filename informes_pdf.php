<?php
declare(strict_types=1);
require_once __DIR__ . '/model/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

/*  FILTROS  */
$q   = trim((string)($_GET['q'] ?? ''));
$emp = (int)($_GET['emp'] ?? 0);
$d1  = trim((string)($_GET['d1'] ?? ''));
$d2  = trim((string)($_GET['d2'] ?? ''));
$h1  = trim((string)($_GET['h1'] ?? ''));
$h2  = trim((string)($_GET['h2'] ?? ''));
$excluirAnulados = (isset($_GET['excluir_anulados']) && $_GET['excluir_anulados'] === '1');
$format = strtolower((string)($_GET['format'] ?? ''));

$cn = DB::connect();

/*  Nombre del empleado filtrado  */
$empleadoNombre = '';
if ($emp > 0) {
    $stEmp = $cn->prepare("SELECT nombre_completo FROM empleados WHERE id=? LIMIT 1");
    $stEmp->bind_param('i', $emp);
    $stEmp->execute();
    $rEmp = $stEmp->get_result()->fetch_assoc();
    $empleadoNombre = $rEmp['nombre_completo'] ?? '';
}

/* Consulta */
$sql = "SELECT f.id, f.fecha, f.entrada, f.salida, f.observacion,
               e.nombre_completo, e.dni
        FROM fichajes f
        JOIN empleados e ON e.id=f.empleado_id
        WHERE 1";
$types=''; $params=[];

if ($emp>0) { $sql.=" AND f.empleado_id=?"; $types.='i'; $params[]=$emp; }
if ($q!==''){ $sql.=" AND (e.nombre_completo LIKE ? OR e.dni LIKE ?)"; $types.='ss'; $like="%{$q}%"; $params[]=$like; $params[]=$like; }

if ($d1!==''){ $sql.=" AND f.fecha>=?"; $types.='s'; $params[]=$d1; }
if ($d2!==''){ $sql.=" AND f.fecha<=?"; $types.='s'; $params[]=$d2; }

if ($h1!==''){ $sql.=" AND TIME(f.entrada)>=?"; $types.='s'; $params[]="$h1:00"; }
if ($h2!==''){ $sql.=" AND TIME(f.entrada)<=?"; $types.='s'; $params[]="$h2:00"; }

if ($excluirAnulados) {
    $sql .= " AND (f.observacion IS NULL OR f.observacion <> ?)";
    $types .= 's';
    $params[] = 'Anulado / no computable';
}

$sql .= " ORDER BY COALESCE(f.entrada, CONCAT(f.fecha,' 00:00:00')) DESC";

$st = $cn->prepare($sql);
if ($types!=='') $st->bind_param($types, ...$params);
$st->execute();
$res = $st->get_result();
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

/* Helpers  */
function fmtFechaEU(?string $dt): string {
    if (!$dt) return '';
    return (new DateTime($dt))->format('d/m/Y');
}
function fmtHora(?string $dt): string {
    return $dt ? (new DateTime($dt))->format('H:i') : '';
}
function totalMinutos(?string $entrada, ?string $salida, ?string $observacion): int {
    $noComputa = ['Anulado / no computable', 'IT (baja médica)', 'Vacaciones', 'Festivo'];
    if (in_array((string)$observacion, $noComputa, true)) return 0;
    if (!$entrada || !$salida) return 0;
    $d1 = new DateTime($entrada);
    $d2 = new DateTime($salida);
    if ($d2 < $d1) return 0;
    $diff = $d1->diff($d2);
    return ($diff->days * 24 + $diff->h) * 60 + $diff->i;
}
function fmtHMfromMinutes(int $mins): string {
    $h = intdiv($mins, 60);
    $m = $mins % 60;
    return $h . ':' . str_pad((string)$m, 2, '0', STR_PAD_LEFT);
}

/*  Totales */
$totalMin = 0;
foreach ($rows as $r) {
    $totalMin += totalMinutos($r['entrada'] ?? null, $r['salida'] ?? null, $r['observacion'] ?? null);
}
$periodoTxt = ($d1 ? DateTime::createFromFormat('Y-m-d', $d1)->format('d/m/Y') : '—')
    . ' - ' .
    ($d2 ? DateTime::createFromFormat('Y-m-d', $d2)->format('d/m/Y') : '—');

/* Render HTML a buffer */
ob_start();
?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <title>Informe de fichajes</title>
        <style>
            body{font-family: DejaVu Sans, Arial, sans-serif;font-size:12px;margin:24px;color:#111;}
            table{width:100%;border-collapse:collapse;margin-top:10px;}
            th,td{border:1px solid #ddd;padding:6px 8px;}
            th{background:#f6f8fb;font-weight:bold;text-align:left;}
            tfoot td{font-weight:bold;background:#fafafa;}
            h1{text-align:center;margin-bottom:6px;}
            .sub{text-align:center;margin-bottom:14px;}

            /* Firma única */
            .firma-trabajador{
                width:100%;
                margin-top:50px;
                display:flex;
                justify-content:flex-end;
            }
            .firma-box{
                text-align:center;
                width:220px;
                padding-top:40px;
            }
            .firma-linea{
                border-top:1px solid #000;
                width:100%;
                margin-bottom:5px;
            }
        </style>
    </head>
    <body>

    <h1>Informe de fichajes</h1>

    <div class="sub">
        <strong>Empleado:</strong> <?= $empleadoNombre !== '' ? htmlspecialchars($empleadoNombre) : 'Todos' ?><br>
        <strong>Periodo:</strong> <?= $periodoTxt ?><br>
        <?php if ($excluirAnulados): ?>
            <em>Excluyendo “Anulado / no computable”</em>
        <?php endif; ?>
    </div>

    <table>
        <thead>
        <tr>
            <th>Nombre completo</th>
            <th>DNI</th>
            <th>Fecha</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Observación</th>
            <th>Total</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="7">Sin datos para los filtros seleccionados.</td></tr>
        <?php else: foreach($rows as $r):
            $tmin = totalMinutos($r['entrada'] ?? null, $r['salida'] ?? null, $r['observacion'] ?? null);
            ?>
            <tr>
                <td><?= htmlspecialchars($r['nombre_completo']) ?></td>
                <td><?= htmlspecialchars($r['dni']) ?></td>
                <td><?= fmtFechaEU($r['fecha'] ?? $r['entrada']) ?></td>
                <td><?= fmtHora($r['entrada']) ?: '—' ?></td>
                <td><?= fmtHora($r['salida']) ?: '—' ?></td>
                <td><?= htmlspecialchars($r['observacion'] ?? '') ?></td>
                <td><?= $tmin ? fmtHMfromMinutes($tmin) : '—' ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>

        <tfoot>
        <tr>
            <td colspan="6" style="text-align:right;">Suma total de horas</td>
            <td><?= fmtHMfromMinutes($totalMin) ?></td>
        </tr>
        </tfoot>
    </table>

    <!-- Firma única abajo a la derecha -->
    <div style="margin-top:60px; text-align:right; font-size:12px;">
        <div style="margin-bottom:6px;">
            En <span style="display:inline-block; border-bottom:1px solid #000; width:180px; height:16px;"></span>,
            a <?= date('d/m/Y') ?>
        </div>

        <div style="margin-top:26px;">
            Firma del trabajador/a:
            <span style="display:inline-block; border-bottom:1px solid #000; width:200px; height:16px;"></span>
        </div>
    </div>

    </body>
    </html>
<?php
$html = ob_get_clean();

/*  PDF  */
if ($format === 'pdf') {
    require_once __DIR__ . '/vendor/autoload.php';
    $options = new Dompdf\Options();
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');
    $dompdf = new Dompdf\Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream('informe-fichajes.pdf', ['Attachment' => true]);
    exit;
}

echo $html;
