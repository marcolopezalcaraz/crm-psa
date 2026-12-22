<?php

require_once dirname(__DIR__, 2) . '/app/Sasyf/SasyfClientDashboard.php';

$today = new DateTimeImmutable('2026-10-26');
$contracts = [
    ['pedido' => 10, 'moneda' => 'GS', 'total' => 1000, 'saldo' => 400, 'estado' => 'A'],
    ['pedido' => 11, 'moneda' => 'USD', 'total' => 200, 'saldo' => 50, 'estado' => 'I'],
];
$installments = [
    ['pedido' => 10, 'moneda' => 'GS', 'vencimiento' => '2026-10-01', 'monto' => 300, 'saldo' => 100],
    ['pedido' => 10, 'moneda' => 'GS', 'vencimiento' => '2026-11-01', 'monto' => 300, 'saldo' => 300],
    ['pedido' => 10, 'moneda' => 'GS', 'vencimiento' => '2026-12-10', 'monto' => 400, 'saldo' => 0],
];
$sales = [
    ['pedido' => 10, 'moneda' => 'GS', 'fecha' => '2026-10-15', 'total' => 300, 'saldo' => 100, 'estado_electronico' => 'Aprobada'],
];

$dashboard = SasyfClientDashboard::build($contracts, $installments, $sales, $today);
$summary = $dashboard['summary'];
$charts = $dashboard['charts'];

assert($summary['active_contracts'] === 1);
assert($summary['total_contracts'] === 2);
assert($summary['totals']['GS'] === 1000.0);
assert($summary['totals']['USD'] === 200.0);
assert($summary['balances']['GS'] === 400.0);
assert($summary['pending_installments'] === 2);
assert($summary['overdue_installments'] === 1);
assert($summary['overdue_balances']['GS'] === 100.0);
assert($summary['next_due']['date'] === '2026-11-01');
assert($summary['electronic_states'] === 1);
assert($charts['currencies'] === ['GS', 'USD']);
assert($charts['installments'][0]['status'] === 'Vencimiento superado');
assert($charts['installments'][1]['status'] === 'Próximos 30 días');
assert($charts['installments'][2]['status'] === 'Sin saldo');

echo "SasyfClientDashboardTest OK\n";
