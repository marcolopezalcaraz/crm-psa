<?php

final class OportunidadDocumentoEmailService
{
    private PDO $pdo; private OportunidadRepository $repository;
    public function __construct(PDO $pdo,OportunidadRepository $repository){$this->pdo=$pdo;$this->repository=$repository;}

    public function enviar(array $data,int $usuarioId): int
    {
        $oportunidadId=(int)($data['oportunidad_id']??0);$documentoId=(int)($data['documento_id']??0);
        $para=trim((string)($data['para']??''));$ccRaw=trim((string)($data['cc']??''));$asunto=trim((string)($data['asunto']??''));$cuerpo=trim((string)($data['cuerpo']??''));$adjuntar=(bool)($data['adjuntar']??true);
        if($oportunidadId<1||$documentoId<1)throw new InvalidArgumentException('Datos de oportunidad o documento inválidos.');
        if(!filter_var($para,FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Indique un correo válido en Para.');
        if($asunto==='')throw new InvalidArgumentException('El asunto es obligatorio.');
        oportunidades_envios_ensure_table($this->pdo);
        $doc=$this->repository->documentoPorId($documentoId);
        if(!$doc||(int)$doc['oportunidad_id']!==$oportunidadId)throw new InvalidArgumentException('Documento no encontrado o no pertenece a esta oportunidad.');
        $ruta=documentos_oportunidad_resolver_ruta($doc);$adjuntos=[];
        if($adjuntar){if($ruta===null)throw new RuntimeException('El archivo no está en el servidor. Vuelva a subir el documento.');$adjuntos[]=['path'=>$ruta,'name'=>$doc['nombre_original']];}
        $cc=[];foreach(preg_split('/[,;]/',$ccRaw) as $email){$email=trim($email);if($email!==''&&filter_var($email,FILTER_VALIDATE_EMAIL))$cc[strtolower($email)]=$email;}
        try{
            (new EmailService())->enviarEmailCorporativo(
                $para,
                '',
                $asunto,
                'oportunidades/documento',
                [
                    'mensaje'=>$cuerpo,
                    'oportunidad_id'=>$oportunidadId,
                    'documento_id'=>$documentoId,
                    'documento_nombre'=>(string)$doc['nombre_original'],
                    'adjunto'=>$adjuntar,
                ],
                array_values($cc),
                $adjuntos
            );
            return $this->registrar($doc,$usuarioId,$para,$ccRaw,$asunto,$cuerpo,$adjuntar?'enviado':'enviado',null,$adjuntar?$doc['nombre_original']:null);
        }catch(Throwable $e){$this->registrar($doc,$usuarioId,$para,$ccRaw,$asunto,$cuerpo,'error',$e->getMessage(),$adjuntar?$doc['nombre_original']:null);throw $e;}
    }

    private function registrar(array $doc,int $usuario,string $para,string $cc,string $asunto,string $cuerpo,$estado,?string $error,?string $adjunto): int
    {
        $stmt=$this->pdo->prepare('INSERT INTO oportunidades_envios_email (oportunidad_id,oportunidad_titulo,numero_propuesta,documento_id,enviado_por,enviado_en,para_email,cc_emails,asunto,cuerpo_html,adjunto_nombre,estado,mensaje_error) VALUES (?,?,?,?,?,NOW(),?,?,?,?,?,?,?)');
        $stmt->execute([(int)$doc['oportunidad_id'],$doc['oportunidad_titulo'],$doc['numero_propuesta'],(int)$doc['id'],$usuario,$para,$cc!==''?$cc:null,$asunto,$cuerpo,$adjunto,$estado,$error?substr($error,0,500):null]);
        return (int)$this->pdo->lastInsertId();
    }
}
