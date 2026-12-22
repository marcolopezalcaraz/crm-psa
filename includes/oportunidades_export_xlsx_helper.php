<?php
/**
 * Exportación XLSX del seguimiento de propuestas (estructura Seguimiento_Propuestas_RBPY_v2.xlsx).
 */

/** Etapa CRM → estado del Excel original. */
function oportunidades_estado_excel_desde_etapa(string $etapa): string
{
    $map = [
        'Cerrado Perdido' => 'Perdida',
        'Cerrado Ganado' => 'Ganada',
        'Negociación' => 'En Proceso',
        'Propuesta' => 'Pendiente',
    ];
    return $map[$etapa] ?? 'Pendiente';
}

function oportunidades_formatear_fecha_excel(?string $fecha): string
{
    if ($fecha === null || trim($fecha) === '') {
        return '';
    }
    $ts = strtotime($fecha);
    return $ts ? date('d/m/Y', $ts) : '';
}

function oportunidades_propuestas_dias_en_proceso(array $row): int
{
    $base = $row['fecha_envio_propuesta'] ?? null;
    if (empty($base) && !empty($row['created_at'])) {
        $base = date('Y-m-d', strtotime((string) $row['created_at']));
    }
    if (empty($base)) {
        return 0;
    }
    $ts = strtotime((string) $base);
    return $ts ? max(0, (int) floor((time() - $ts) / 86400)) : 0;
}

/**
 * @return list<array<string,mixed>>
 */
function oportunidades_propuestas_fetch_export_rows(PDO $pdo): array
{
    $where = oportunidades_propuestas_sql_where_base();
    $sql = "
        SELECT o.*,
               cp.nombre AS prospecto_nombre,
               cp.empresa AS prospecto_empresa,
               c.nombre AS cliente_nombre,
               u.name AS responsable_nombre,
               (SELECT cc.nombre FROM contactos_cliente cc
                WHERE cc.cliente_id = COALESCE(o.cliente_id, o.cliente_potencial_id)
                  AND cc.tipo_entidad = IF(o.cliente_id IS NOT NULL, 'cliente', 'prospecto')
                ORDER BY cc.id ASC LIMIT 1) AS contacto_nombre,
               (SELECT cc.email FROM contactos_cliente cc
                WHERE cc.cliente_id = COALESCE(o.cliente_id, o.cliente_potencial_id)
                  AND cc.tipo_entidad = IF(o.cliente_id IS NOT NULL, 'cliente', 'prospecto')
                  AND cc.email IS NOT NULL AND TRIM(cc.email) <> ''
                ORDER BY cc.id ASC LIMIT 1) AS contacto_email,
               (SELECT cc.telefono FROM contactos_cliente cc
                WHERE cc.cliente_id = COALESCE(o.cliente_id, o.cliente_potencial_id)
                  AND cc.tipo_entidad = IF(o.cliente_id IS NOT NULL, 'cliente', 'prospecto')
                  AND cc.telefono IS NOT NULL AND TRIM(cc.telefono) <> ''
                ORDER BY cc.id ASC LIMIT 1) AS contacto_telefono
        FROM oportunidades o
        LEFT JOIN clientes_potenciales cp ON o.cliente_potencial_id = cp.id
        LEFT JOIN clientes c ON o.cliente_id = c.id
        LEFT JOIN users u ON o.responsable_id = u.id
        WHERE {$where}
        ORDER BY
            CASE WHEN o.numero_propuesta IS NULL THEN 1 ELSE 0 END,
            o.numero_propuesta ASC,
            o.id ASC
    ";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function oportunidades_propuestas_nombre_cliente_export(array $row): string
{
    if (!empty($row['cliente_nombre'])) {
        return (string) $row['cliente_nombre'];
    }
    if (!empty($row['prospecto_empresa'])) {
        return (string) $row['prospecto_empresa'];
    }
    return (string) ($row['prospecto_nombre'] ?? '');
}

/**
 * @param list<array<string,mixed>> $rows
 * @return array{Propuestas:list<list<mixed>>,Resumen:list<list<mixed>>,Referencias:list<list<mixed>>}
 */
function oportunidades_propuestas_build_excel_sheets(array $rows, float $tipo_cambio_display): array
{
    $fechaHoy = date('d/m/Y');
    $tcTxt = number_format($tipo_cambio_display, 0, ',', '.');

    $propRows = [];
    $propRows[] = ['SEGUIMIENTO DE PROPUESTAS COMERCIALES', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Cotización USD/PYG:', $tcTxt];
    $propRows[] = ['Actualizado al: ' . $fechaHoy, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '↻ Actualizar TC aquí', ''];
    $propRows[] = [
        'N°', 'Cliente', 'Nombre del Contacto', 'Correo Electrónico', 'Teléfono', 'Responsable RBPY',
        'Fecha de Envío', 'Servicio Presupuestado', 'Moneda', 'Importe Presupuestado', 'Importe en PYG',
        'Estado de la Propuesta', 'Fecha Estimada Cierre', 'Fecha Cierre Real', 'Motivo Pérdida/Observación',
        'Seguimiento / Próx. Acción', 'Días en Proceso',
    ];

    $totales = [
        'Pendiente' => ['cant' => 0, 'pyg_nat' => 0.0, 'usd' => 0.0, 'pyg_usd' => 0.0, 'pyg_eq' => 0.0],
        'En Proceso' => ['cant' => 0, 'pyg_nat' => 0.0, 'usd' => 0.0, 'pyg_usd' => 0.0, 'pyg_eq' => 0.0],
        'Ganada' => ['cant' => 0, 'pyg_nat' => 0.0, 'usd' => 0.0, 'pyg_usd' => 0.0, 'pyg_eq' => 0.0],
        'Perdida' => ['cant' => 0, 'pyg_nat' => 0.0, 'usd' => 0.0, 'pyg_usd' => 0.0, 'pyg_eq' => 0.0],
        'Vencida' => ['cant' => 0, 'pyg_nat' => 0.0, 'usd' => 0.0, 'pyg_usd' => 0.0, 'pyg_eq' => 0.0],
    ];

    foreach ($rows as $row) {
        $moneda = strtoupper((string) ($row['moneda'] ?? 'PYG'));
        $origen = (float) ($row['valor_moneda_origen'] ?? $row['valor_propuesto'] ?? 0);
        $pyg = (float) ($row['valor_propuesto'] ?? 0);
        $estado = oportunidades_estado_excel_desde_etapa((string) ($row['etapa'] ?? 'Propuesta'));
        if (!isset($totales[$estado])) {
            $estado = 'Pendiente';
        }

        $totales[$estado]['cant']++;
        $totales[$estado]['pyg_eq'] += $pyg;
        if ($moneda === 'USD') {
            $totales[$estado]['usd'] += $origen;
            $totales[$estado]['pyg_usd'] += $pyg;
        } else {
            $totales[$estado]['pyg_nat'] += $origen > 0 ? $origen : $pyg;
        }

        $importePres = $moneda === 'USD'
            ? number_format($origen, 0, ',', '.')
            : number_format($origen > 0 ? $origen : $pyg, 0, ',', '.');
        $importePyg = number_format($pyg, 0, ',', '.') . ' Gs.';
        $seguimiento = trim((string) ($row['recomendacion'] ?? ''));
        if ($seguimiento === '') {
            $seguimiento = trim((string) ($row['resumen'] ?? ''));
        }

        $propRows[] = [
            (int) ($row['numero_propuesta'] ?? 0),
            oportunidades_propuestas_nombre_cliente_export($row),
            (string) ($row['contacto_nombre'] ?? ''),
            (string) ($row['contacto_email'] ?? ''),
            (string) ($row['contacto_telefono'] ?? ''),
            (string) ($row['responsable_nombre'] ?? ''),
            oportunidades_formatear_fecha_excel($row['fecha_envio_propuesta'] ?? null),
            (string) ($row['descripcion'] ?? $row['titulo'] ?? ''),
            $moneda,
            $importePres,
            $importePyg,
            $estado,
            oportunidades_formatear_fecha_excel($row['fecha_cierre_estimada'] ?? null),
            oportunidades_formatear_fecha_excel($row['fecha_cierre_real'] ?? null),
            (string) ($row['motivo_perdida'] ?? ''),
            $seguimiento,
            oportunidades_propuestas_dias_en_proceso($row) . ' días',
        ];
    }

    $totalPygNat = 0.0;
    $totalUsd = 0.0;
    $totalPygUsd = 0.0;
    $totalPygEq = 0.0;
    $totalCant = 0;
    foreach ($totales as $t) {
        $totalPygNat += $t['pyg_nat'];
        $totalUsd += $t['usd'];
        $totalPygUsd += $t['pyg_usd'];
        $totalPygEq += $t['pyg_eq'];
        $totalCant += $t['cant'];
    }

    $resumenRows = [
        ['RESUMEN EJECUTIVO - PROPUESTAS'],
        [],
        ['Estado', 'Cantidad', 'Total Gs. Nativos', '% del Total (PYG)', 'Total en USD', 'Total en PYG', 'Total PYG (equiv.)'],
    ];

    foreach (['Pendiente', 'En Proceso', 'Ganada', 'Perdida', 'Vencida'] as $est) {
        $t = $totales[$est];
        $pct = $totalPygEq > 0 ? round(($t['pyg_eq'] / $totalPygEq) * 100, 1) : 0;
        $resumenRows[] = [
            $est,
            $t['cant'],
            number_format($t['pyg_nat'], 0, ',', '.') . ' Gs.',
            $pct . '%',
            number_format($t['usd'], 0, ',', '.'),
            number_format($t['pyg_usd'], 0, ',', '.') . ' Gs.',
            number_format($t['pyg_eq'], 0, ',', '.') . ' Gs.',
        ];
    }

    $resumenRows[] = [
        'TOTAL',
        $totalCant,
        number_format($totalPygNat, 0, ',', '.') . ' Gs.',
        '100%',
        number_format($totalUsd, 0, ',', '.'),
        number_format($totalPygUsd, 0, ',', '.') . ' Gs.',
        number_format($totalPygEq, 0, ',', '.') . ' Gs.',
    ];
    $resumenRows[] = [];
    $resumenRows[] = ['Tipo de cambio aplicado: ver celda P1 de hoja "Propuestas" (actualmente ' . $tcTxt . ' Gs./USD)'];

    $refRows = [
        ['Responsables RBPY', '', '', 'Leyenda de Estados'],
        ['Juan Pérez', '', '', 'Pendiente', 'Propuesta enviada, sin respuesta aún'],
        ['Ana Martínez', '', '', 'En Proceso', 'Negociación activa'],
        ['Luis Torres', '', '', 'Ganada', 'Propuesta aceptada'],
        ['Carlos López', '', '', 'Perdida', 'Propuesta rechazada'],
        ['María Rodríguez', '', '', 'Vencida', 'Propuesta expirada sin respuesta'],
    ];

    return [
        'Propuestas' => $propRows,
        'Resumen' => $resumenRows,
        'Referencias' => $refRows,
    ];
}

function oportunidades_xlsx_col_letter(int $index): string
{
    $index++;
    $letter = '';
    while ($index > 0) {
        $mod = ($index - 1) % 26;
        $letter = chr(65 + $mod) . $letter;
        $index = (int) floor(($index - 1) / 26);
    }
    return $letter;
}

final class PropuestasXlsxDate
{
    public string $value;
    public function __construct(string $value) { $this->value=$value; }
}

class PropuestasSimpleXlsx
{
    /** @var list<string> */
    private array $sharedStrings = [];
    /** @var array<string,int> */
    private array $sharedIndex = [];
    /** @var list<array{name:string,xml:string}> */
    private array $sheets = [];

    private function sharedStringIndex(string $value): int
    {
        if (!isset($this->sharedIndex[$value])) {
            $this->sharedIndex[$value] = count($this->sharedStrings);
            $this->sharedStrings[] = $value;
        }
        return $this->sharedIndex[$value];
    }

    /**
     * @param list<list<mixed>> $rows
     */
    public function addSheet(string $name, array $rows): void
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach ($rows as $rIdx => $row) {
            $r = $rIdx + 1;
            $xml .= '<row r="' . $r . '">';
            foreach ($row as $cIdx => $val) {
                if ($val === null || $val === '') {
                    continue;
                }
                $ref = oportunidades_xlsx_col_letter($cIdx) . $r;
                if ($val instanceof PropuestasXlsxDate) {
                    $ts = strtotime($val->value . ' 00:00:00 UTC');
                    $serial = $ts === false ? 0 : ($ts / 86400) + 25569;
                    $xml .= '<c r="' . $ref . '" s="1"><v>' . $serial . '</v></c>';
                } elseif (is_int($val) || is_float($val)) {
                    $xml .= '<c r="' . $ref . '"><v>' . htmlspecialchars((string) $val, ENT_XML1) . '</v></c>';
                } else {
                    $idx = $this->sharedStringIndex((string) $val);
                    $xml .= '<c r="' . $ref . '" t="s"><v>' . $idx . '</v></c>';
                }
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData></worksheet>';
        $this->sheets[] = ['name' => $name, 'xml' => $xml];
    }

    public function download(string $filename): void
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('La extensión ZipArchive no está disponible en el servidor.');
        }

        $tmp = tempnam(sys_get_temp_dir(), 'rbpy_xlsx_');
        if ($tmp === false) {
            throw new RuntimeException('No se pudo crear archivo temporal.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmp);
            throw new RuntimeException('No se pudo crear el archivo Excel.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->relsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/sharedStrings.xml', $this->sharedStringsXml());

        foreach ($this->sheets as $i => $sheet) {
            $zip->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', $sheet['xml']);
        }

        $zip->close();

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $filename) . '"');
        header('Cache-Control: max-age=0');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    private function contentTypesXml(): string
    {
        $overrides = '';
        foreach ($this->sheets as $i => $sheet) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . ($i + 1) . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . $overrides
            . '</Types>';
    }

    private function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function workbookRelsXml(): string
    {
        $rels = '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $rels .= '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
        foreach ($this->sheets as $i => $sheet) {
            $rels .= '<Relationship Id="rId' . ($i + 3) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . ($i + 1) . '.xml"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $rels . '</Relationships>';
    }

    private function workbookXml(): string
    {
        $sheetsXml = '';
        foreach ($this->sheets as $i => $sheet) {
            $name = htmlspecialchars($sheet['name'], ENT_XML1);
            $sheetsXml .= '<sheet name="' . $name . '" sheetId="' . ($i + 1) . '" r:id="rId' . ($i + 3) . '"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetsXml . '</sheets></workbook>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            . '<borders count="1"><border/></borders>'
            . '<cellStyleXfs count="1"><xf/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/><xf numFmtId="14" fontId="0" fillId="0" borderId="0" applyNumberFormat="1"/></cellXfs>'
            . '</styleSheet>';
    }

    private function sharedStringsXml(): string
    {
        $count = count($this->sharedStrings);
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $count . '" uniqueCount="' . $count . '">';
        foreach ($this->sharedStrings as $s) {
            $xml .= '<si><t>' . htmlspecialchars($s, ENT_XML1) . '</t></si>';
        }
        return $xml . '</sst>';
    }
}

function oportunidades_propuestas_exportar_xlsx(PDO $pdo): void
{
    $rows = oportunidades_propuestas_fetch_export_rows($pdo);
    $cotizacion = oportunidades_propuestas_cotizacion_usd_dia($pdo);
    $tc = (float) ($cotizacion['valor'] ?? oportunidades_propuestas_get_tc($pdo));
    $sheets = oportunidades_propuestas_build_excel_sheets($rows, $tc);

    $xlsx = new PropuestasSimpleXlsx();
    foreach ($sheets as $name => $data) {
        $xlsx->addSheet($name, $data);
    }

    $filename = 'Seguimiento_Propuestas_RBPY_' . date('Y-m-d') . '.xlsx';
    $xlsx->download($filename);
}
