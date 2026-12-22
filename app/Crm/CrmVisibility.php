<?php

final class CrmVisibility
{
    private const GLOBAL_USER_NAMES = ['micaela casco', 'luis casco'];

    public static function canSeeAll(AuthMiddleware $auth): bool
    {
        if ($auth->isSuperAdmin()) return true;
        return in_array(self::normalizeName((string)$auth->getUserName()), self::GLOBAL_USER_NAMES, true);
    }

    /** Null means global visibility; otherwise the value is the responsible user id. */
    public static function responsibleScope(AuthMiddleware $auth): ?int
    {
        return self::canSeeAll($auth) ? null : (int)$auth->getUserId();
    }

    /** Los clientes conservan el alcance por responsable, salvo para administradores. */
    public static function customerScope(AuthMiddleware $auth): ?int
    {
        return $auth->isAdmin() ? null : self::responsibleScope($auth);
    }

    /** El directorio de contactos es compartido por todos los roles autorizados. */
    public static function contactScope(AuthMiddleware $auth): ?int
    {
        return null;
    }

    public static function canSeeAllUser(PDO $pdo,int $userId,?string $userName): bool
    {
        if (in_array(self::normalizeName((string)$userName), self::GLOBAL_USER_NAMES, true)) return true;
        $stmt=$pdo->prepare('SELECT es_super_admin FROM users WHERE id=? LIMIT 1');
        $stmt->execute([$userId]);
        return (bool)$stmt->fetchColumn();
    }

    public static function canAccessResponsibleRecord(PDO $pdo,string $entity,int $recordId,?int $responsibleScope): bool
    {
        if ($responsibleScope === null) return true;
        $entities = [
            'prospecto'=>['clientes_potenciales','responsable_id'],
            'oportunidad'=>['oportunidades','responsable_id'],
            'cliente'=>['clientes','gerente_id'],
            'contrato'=>['contratos','responsable_id'],
            'conversion'=>['conversiones_prospecto_cliente','responsable_id'],
            'seguimiento'=>['seguimiento_clientes','responsable_id'],
        ];
        if (!isset($entities[$entity]) || $recordId < 1 || $responsibleScope < 1) return false;
        [$table,$column]=$entities[$entity];
        $stmt=$pdo->prepare("SELECT 1 FROM {$table} WHERE id=? AND {$column}=? LIMIT 1");
        $stmt->execute([$recordId,$responsibleScope]);
        return (bool)$stmt->fetchColumn();
    }

    public static function canAccessContact(PDO $pdo,int $contactId,?int $responsibleScope): bool
    {
        if ($responsibleScope === null) return true;
        $stmt=$pdo->prepare("SELECT 1 FROM contactos_cliente cc
            LEFT JOIN clientes c ON c.id=cc.cliente_id AND cc.tipo_entidad='cliente'
            LEFT JOIN clientes_potenciales cp ON cp.id=cc.cliente_id AND cc.tipo_entidad='prospecto'
            WHERE cc.id=? AND ((cc.tipo_entidad='cliente' AND c.gerente_id=?)
              OR (cc.tipo_entidad='prospecto' AND cp.responsable_id=?)) LIMIT 1");
        $stmt->execute([$contactId,$responsibleScope,$responsibleScope]);
        return (bool)$stmt->fetchColumn();
    }

    private static function normalizeName(string $name): string
    {
        $name=trim(preg_replace('/\s+/u',' ',$name)??$name);
        return function_exists('mb_strtolower')?mb_strtolower($name,'UTF-8'):strtolower($name);
    }
}
