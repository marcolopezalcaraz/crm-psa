<?php

final class OportunidadDocumentoService
{
    private PDO $pdo;
    private OportunidadRepository $repository;

    public function __construct(PDO $pdo, OportunidadRepository $repository)
    {
        $this->pdo = $pdo;
        $this->repository = $repository;
    }

    public function subir(int $oportunidadId, array $archivo, string $tipo, string $descripcion, int $usuarioId): int
    {
        if (!$this->repository->buscarPorId($oportunidadId)) throw new InvalidArgumentException('Oportunidad no encontrada.');
        if (!in_array($tipo, OportunidadConfig::TIPOS_DOCUMENTO, true)) throw new InvalidArgumentException('Tipo de documento no válido.');
        $guardado = documentos_oportunidad_guardar_upload($archivo, $oportunidadId);
        try {
            $this->repository->agregarDocumento($oportunidadId, $guardado, $tipo, trim($descripcion), $usuarioId);
            return (int) $this->pdo->lastInsertId();
        } catch (Throwable $e) {
            documentos_oportunidad_eliminar_archivo_guardado($guardado);
            throw $e;
        }
    }

    public function obtener(int $documentoId): array
    {
        $documento = $this->repository->documentoPorId($documentoId);
        if (!$documento) throw new InvalidArgumentException('Documento no encontrado.');
        return $documento;
    }

    public function eliminar(int $documentoId): array
    {
        $documento = $this->obtener($documentoId);
        $ruta = documentos_oportunidad_resolver_ruta($documento);
        $this->repository->eliminarDocumento($documentoId);
        if ($ruta && !@unlink($ruta)) error_log('No se pudo retirar archivo huérfano: ' . $ruta);
        return $documento;
    }
}
