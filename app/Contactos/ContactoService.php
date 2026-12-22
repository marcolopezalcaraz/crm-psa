<?php
final class ContactoService
{
    public function __construct(private ContactoRepository $repo) {}
    public function crear(array $post): int { $d=$this->datos($post); $this->validar($d); return $this->repo->crear($d); }
    public function actualizar(int $id,array $post): void { if(!$this->repo->buscar($id)) throw new InvalidArgumentException('El contacto no existe.'); $d=$this->datos($post); $this->validar($d); $this->repo->actualizar($id,$d); }
    public function eliminar(int $id): string { $c=$this->repo->buscar($id); if(!$c) throw new InvalidArgumentException('El contacto no existe.'); $this->repo->eliminar($id); return $c['nombre']; }
    private function datos(array $p): array
    {
        $tipo=($p['tipo_cliente']??'')==='cliente'?'cliente':'prospecto';
        return ['cliente_id'=>(int)($p['cliente_id']??0),'tipo_entidad'=>$tipo,'nombre'=>trim((string)($p['nombre']??'')),'cargo'=>trim((string)($p['cargo']??'')),'email'=>trim((string)($p['email']??'')),'telefono'=>trim((string)($p['telefono']??'')),'canal_preferido'=>trim((string)($p['canal_preferido']??'email')),'notas'=>trim((string)($p['notas']??''))];
    }
    private function validar(array $d): void
    {
        if($d['cliente_id']<1||$d['nombre']==='') throw new InvalidArgumentException('Los campos obligatorios no pueden estar vacíos.');
        if($d['email']!==''&&!filter_var($d['email'],FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('El correo electrónico no es válido.');
        if(!$this->repo->entidadExiste($d['tipo_entidad'],$d['cliente_id'])) throw new InvalidArgumentException('El cliente seleccionado no existe.');
    }
}
