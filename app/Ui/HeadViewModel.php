<?php

final class HeadViewModel
{
    public readonly string $title;
    public readonly string $description;
    public readonly string $author;
    public readonly string $requestUri;
    public readonly bool $dataTables;
    public readonly bool $fullCalendar;

    public function __construct(array $variables = [], array $server = [])
    {
        $this->title = (string)($variables['page_title'] ?? 'Russell Bedford Paraguay CRM');
        $this->description = (string)($variables['page_description'] ?? 'Sistema de gestión CRM para Russell Bedford Paraguay');
        $this->author = (string)($variables['page_author'] ?? 'Russell Bedford Paraguay');
        $this->requestUri = (string)($server['REQUEST_URI'] ?? '');
        $this->dataTables = (bool)($variables['include_datatables'] ?? false);
        $this->fullCalendar = (bool)($variables['include_fullcalendar'] ?? false);
    }

    public function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
