<?php

final class OportunidadController
{
    private OportunidadService $service;
    private OportunidadRepository $repository;

    public function __construct(OportunidadService $service, OportunidadRepository $repository)
    {
        $this->service = $service;
        $this->repository = $repository;
    }

    public function crear(array $post, array $files, int $usuarioId): int
    {
        return $this->service->crearDesdeFormulario($post, $files, $usuarioId);
    }

    public function actualizar(int $id, array $post, array $files, int $usuarioId): void
    {
        $this->service->actualizarDesdeFormulario($id, $post, $files, $usuarioId);
    }

    public function datosAlta(): array
    {
        return $this->repository->catalogos();
    }

    public function datosEdicion(int $id, PDO $pdo,?int $scope=null): array
    {
        $oportunidad = $this->repository->buscarPorId($id,$scope);
        if (!$oportunidad) throw new InvalidArgumentException('Oportunidad no encontrada.');
        oportunidades_envios_ensure_table($pdo);
        return array_merge($this->repository->catalogos(true), [
            'oportunidad' => $oportunidad,
            'servicios_existentes' => $this->repository->servicios($id),
            'documentos' => $this->repository->documentos($id),
            'envios_email' => $this->repository->envios($id),
            'email_sugerido' => oportunidades_envio_documento_email_para_por_defecto(),
            'cc_sugerido_contactos' => oportunidades_envio_cc_contactos_sugerido($pdo, $oportunidad['cliente_id'] ?? null, $oportunidad['cliente_potencial_id'] ?? null),
        ]);
    }

    public function datosDashboard(?int $scope=null): array
    {
        $oportunidades = $this->repository->listadoDashboard($scope);
        $porVencer = $this->repository->porVencerDashboard($scope);
        [$oportunidades, $porVencer] = $this->agregarCc([$oportunidades, $porVencer]);
        return array_merge($this->repository->metricasDashboard($scope), [
            'pipeline_ventas' => $this->repository->pipelineDashboard($scope),
            'oportunidades_por_fuente' => $this->repository->fuentesDashboard($scope),
            'oportunidades_por_responsable' => $this->repository->responsablesDashboard($scope),
            'oportunidades' => $oportunidades,
            'oportunidades_por_vencer' => $porVencer,
            'email_para_envio_doc_oportunidad' => oportunidades_envio_documento_email_para_por_defecto(),
        ]);
    }

    private function agregarCc(array $grupos): array
    {
        $clientes = [];
        $prospectos = [];
        foreach ($grupos as $filas) foreach ($filas as $fila) {
            if (!empty($fila['cliente_id'])) $clientes[] = (int) $fila['cliente_id'];
            if (!empty($fila['cliente_potencial_id'])) $prospectos[] = (int) $fila['cliente_potencial_id'];
        }
        $mapa = [];
        $excluir = strtolower(oportunidades_envio_documento_email_para_por_defecto());
        foreach ($this->repository->emailsContactosDashboard($clientes, $prospectos) as $contacto) {
            $email = trim((string) $contacto['email']);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strtolower($email) === $excluir) continue;
            $clave = $contacto['tipo_entidad'] . ':' . (int) $contacto['cliente_id'];
            $mapa[$clave][strtolower($email)] = $email;
        }
        foreach ($grupos as &$filas) foreach ($filas as &$fila) {
            $tipo = !empty($fila['cliente_id']) ? CONTACTOS_ENTIDAD_CLIENTE : CONTACTOS_ENTIDAD_PROSPECTO;
            $id = (int) ($fila['cliente_id'] ?: $fila['cliente_potencial_id']);
            $fila['cc_envio_sugerido'] = implode(', ', array_values($mapa[$tipo . ':' . $id] ?? []));
        }
        unset($filas, $fila);
        return $grupos;
    }

    public function datosPropuestas(PDO $pdo,bool $historicas,bool $soloAdjunto,?int $scope=null): array
    {
        $k=$this->repository->kpiPropuestas($historicas,$scope);
        $total=(int)($k['total']??0);$equiv=(float)($k['equivalente_pyg_total']??0);
        $ganadas=(int)($k['ganadas_mes_cant']??0);$perdidas=(int)($k['perdidas_mes_cant']??0);$cerradas=$ganadas+$perdidas;
        [$porVencer,$oportunidades]=$this->agregarCc([$this->repository->listadoPropuestas($historicas,false,true,$scope),$this->repository->listadoPropuestas($historicas,$soloAdjunto,false,$scope)]);
        return ['solo_con_adjunto'=>$soloAdjunto,'ver_historicas'=>$historicas,'kpi'=>$k,
            'total_propuesta'=>$total,'equivalente_pyg_total'=>$equiv,'total_pyg'=>(float)($k['total_pyg']??0),'total_usd'=>(float)($k['total_usd']??0),
            'vol_usd_en_pyg'=>(float)($k['vol_usd_en_pyg']??0),'cantidad_pyg'=>(int)($k['cantidad_pyg']??0),'cantidad_usd'=>(int)($k['cantidad_usd']??0),
            'en_etapa_propuesta'=>(int)($k['en_etapa_propuesta']??0),'con_adjunto'=>(int)($k['con_adjunto']??0),'sin_adjunto'=>(int)($k['sin_adjunto']??0),
            'por_vencer_7d'=>(int)($k['por_vencer_7d']??0),'sin_seguimiento'=>(int)($k['sin_seguimiento']??0),'perdidas_mes_cant'=>$perdidas,
            'perdidas_mes_monto'=>(float)($k['perdidas_mes_monto']??0),'ganadas_mes_cant'=>$ganadas,'ganadas_mes_monto'=>(float)($k['ganadas_mes_monto']??0),
            'cerradas_mes'=>$cerradas,
            'antiguedad_promedio'=>isset($k['antiguedad_promedio_dias'])?round((float)$k['antiguedad_promedio_dias']):0,
            'pct_monto_usd'=>$equiv>0?round(((float)($k['vol_usd_en_pyg']??0)/$equiv)*100,1):0,
            'pct_monto_pyg'=>$equiv>0?round(100-(((float)($k['vol_usd_en_pyg']??0)/$equiv)*100),1):0,
            'tasa_conversion_mes'=>$cerradas>0?round(($ganadas/$cerradas)*100):null,
            'cotizacion_usd_dia'=>oportunidades_propuestas_cotizacion_usd_dia($pdo),
            'propuestas_por_vencer'=>$porVencer,'oportunidades'=>$oportunidades,
            'email_para_envio_doc_oportunidad'=>oportunidades_envio_documento_email_para_por_defecto()];
    }

    public function resumenConversion(int $id,?int $scope=null): array
    {
        $datos=$this->repository->resumenConversion($id,$scope);if(!$datos)throw new InvalidArgumentException('La oportunidad no está vinculada a un prospecto.');
        $datos['convertible']=$datos['etapa']==='Cerrado Ganado'&&$datos['prospecto_estado']!=='Convertido'&&!$datos['cliente_duplicado'];
        return $datos;
    }
}
