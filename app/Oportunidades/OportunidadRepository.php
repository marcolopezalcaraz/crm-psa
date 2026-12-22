<?php

final class OportunidadRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function buscarPorId(int $id, ?int $scope = null): ?array
    {
        $stmt = $this->pdo->prepare("SELECT o.*, cp.nombre prospecto_nombre, cp.empresa prospecto_empresa,
            c.nombre cliente_nombre, u.name responsable_nombre FROM oportunidades o
            LEFT JOIN clientes_potenciales cp ON cp.id=o.cliente_potencial_id
            LEFT JOIN clientes c ON c.id=o.cliente_id LEFT JOIN users u ON u.id=o.responsable_id WHERE o.id=?".($scope!==null?' AND o.responsable_id=?':''));
        $params=[$id];if($scope!==null)$params[]=$scope;$stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function crear(array $d): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO oportunidades (cliente_potencial_id,cliente_id,titulo,descripcion,valor_propuesto,moneda,tipo_cambio_usd_pyg,valor_moneda_origen,horas_presupuestadas,etapa,probabilidad,fecha_cierre_estimada,fecha_envio_propuesta,fecha_cierre_real,motivo_perdida,numero_propuesta,responsable_id,fuente_oportunidad,prioridad,notas,resumen,recomendacion,fecha_proximo_contacto,estado_seguimiento) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute($this->parametros($d));
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $stmt = $this->pdo->prepare('UPDATE oportunidades SET cliente_potencial_id=?,cliente_id=?,titulo=?,descripcion=?,valor_propuesto=?,moneda=?,tipo_cambio_usd_pyg=?,valor_moneda_origen=?,horas_presupuestadas=?,etapa=?,probabilidad=?,fecha_cierre_estimada=?,fecha_envio_propuesta=?,fecha_cierre_real=?,motivo_perdida=?,numero_propuesta=?,responsable_id=?,fuente_oportunidad=?,prioridad=?,notas=?,resumen=?,recomendacion=?,fecha_proximo_contacto=?,estado_seguimiento=?,updated_at=NOW() WHERE id=?');
        $p = $this->parametros($d); $p[] = $id; $stmt->execute($p);
    }

    public function reemplazarServicios(int $id, array $servicios): void
    {
        $this->pdo->prepare('DELETE FROM oportunidades_servicios WHERE oportunidad_id=?')->execute([$id]);
        $stmt = $this->pdo->prepare('INSERT INTO oportunidades_servicios (oportunidad_id,servicio_id) VALUES (?,?)');
        foreach ($servicios as $servicio) $stmt->execute([$id, $servicio]);
    }

    public function agregarDocumento(int $id, array $archivo, string $tipo, string $descripcion, int $usuario): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO documentos_oportunidades (oportunidad_id,nombre_archivo,nombre_original,tipo_documento,descripcion,ruta_archivo,tamano_archivo,tipo_mime,subido_por,fecha_subida) VALUES (?,?,?,?,?,?,?,?,?,NOW())');
        $stmt->execute([$id,$archivo['nombre_archivo'],$archivo['nombre_original'],$tipo,$descripcion,$archivo['ruta_archivo'],$archivo['tamano_archivo'],$archivo['tipo_mime'],$usuario]);
    }

    public function servicios(int $id): array
    {
        $stmt=$this->pdo->prepare('SELECT os.servicio_id,s.nombre servicio_nombre,c.nombre categoria_nombre,c.id categoria_id FROM oportunidades_servicios os JOIN servicios s ON s.id=os.servicio_id JOIN categoria c ON c.id=s.categoria_id WHERE os.oportunidad_id=? ORDER BY c.nombre,s.nombre');
        $stmt->execute([$id]); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function documentos(int $id): array
    {
        $stmt=$this->pdo->prepare('SELECT d.*,u.name subido_por_nombre FROM documentos_oportunidades d LEFT JOIN users u ON u.id=d.subido_por WHERE d.oportunidad_id=? ORDER BY d.fecha_subida DESC');
        $stmt->execute([$id]); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function documentoPorId(int $id): ?array
    {
        $stmt=$this->pdo->prepare('SELECT d.*,o.titulo oportunidad_titulo,o.numero_propuesta FROM documentos_oportunidades d JOIN oportunidades o ON o.id=d.oportunidad_id WHERE d.id=?');
        $stmt->execute([$id]); return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function eliminarDocumento(int $id): void
    {
        $stmt=$this->pdo->prepare('DELETE FROM documentos_oportunidades WHERE id=?'); $stmt->execute([$id]);
        if ($stmt->rowCount() !== 1) throw new RuntimeException('No se pudo eliminar el documento.');
    }

    public function eliminarOportunidad(int $id): void
    {
        $this->pdo->prepare('DELETE FROM oportunidades_servicios WHERE oportunidad_id=?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM oportunidades_historial WHERE oportunidad_id=?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM oportunidades_envios_email WHERE oportunidad_id=?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM documentos_oportunidades WHERE oportunidad_id=?')->execute([$id]);
        $stmt=$this->pdo->prepare('DELETE FROM oportunidades WHERE id=?'); $stmt->execute([$id]);
        if ($stmt->rowCount() !== 1) throw new RuntimeException('No se pudo eliminar la oportunidad.');
    }

    public function envios(int $id): array
    {
        $stmt=$this->pdo->prepare('SELECT e.*,u.name enviado_por_nombre FROM oportunidades_envios_email e LEFT JOIN users u ON u.id=e.enviado_por WHERE e.oportunidad_id=? ORDER BY e.enviado_en DESC');
        $stmt->execute([$id]); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function catalogos(bool $edicion=false): array
    {
        $clientes=$this->pdo->query("SELECT id,nombre FROM clientes WHERE estado='Activo' ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
        $prospectosSql=$edicion ? "SELECT id,nombre,empresa,estado,probabilidad_conversion,prioridad,etapa_venta FROM clientes_potenciales WHERE estado NOT IN ('Convertido','Descartado') ORDER BY nombre" : "SELECT id,nombre,estado,probabilidad_conversion,prioridad,etapa_venta,responsable_id,valor_estimado FROM clientes_potenciales WHERE estado IN ('Contactado','Calificado') ORDER BY nombre";
        $usuarios=$this->pdo->query("SELECT id,name,email FROM users WHERE rol IN ('admin','agente') ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
        return ['clientes'=>$clientes,'prospectos'=>$this->pdo->query($prospectosSql)->fetchAll(PDO::FETCH_ASSOC),'usuarios'=>$usuarios];
    }

    public function metricasDashboard(?int $scope=null): array
    {
        $fila = $this->pdo->query("SELECT COUNT(*) total,
            SUM(etapa NOT IN ('Cerrado Ganado','Cerrado Perdido') AND estado_seguimiento='Activa') abiertas,
            SUM(etapa='Cerrado Ganado') ganadas, SUM(etapa='Cerrado Perdido') perdidas,
            COALESCE(SUM(CASE WHEN etapa<>'Cerrado Perdido' AND estado_seguimiento<>'Histórica' THEN valor_propuesto ELSE 0 END),0) valor_total
            FROM oportunidades".($scope!==null?' WHERE responsable_id='.(int)$scope:''))->fetch(PDO::FETCH_ASSOC);
        $total = (int) ($fila['total'] ?? 0);
        $valor = (float) ($fila['valor_total'] ?? 0);
        return ['total_oportunidades'=>$total,'oportunidades_abiertas'=>(int)$fila['abiertas'],
            'oportunidades_ganadas'=>(int)$fila['ganadas'],'oportunidades_perdidas'=>(int)$fila['perdidas'],
            'valor_total'=>$valor,'tasa_conversion'=>$total>0?round(((int)$fila['ganadas']/$total)*100,1):0,
            'valor_promedio'=>$total>0?round($valor/$total,0):0];
    }

    public function pipelineDashboard(?int $scope=null): array
    {
        return $this->consultar("SELECT etapa,COUNT(*) cantidad,SUM(valor_propuesto) valor_total FROM oportunidades
            WHERE etapa<>'Cerrado Perdido' AND estado_seguimiento<>'Histórica'".($scope!==null?' AND responsable_id='.(int)$scope:'')." GROUP BY etapa ORDER BY
            CASE etapa WHEN 'Prospección' THEN 1 WHEN 'Calificación' THEN 2 WHEN 'Propuesta' THEN 3
            WHEN 'Negociación' THEN 4 WHEN 'Cierre' THEN 5 WHEN 'Cerrado Ganado' THEN 6 ELSE 7 END");
    }

    public function fuentesDashboard(?int $scope=null): array
    {
        return $this->consultar("SELECT fuente_oportunidad,COUNT(*) cantidad,SUM(valor_propuesto) valor_total
            FROM oportunidades WHERE etapa<>'Cerrado Perdido' AND estado_seguimiento<>'Histórica'".($scope!==null?' AND responsable_id='.(int)$scope:'')."
            GROUP BY fuente_oportunidad ORDER BY cantidad DESC");
    }

    public function responsablesDashboard(?int $scope=null): array
    {
        return $this->consultar("SELECT u.name responsable,COUNT(*) cantidad,SUM(o.valor_propuesto) valor_total,
            SUM(o.etapa='Cerrado Ganado') ganadas FROM oportunidades o LEFT JOIN users u ON u.id=o.responsable_id
            WHERE o.etapa<>'Cerrado Perdido' AND o.estado_seguimiento<>'Histórica'".($scope!==null?' AND o.responsable_id='.(int)$scope:'')."
            GROUP BY o.responsable_id,u.name ORDER BY cantidad DESC");
    }

    public function listadoDashboard(?int $scope=null): array
    {
        return $this->consultar($this->sqlListadoDashboard() . ($scope!==null?' WHERE o.responsable_id='.(int)$scope:'') . ' ORDER BY o.created_at DESC');
    }

    public function porVencerDashboard(?int $scope=null): array
    {
        return $this->consultar($this->sqlListadoDashboard(',DATEDIFF(o.fecha_cierre_estimada,CURDATE()) dias_restantes') . "
            WHERE o.fecha_cierre_estimada IS NOT NULL AND o.fecha_cierre_estimada BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)
            ".($scope!==null?' AND o.responsable_id='.(int)$scope:'')."
            AND o.etapa NOT IN ('Cerrado Ganado','Cerrado Perdido') AND o.estado_seguimiento='Activa' ORDER BY o.fecha_cierre_estimada");
    }

    public function emailsContactosDashboard(array $clientes, array $prospectos): array
    {
        $condiciones = [];
        $params = [];
        foreach ([CONTACTOS_ENTIDAD_CLIENTE => $clientes, CONTACTOS_ENTIDAD_PROSPECTO => $prospectos] as $tipo => $ids) {
            $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
            if (!$ids) continue;
            $condiciones[] = '(tipo_entidad=? AND cliente_id IN (' . implode(',', array_fill(0, count($ids), '?')) . '))';
            $params[] = $tipo;
            array_push($params, ...$ids);
        }
        if (!$condiciones) return [];
        $stmt = $this->pdo->prepare('SELECT cliente_id,tipo_entidad,email FROM contactos_cliente WHERE (' . implode(' OR ', $condiciones) . ") AND email IS NOT NULL AND TRIM(email)<>'' ORDER BY nombre,id");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function kpiPropuestas(bool $historicas,?int $scope=null): array
    {
        $where=oportunidades_propuestas_sql_where_base($historicas);
        return $this->pdo->query("SELECT COUNT(*) total,SUM(COALESCE(o.valor_propuesto,0)) equivalente_pyg_total,
            SUM(CASE WHEN COALESCE(o.moneda,'PYG')='PYG' THEN COALESCE(o.valor_moneda_origen,o.valor_propuesto,0) ELSE 0 END) total_pyg,
            SUM(CASE WHEN o.moneda='USD' THEN COALESCE(o.valor_moneda_origen,0) ELSE 0 END) total_usd,
            SUM(CASE WHEN o.moneda='USD' THEN COALESCE(o.valor_propuesto,0) ELSE 0 END) vol_usd_en_pyg,
            SUM(COALESCE(o.moneda,'PYG')='PYG') cantidad_pyg,SUM(o.moneda='USD') cantidad_usd,SUM(o.etapa='Propuesta') en_etapa_propuesta,
            SUM(EXISTS(SELECT 1 FROM documentos_oportunidades d WHERE d.oportunidad_id=o.id AND d.tipo_documento='propuesta')) con_adjunto,
            SUM(NOT EXISTS(SELECT 1 FROM documentos_oportunidades d WHERE d.oportunidad_id=o.id AND d.tipo_documento='propuesta')) sin_adjunto,
            SUM(o.fecha_cierre_estimada BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY) AND o.etapa NOT IN ('Cerrado Ganado','Cerrado Perdido')) por_vencer_7d,
            SUM(o.fecha_proximo_contacto IS NULL OR o.fecha_proximo_contacto<CURDATE()) sin_seguimiento,
            SUM(o.etapa='Cerrado Perdido' AND DATE(COALESCE(o.fecha_cierre_real,o.updated_at))>=DATE_FORMAT(CURDATE(),'%Y-%m-01')) perdidas_mes_cant,
            SUM(CASE WHEN o.etapa='Cerrado Perdido' AND DATE(COALESCE(o.fecha_cierre_real,o.updated_at))>=DATE_FORMAT(CURDATE(),'%Y-%m-01') THEN COALESCE(o.valor_propuesto,0) ELSE 0 END) perdidas_mes_monto,
            SUM(o.etapa='Cerrado Ganado' AND DATE(COALESCE(o.fecha_cierre_real,o.updated_at))>=DATE_FORMAT(CURDATE(),'%Y-%m-01')) ganadas_mes_cant,
            SUM(CASE WHEN o.etapa='Cerrado Ganado' AND DATE(COALESCE(o.fecha_cierre_real,o.updated_at))>=DATE_FORMAT(CURDATE(),'%Y-%m-01') THEN COALESCE(o.valor_propuesto,0) ELSE 0 END) ganadas_mes_monto,
            AVG(DATEDIFF(CURDATE(),COALESCE(o.fecha_envio_propuesta,DATE(o.created_at)))) antiguedad_promedio_dias
            FROM oportunidades o WHERE {$where}".($scope!==null?' AND o.responsable_id='.(int)$scope:''))->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function listadoPropuestas(bool $historicas,bool $soloAdjunto,bool $porVencer=false,?int $scope=null): array
    {
        $where=oportunidades_propuestas_sql_where_base($historicas);
        $extra=$soloAdjunto?" AND EXISTS(SELECT 1 FROM documentos_oportunidades dx WHERE dx.oportunidad_id=o.id AND dx.tipo_documento='propuesta')":'';
        if($porVencer)$extra.=" AND o.fecha_cierre_estimada BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)";
        if($scope!==null)$extra.=' AND o.responsable_id='.(int)$scope;
        $dias=$porVencer?',DATEDIFF(o.fecha_cierre_estimada,CURDATE()) dias_restantes':'';
        return $this->consultar("SELECT o.*,cp.nombre prospecto_nombre,cp.empresa prospecto_empresa,c.nombre cliente_nombre,u.name responsable_nombre {$dias},
            (SELECT d.id FROM documentos_oportunidades d WHERE d.oportunidad_id=o.id AND d.tipo_documento='propuesta' ORDER BY d.fecha_subida DESC LIMIT 1) propuesta_documento_id,
            (SELECT d.nombre_original FROM documentos_oportunidades d WHERE d.oportunidad_id=o.id AND d.tipo_documento='propuesta' ORDER BY d.fecha_subida DESC LIMIT 1) propuesta_documento_nombre
            FROM oportunidades o LEFT JOIN clientes_potenciales cp ON cp.id=o.cliente_potencial_id LEFT JOIN clientes c ON c.id=o.cliente_id LEFT JOIN users u ON u.id=o.responsable_id
            WHERE {$where} {$extra} ORDER BY CASE WHEN o.numero_propuesta IS NULL THEN 1 ELSE 0 END,o.numero_propuesta,o.".($porVencer?'fecha_cierre_estimada':'id'));
    }

    public function resumenConversion(int $id,?int $scope=null): ?array
    {
        $stmt=$this->pdo->prepare("SELECT o.id,o.titulo,o.etapa,o.valor_propuesto,o.moneda,o.responsable_id,
            cp.id prospecto_id,cp.nombre prospecto_nombre,cp.empresa prospecto_empresa,cp.ruc,cp.email,cp.telefono,cp.direccion,cp.ciudad,cp.estado prospecto_estado,
            u.name responsable_nombre,
            (SELECT COUNT(*) FROM oportunidades_servicios os WHERE os.oportunidad_id=o.id) cantidad_servicios,
            (SELECT GROUP_CONCAT(s.nombre ORDER BY s.nombre SEPARATOR ', ') FROM oportunidades_servicios os JOIN servicios s ON s.id=os.servicio_id WHERE os.oportunidad_id=o.id) servicios_nombres,
            (SELECT COUNT(*) FROM contactos_cliente cc WHERE cc.cliente_id=cp.id AND cc.tipo_entidad='prospecto') cantidad_contactos
            FROM oportunidades o JOIN clientes_potenciales cp ON cp.id=o.cliente_potencial_id LEFT JOIN users u ON u.id=o.responsable_id WHERE o.id=?".($scope!==null?' AND o.responsable_id=?':''));
        $params=[$id];if($scope!==null)$params[]=$scope;$stmt->execute($params);$fila=$stmt->fetch(PDO::FETCH_ASSOC);if(!$fila)return null;
        $normalizado=oportunidades_normalizar_ruc((string)$fila['ruc']);
        $dup=$this->pdo->prepare("SELECT id,nombre FROM clientes WHERE UPPER(REPLACE(REPLACE(REPLACE(REPLACE(TRIM(ruc),'.',''),'-',''),' ',''),'/',''))=? LIMIT 1");$dup->execute([$normalizado]);
        $fila['cliente_duplicado']=$dup->fetch(PDO::FETCH_ASSOC)?:null;return$fila;
    }

    private function sqlListadoDashboard(string $camposExtra = ''): string
    {
        return "SELECT o.*,cp.nombre prospecto_nombre,cp.empresa prospecto_empresa,c.nombre cliente_nombre,u.name responsable_nombre,
            (SELECT d.id FROM documentos_oportunidades d WHERE d.oportunidad_id=o.id ORDER BY d.fecha_subida DESC LIMIT 1) ultimo_documento_id,
            (SELECT d.nombre_original FROM documentos_oportunidades d WHERE d.oportunidad_id=o.id ORDER BY d.fecha_subida DESC LIMIT 1) ultimo_documento_nombre {$camposExtra}
            FROM oportunidades o LEFT JOIN clientes_potenciales cp ON cp.id=o.cliente_potencial_id
            LEFT JOIN clientes c ON c.id=o.cliente_id LEFT JOIN users u ON u.id=o.responsable_id";
    }

    private function consultar(string $sql): array
    {
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    private function parametros(array $d): array
    {
        return [$d['cliente_potencial_id'],$d['cliente_id'],$d['titulo'],$d['descripcion'],$d['valor_propuesto'],$d['moneda'],$d['tipo_cambio_usd_pyg'],$d['valor_moneda_origen'],$d['horas_presupuestadas'],$d['etapa'],$d['probabilidad'],$d['fecha_cierre_estimada'],$d['fecha_envio_propuesta'],$d['fecha_cierre_real'],$d['motivo_perdida'],$d['numero_propuesta'],$d['responsable_id'],$d['fuente_oportunidad'],$d['prioridad'],$d['notas'],$d['resumen'],$d['recomendacion'],$d['fecha_proximo_contacto'],$d['estado_seguimiento']];
    }
}
