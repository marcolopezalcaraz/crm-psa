<?php
declare(strict_types=1);

function renderCorporateEmailDetailTable(array $rows): string
{
    $escape = static fn (mixed $value): string => htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $html = '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px 0;border-collapse:collapse;">';
    foreach ($rows as $label => $value) {
        if ($value === null || $value === '') {
            continue;
        }
        $html .= '<tr><td style="padding:10px 12px;background:#f5f7fa;border:1px solid #e4e7ec;font-weight:700;color:#20294f;width:34%;">'
            . $escape($label) . '</td><td style="padding:10px 12px;border:1px solid #e4e7ec;">'
            . $escape($value) . '</td></tr>';
    }
    return $html . '</table>';
}
