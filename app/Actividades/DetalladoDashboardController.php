<?php
final class DetalladoDashboardController
{
    public function __construct(private PDO $pdo){}
    public function cargar(int $usuarioFiltro,string $mes):array{$repo=new DetalladoDashboardRepository($this->pdo);$historial=$repo->historial($mes,$usuarioFiltro?:null);$extra=$repo->complementos($historial,$mes);return['usuarios'=>$repo->usuariosActivos(),'historial_usuarios'=>$historial,'dias_registrados_por_usuario'=>$extra['dias'],'metas_por_usuario'=>$extra['metas']];}
}
