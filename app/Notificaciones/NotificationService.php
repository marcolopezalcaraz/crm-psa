<?php

final class NotificationService
{
    private const FRECUENCIAS = ['inmediato', 'diario', 'semanal'];
    private const DIAS = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];

    public function __construct(private PDO $pdo) {}

    public function marcarLeida(int $notificationId, int $userId): bool
    {
        if ($notificationId <= 0 || $userId <= 0) return false;
        $stmt = $this->pdo->prepare('UPDATE notificaciones_usuarios SET leida=TRUE,fecha_lectura=NOW() WHERE notificacion_id=? AND user_id=?');
        $stmt->execute([$notificationId, $userId]);
        return $stmt->rowCount() > 0;
    }

    public function accionAdmin(string $action, int $notificationId, int $userId = 0): string
    {
        if ($notificationId <= 0) throw new InvalidArgumentException('Notificación inválida.');
        if ($action === 'eliminar_notificacion') {
            $this->pdo->prepare('DELETE FROM notificaciones WHERE id=?')->execute([$notificationId]);
            return 'Notificación eliminada.';
        }
        if (!in_array($action, ['marcar_leida', 'marcar_no_leida'], true) || $userId <= 0) {
            throw new InvalidArgumentException('Acción de notificación inválida.');
        }
        $leida = $action === 'marcar_leida';
        $stmt = $this->pdo->prepare('UPDATE notificaciones_usuarios SET leida=?,fecha_lectura='.($leida?'NOW()':'NULL').' WHERE notificacion_id=? AND user_id=?');
        $stmt->execute([$leida ? 1 : 0, $notificationId, $userId]);
        return $leida ? 'Notificación marcada como leída.' : 'Notificación marcada como no leída.';
    }

    public function dashboard(array $filters): array
    {
        $sql='SELECT n.*,nu.user_id,nu.leida,nu.fecha_lectura,nu.email_enviado,nu.fecha_email_enviado,u.name usuario_nombre,u.email usuario_email FROM notificaciones n JOIN notificaciones_usuarios nu ON n.id=nu.notificacion_id JOIN users u ON nu.user_id=u.id WHERE 1=1';
        $params=[];
        foreach (['tipo'=>'n.tipo','estado'=>'n.estado','usuario_id'=>'nu.user_id'] as $key=>$column) {
            if (($filters[$key]??'') !== '') { $sql.=" AND {$column}=?"; $params[]=$filters[$key]; }
        }
        foreach (['fecha_desde'=>'>=','fecha_hasta'=>'<='] as $key=>$operator) {
            $value=(string)($filters[$key]??'');
            if ($value!=='' && preg_match('/^\d{4}-\d{2}-\d{2}$/',$value)) { $sql.=" AND DATE(n.fecha_creacion) {$operator} ?"; $params[]=$value; }
        }
        $sql.=' ORDER BY n.fecha_creacion DESC LIMIT 100';
        $stmt=$this->pdo->prepare($sql);$stmt->execute($params);
        return [
            'notificaciones'=>$stmt->fetchAll(),
            'usuarios'=>$this->pdo->query('SELECT id,name FROM users ORDER BY name')->fetchAll(),
            'stats'=>$this->pdo->query("SELECT COUNT(*) total,SUM(CASE WHEN nu.leida=FALSE THEN 1 ELSE 0 END) no_leidas,SUM(CASE WHEN nu.email_enviado=TRUE THEN 1 ELSE 0 END) emails_enviados FROM notificaciones n JOIN notificaciones_usuarios nu ON n.id=nu.notificacion_id WHERE DATE(n.fecha_creacion)=CURDATE()")->fetch(),
        ];
    }

    public function configuracion(int $userId): array
    {
        $stmt=$this->pdo->prepare('SELECT * FROM configuracion_notificaciones WHERE user_id=?');$stmt->execute([$userId]);
        return $stmt->fetch() ?: self::configuracionDefault();
    }

    public function guardarConfiguracion(int $userId, array $post): void
    {
        $frecuencia=(string)($post['frecuencia_email']??'inmediato');
        $dia=(string)($post['dia_email_semanal']??'lunes');
        $hora=(string)($post['hora_email_diario']??'09:00');
        if (!in_array($frecuencia,self::FRECUENCIAS,true) || !in_array($dia,self::DIAS,true) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/',$hora)) {
            throw new InvalidArgumentException('Configuración de frecuencia inválida.');
        }
        $values=[];foreach(['email_activo','dashboard_activo','recordatorios_activo','actividades_activo','sistema_activo'] as$key)$values[$key]=isset($post[$key])?1:0;
        $exists=$this->pdo->prepare('SELECT id FROM configuracion_notificaciones WHERE user_id=?');$exists->execute([$userId]);
        $params=[$values['email_activo'],$values['dashboard_activo'],$values['recordatorios_activo'],$values['actividades_activo'],$values['sistema_activo'],$frecuencia,$hora,$dia];
        if ($exists->fetchColumn()) {
            $params[]=$userId;
            $this->pdo->prepare('UPDATE configuracion_notificaciones SET email_activo=?,dashboard_activo=?,recordatorios_activo=?,actividades_activo=?,sistema_activo=?,frecuencia_email=?,hora_email_diario=?,dia_email_semanal=? WHERE user_id=?')->execute($params);
        } else {
            array_unshift($params,$userId);
            $this->pdo->prepare('INSERT INTO configuracion_notificaciones(user_id,email_activo,dashboard_activo,recordatorios_activo,actividades_activo,sistema_activo,frecuencia_email,hora_email_diario,dia_email_semanal) VALUES(?,?,?,?,?,?,?,?,?)')->execute($params);
        }
    }

    private static function configuracionDefault(): array
    {
        return ['email_activo'=>1,'dashboard_activo'=>1,'recordatorios_activo'=>1,'actividades_activo'=>1,'sistema_activo'=>1,'frecuencia_email'=>'inmediato','hora_email_diario'=>'09:00:00','dia_email_semanal'=>'lunes'];
    }
}
