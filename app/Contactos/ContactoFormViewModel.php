<?php

require_once __DIR__.'/ContactoRoutes.php';

final class ContactoFormViewModel
{
    public readonly bool $editing;
    public readonly string $action;
    public readonly string $submitLabel;
    public readonly string $submitIcon;
    public readonly array $values;
    public readonly array $clientes;
    public readonly array $prospectos;

    public function __construct(?array $contacto, array $clientes, array $prospectos)
    {
        $this->editing = $contacto !== null;
        $this->action = $this->editing ? ContactoRoutes::actualizar() : ContactoRoutes::guardar();
        $this->submitLabel = $this->editing ? 'Actualizar Contacto' : 'Guardar Contacto';
        $this->submitIcon = 'fas fa-save'.($this->editing ? ' mr-2' : '');
        $this->values = array_merge([
            'id' => '', 'tipo_cliente' => '', 'cliente_id' => '', 'nombre' => '',
            'cargo' => '', 'email' => '', 'telefono' => '',
            'canal_preferido' => 'email', 'notas' => '',
        ], $contacto ?? []);
        $this->clientes = $clientes;
        $this->prospectos = $prospectos;
    }

    public function value(string $field): string
    {
        return htmlspecialchars((string)($this->values[$field] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function selected(string $field, string $expected): string
    {
        return (string)($this->values[$field] ?? '') === $expected ? 'selected' : '';
    }
}
