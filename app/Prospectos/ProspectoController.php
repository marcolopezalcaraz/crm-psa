<?php

final class ProspectoController
{
    private ProspectoService $service;
    private ProspectoRepository $repository;
    private ProspectoContactosService $contactos;

    public function __construct(ProspectoService $service, ProspectoRepository $repository, ProspectoContactosService $contactos)
    {
        $this->service = $service;
        $this->repository = $repository;
        $this->contactos = $contactos;
    }

    public function procesarAlta(array $post): string
    {
        try {
            $this->service->crearDesdeFormulario($post);
            header('Location: '.ProspectoRoutes::dashboard(['mensaje'=>'prospecto_agregado']));
            exit;
        } catch (InvalidArgumentException $e) {
            return 'Error: ' . $e->getMessage();
        } catch (Throwable $e) {
            error_log('Error al crear prospecto: ' . $e->getMessage());
            return 'Error: No se pudo agregar el prospecto.';
        }
    }

    public function procesarEdicion(int $id, array $post): string
    {
        try {
            $this->service->actualizarDesdeFormulario($id, $post);
            header('Location: '.ProspectoRoutes::dashboard(['mensaje'=>'prospecto_actualizado']));
            exit;
        } catch (InvalidArgumentException $e) {
            return 'Error: ' . $e->getMessage();
        } catch (Throwable $e) {
            error_log("Error al actualizar prospecto ID {$id}: " . $e->getMessage());
            return 'Error: No se pudo actualizar el prospecto.';
        }
    }

    public function datosAlta(): array
    {
        return $this->repository->catalogosFormulario();
    }

    public function datosEdicion(int $id, ?int $responsibleScope = null): ?array
    {
        $prospecto = $this->repository->buscarPorId($id,$responsibleScope);
        if (!$prospecto) {
            return null;
        }
        return array_merge($this->repository->catalogosFormulario(), [
            'prospecto' => $prospecto,
            'servicios_existentes' => $this->repository->serviciosSeleccionados($id),
            'contactos' => $this->contactos->listar($id),
        ]);
    }

    public function datosDetalle(int $id, ?int $responsibleScope = null): ?array
    {
        $prospecto = $this->repository->detallePorId($id,$responsibleScope);
        if (!$prospecto) return null;
        return [
            'prospecto' => $prospecto,
            'contactos' => $this->contactos->listar($id),
            'servicios_prospecto' => $this->repository->serviciosSeleccionados($id),
        ];
    }

    public function datosEliminacion(int $id, ?int $responsibleScope = null): ?array
    {
        $prospecto = $this->repository->buscarPorId($id,$responsibleScope);
        if (!$prospecto) return null;
        $cantidad = $this->repository->cantidadOportunidades($id);
        return [
            'prospecto' => $prospecto,
            'oportunidades_count' => $cantidad,
            'tiene_oportunidades' => $cantidad > 0,
            'esta_convertido' => $prospecto['estado'] === 'Convertido',
        ];
    }

    public function procesarEliminacion(int $id, string $confirmacion): string
    {
        try {
            $this->service->eliminar($id, $confirmacion);
            header('Location: '.ProspectoRoutes::dashboard(['mensaje'=>'prospecto_eliminado']));
            exit;
        } catch (InvalidArgumentException $e) {
            return $e->getMessage();
        } catch (Throwable $e) {
            error_log("Error al eliminar prospecto ID {$id}: " . $e->getMessage());
            return 'No se pudo eliminar el prospecto.';
        }
    }

    public function datosDashboard(?int $responsibleScope = null): array
    {
        return $this->repository->datosDashboard($responsibleScope);
    }
}
