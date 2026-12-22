<?php
require_once dirname(__DIR__).'/Storage/StorageManager.php';

final class ContratoArchivoService
{
    public function guardar(array $file):?string
    {
        if(($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return null;
        if(($file['error']??UPLOAD_ERR_OK)!==UPLOAD_ERR_OK)throw new InvalidArgumentException('No se pudo recibir el archivo del contrato.');
        if((int)($file['size']??0)>10*1024*1024)throw new InvalidArgumentException('El archivo supera el máximo de 10 MB.');
        try{$guardado=StorageManager::forProject()->storeUpload($file,'storage/private/contratos/'.date('Y').'/'.date('m'),['application/pdf'=>'pdf'],10*1024*1024);}
        catch(RuntimeException $e){if(str_contains($e->getMessage(),'Tipo real'))throw new InvalidArgumentException('El documento del contrato debe ser un archivo PDF.');throw$e;}
        return $guardado['relative_path'];
    }
    public function eliminar(?string $ruta):void{if($ruta&&!StorageManager::forProject()->delete($ruta,['storage/private/contratos']))error_log('No se pudo eliminar el documento privado del contrato.');}
    public function resolverParaLectura(?string $ruta):?string{return StorageManager::forProject()->resolve($ruta,['storage/private/contratos']);}
}
