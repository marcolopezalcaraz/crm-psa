<?php

final class ContactosMultipleViewModel
{
    public readonly array $blocks;
    public readonly string $title;
    public readonly bool $addMode;

    public function __construct(array $variables)
    {
        $contactos = is_array($variables['contactos'] ?? null) ? $variables['contactos'] : [];
        $this->title = (string)($variables['contactos_titulo'] ?? 'Contactos');
        $this->addMode = !empty($variables['contactos_modo_agregar']);
        $this->blocks = $this->addMode || !$contactos ? [[]] : array_values($contactos);
    }

    public function escape(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
