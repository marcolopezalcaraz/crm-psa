<?php

final class SasyfClientDashboard
{
    public static function build(array $contracts, array $installments, array $sales, ?DateTimeImmutable $today = null): array
    {
        $today = ($today ?? new DateTimeImmutable('today'))->setTime(0, 0);
        $limit = $today->modify('+30 days');
        $totals = [];
        $balances = [];
        $overdueBalances = [];
        $activeContracts = 0;

        foreach ($contracts as $contract) {
            $currency = self::currency($contract['moneda'] ?? '');
            $totals[$currency] = ($totals[$currency] ?? 0.0) + (float) ($contract['total'] ?? 0);
            $balances[$currency] = ($balances[$currency] ?? 0.0) + (float) ($contract['saldo'] ?? 0);
            if (($contract['estado'] ?? '') === 'A') {
                $activeContracts++;
            }
        }

        $statusCounts = [
            'Sin saldo' => 0,
            'Vencimiento superado' => 0,
            'Próximos 30 días' => 0,
            'Pendientes posteriores' => 0,
        ];
        $pendingInstallments = 0;
        $nextDue = null;
        $chartInstallments = [];

        foreach ($installments as $installment) {
            $currency = self::currency($installment['moneda'] ?? '');
            $balance = (float) ($installment['saldo'] ?? 0);
            $due = self::date($installment['vencimiento'] ?? null);
            $status = 'Pendientes posteriores';

            if ($balance <= 0.005) {
                $status = 'Sin saldo';
            } elseif ($due && $due < $today) {
                $status = 'Vencimiento superado';
                $overdueBalances[$currency] = ($overdueBalances[$currency] ?? 0.0) + $balance;
            } elseif ($due && $due <= $limit) {
                $status = 'Próximos 30 días';
            }

            $statusCounts[$status]++;
            if ($balance > 0.005) {
                $pendingInstallments++;
                if ($due && $due >= $today && ($nextDue === null || $due < $nextDue['date_object'])) {
                    $nextDue = [
                        'date_object' => $due,
                        'date' => $due->format('Y-m-d'),
                        'amount' => (float) ($installment['monto'] ?? 0),
                        'balance' => $balance,
                        'currency' => $currency,
                        'contract' => (int) ($installment['pedido'] ?? 0),
                    ];
                }
            }

            $chartInstallments[] = [
                'contract' => (int) ($installment['pedido'] ?? 0),
                'date' => $due?->format('Y-m-d'),
                'month' => $due?->format('Y-m'),
                'amount' => (float) ($installment['monto'] ?? 0),
                'balance' => $balance,
                'currency' => $currency,
                'status' => $status,
            ];
        }

        if ($nextDue !== null) {
            unset($nextDue['date_object']);
        }

        $chartSales = [];
        $electronicStates = 0;
        foreach ($sales as $sale) {
            $date = self::date($sale['fecha'] ?? null);
            $electronicState = trim((string) ($sale['estado_electronico'] ?? ''));
            if ($electronicState !== '') {
                $electronicStates++;
            }
            $chartSales[] = [
                'contract' => (int) ($sale['pedido'] ?? 0),
                'date' => $date?->format('Y-m-d'),
                'month' => $date?->format('Y-m'),
                'total' => (float) ($sale['total'] ?? 0),
                'balance' => (float) ($sale['saldo'] ?? 0),
                'currency' => self::currency($sale['moneda'] ?? ''),
            ];
        }

        $currencies = array_values(array_unique(array_merge(
            array_keys($totals),
            array_column($chartInstallments, 'currency'),
            array_column($chartSales, 'currency')
        )));
        sort($currencies);

        return [
            'summary' => [
                'active_contracts' => $activeContracts,
                'total_contracts' => count($contracts),
                'totals' => $totals,
                'balances' => $balances,
                'pending_installments' => $pendingInstallments,
                'overdue_installments' => $statusCounts['Vencimiento superado'],
                'overdue_balances' => $overdueBalances,
                'next_due' => $nextDue,
                'electronic_states' => $electronicStates,
                'sales_count' => count($sales),
            ],
            'charts' => [
                'currencies' => $currencies,
                'installments' => $chartInstallments,
                'sales' => $chartSales,
                'status_counts' => $statusCounts,
            ],
        ];
    }

    public static function installmentStatus(array $installment, ?DateTimeImmutable $today = null): string
    {
        $today = ($today ?? new DateTimeImmutable('today'))->setTime(0, 0);
        $balance = (float) ($installment['saldo'] ?? 0);
        $due = self::date($installment['vencimiento'] ?? null);
        if ($balance <= 0.005) {
            return 'Sin saldo';
        }
        if ($due && $due < $today) {
            return 'Vencimiento superado';
        }
        if ($due && $due <= $today->modify('+30 days')) {
            return 'Próximos 30 días';
        }
        return 'Pendientes posteriores';
    }

    private static function currency(mixed $currency): string
    {
        $currency = trim((string) $currency);
        return $currency !== '' ? $currency : 'Sin moneda';
    }

    private static function date(mixed $value): ?DateTimeImmutable
    {
        if (!$value) {
            return null;
        }
        try {
            return (new DateTimeImmutable((string) $value))->setTime(0, 0);
        } catch (Throwable) {
            return null;
        }
    }
}
