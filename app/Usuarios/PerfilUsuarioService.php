<?php

final class PerfilUsuarioService
{
    private const MAX_PHOTO_BYTES=2097152;
    private const MAX_PHOTO_SIDE=4096;
    private const ALLOWED_MIME=['image/jpeg','image/png','image/webp'];

    public function __construct(
        private AuthService $auth,
        private string $storageDir
    ){}

    public function actualizarFoto(int $usuarioId,?array $foto):array
    {
        if($foto===null||($foto['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)throw new InvalidArgumentException('Seleccioná una imagen para actualizar tu foto.');
        $this->guardarFoto($usuarioId,$foto);
        return['photo_updated'=>true];
    }

    public function cambiarPassword(int $usuarioId,string $actual,string $nueva,string $confirmacion):void
    {
        if($actual==='')throw new InvalidArgumentException('Ingresá tu contraseña actual.');
        $this->auth->cambiarPassword($usuarioId,$actual,$nueva,$confirmacion);
    }

    public function eliminarFoto(int $usuarioId):bool
    {
        $path=$this->fotoPath($usuarioId);
        return !is_file($path)||unlink($path);
    }

    public function fotoPath(int $usuarioId):string
    {
        return rtrim($this->storageDir,'/\\').DIRECTORY_SEPARATOR.$usuarioId.DIRECTORY_SEPARATOR.'perfil.image';
    }

    private function guardarFoto(int $usuarioId,array $foto):void
    {
        if(($foto['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)throw new InvalidArgumentException('No se pudo recibir la imagen seleccionada.');
        $tmp=(string)($foto['tmp_name']??'');$size=(int)($foto['size']??0);
        if(!is_uploaded_file($tmp)||$size<1||$size>self::MAX_PHOTO_BYTES)throw new InvalidArgumentException('La foto debe pesar como máximo 2 MB.');
        $mime=(string)(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if(!in_array($mime,self::ALLOWED_MIME,true))throw new InvalidArgumentException('Usá una imagen JPG, PNG o WebP.');
        $dimensions=@getimagesize($tmp);
        if(!$dimensions||$dimensions[0]>self::MAX_PHOTO_SIDE||$dimensions[1]>self::MAX_PHOTO_SIDE)throw new InvalidArgumentException('La imagen no es válida o supera 4096 px por lado.');
        $userDir=rtrim($this->storageDir,'/\\').DIRECTORY_SEPARATOR.$usuarioId;
        if(!is_dir($userDir)&&!mkdir($userDir,0750,true)&&!is_dir($userDir))throw new RuntimeException('No se pudo preparar el almacenamiento de fotos.');
        $temp=$userDir.DIRECTORY_SEPARATOR.'.upload-'.bin2hex(random_bytes(8));
        if(!move_uploaded_file($tmp,$temp))throw new RuntimeException('No se pudo guardar la foto de perfil.');
        @chmod($temp,0640);$destino=$this->fotoPath($usuarioId);
        if(is_file($destino)&&!unlink($destino)){@unlink($temp);throw new RuntimeException('No se pudo reemplazar la foto anterior.');}
        if(!rename($temp,$destino)){@unlink($temp);throw new RuntimeException('No se pudo activar la nueva foto.');}
    }
}
