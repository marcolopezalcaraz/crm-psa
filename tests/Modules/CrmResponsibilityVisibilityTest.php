<?php
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,2).'/includes/contratos_module.php';
require_once dirname(__DIR__,2).'/includes/prospectos_module.php';
require_once dirname(__DIR__,2).'/includes/oportunidades_module.php';
require_once dirname(__DIR__,2).'/includes/clientes_module.php';
require_once dirname(__DIR__,2).'/includes/contactos_module.php';
require_once dirname(__DIR__,2).'/includes/conversiones_module.php';
require_once dirname(__DIR__,2).'/includes/seguimientos_module.php';

$assert=static function(bool $condition,string $message):void{
    if(!$condition)throw new RuntimeException($message);
};
$scalar=static function(PDO $pdo,string $sql,array $params=[]):int{
    $stmt=$pdo->prepare($sql);$stmt->execute($params);return(int)$stmt->fetchColumn();
};

$users=$pdo->query("SELECT id,name,rol,es_super_admin FROM users WHERE activo=1 ORDER BY es_super_admin DESC,id")->fetchAll(PDO::FETCH_ASSOC);
$super=array_values(array_filter($users,static fn(array $u):bool=>(bool)$u['es_super_admin']))[0]??null;
$micaela=array_values(array_filter($users,static fn(array $u):bool=>$u['name']==='Micaela Casco'))[0]??null;
$luis=array_values(array_filter($users,static fn(array $u):bool=>$u['name']==='Luis Casco'))[0]??null;
$restricted=array_values(array_filter($users,static fn(array $u):bool=>!(bool)$u['es_super_admin']&&!in_array($u['name'],['Micaela Casco','Luis Casco'],true)))[0]??null;
$regular=array_values(array_filter($users,static fn(array $u):bool=>$u['rol']==='usuario'))[0]??null;
$assert($super&&$micaela&&$luis&&$restricted,'Faltan usuarios de referencia para validar la política CRM.');
$assert(CrmVisibility::canSeeAllUser($pdo,(int)$super['id'],$super['name']),'El superadministrador debe tener alcance global.');
$assert(CrmVisibility::canSeeAllUser($pdo,(int)$micaela['id'],$micaela['name']),'Micaela Casco debe tener alcance global.');
$assert(CrmVisibility::canSeeAllUser($pdo,(int)$luis['id'],$luis['name']),'Luis Casco debe tener alcance global.');
$assert(!CrmVisibility::canSeeAllUser($pdo,(int)$restricted['id'],$restricted['name']),'Un administrador común no debe tener alcance global.');
$adminAuth=new class((int)$restricted['id'],$restricted['name']) extends AuthMiddleware {
    public function __construct(private int $id,private string $name){}
    public function isAdmin(){return true;}
    public function isSuperAdmin():bool{return false;}
    public function getUserId(){return $this->id;}
    public function getUserName(){return $this->name;}
};
$assert(CrmVisibility::responsibleScope($adminAuth)===(int)$restricted['id'],'El administrador común conserva alcance propio en contratos y oportunidades.');
$assert(CrmVisibility::customerScope($adminAuth)===null,'Todos los administradores deben ver todos los clientes y contactos.');

$uid=(int)($regular['id']??$restricted['id']);
$assert(count(contratos_consultas($pdo)->dashboard([],$uid)['contratos'])===$scalar($pdo,'SELECT COUNT(*) FROM contratos WHERE responsable_id=?',[$uid]),'Contratos no respeta responsable.');
$assert(count((new ProspectoRepository($pdo))->datosDashboard($uid)['prospectos'])===$scalar($pdo,'SELECT COUNT(*) FROM clientes_potenciales WHERE responsable_id=?',[$uid]),'Prospectos no respeta responsable.');
$assert(count((new OportunidadRepository($pdo))->listadoDashboard($uid))===$scalar($pdo,'SELECT COUNT(*) FROM oportunidades WHERE responsable_id=?',[$uid]),'Oportunidades no respeta responsable.');
$assert(count((new ClienteRepository($pdo))->datosDashboard($uid)['clientes'])===$scalar($pdo,'SELECT COUNT(*) FROM clientes WHERE gerente_id=?',[$uid]),'Clientes no respeta gerente responsable.');
$assert(count((new ConversionRepository($pdo))->listar($uid))===$scalar($pdo,'SELECT COUNT(*) FROM conversiones_prospecto_cliente WHERE responsable_id=?',[$uid]),'Conversiones no respeta responsable.');
$assert(count((new SeguimientoRepository($pdo))->listar($uid))===$scalar($pdo,'SELECT COUNT(*) FROM seguimiento_clientes WHERE responsable_id=?',[$uid]),'Seguimientos no respeta responsable.');
$contactosSql="SELECT COUNT(*) FROM contactos_cliente cc LEFT JOIN clientes c ON c.id=cc.cliente_id AND cc.tipo_entidad='cliente' LEFT JOIN clientes_potenciales cp ON cp.id=cc.cliente_id AND cc.tipo_entidad='prospecto' WHERE (cc.tipo_entidad='cliente' AND c.gerente_id=?) OR (cc.tipo_entidad='prospecto' AND cp.responsable_id=?)";
$assert(count((new ContactoRepository($pdo))->listar('','',$uid))===$scalar($pdo,$contactosSql,[$uid,$uid]),'Contactos no hereda el responsable de su entidad.');

echo "CrmResponsibilityVisibility: OK\n";
