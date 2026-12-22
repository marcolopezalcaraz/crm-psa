<?php include dirname(__DIR__,2).'/components/login-head.php'; ?>
<body class="login-page">
<main class="card login-card" aria-labelledby="loginTitle">
    <div class="card-header login-card-header text-white text-center"><h1 class="h5 mb-0" id="loginTitle">Acceso al Sistema</h1></div>
    <div class="card-body login-card-body">
        <div class="text-center mb-3"><span>CRM PSA</span></div>
        <?php if(isset($_GET['password_restablecida'])):?><div class="alert alert-success text-center p-3 mb-4">Contraseña actualizada correctamente. Ya puede iniciar sesión.</div><?php endif;?>
        <?php if($error):?><div class="alert alert-danger text-center p-3 mb-4"><i class="fas fa-exclamation-triangle me-2"></i><strong><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></strong></div><?php endif;?>
        <form method="POST">
            <div class="mb-4 login-form-field"><label for="email" class="form-label fw-bold">Usuario</label><div class="input-group"><span class="input-group-text"><i class="fas fa-envelope" aria-hidden="true"></i></span><input type="email" class="form-control" id="email" name="email" placeholder="Ingrese su email" required autocomplete="username" inputmode="email"></div></div>
            <div class="mb-4 login-form-field"><label for="password" class="form-label fw-bold">Contraseña</label><div class="input-group"><span class="input-group-text"><i class="fas fa-key" aria-hidden="true"></i></span><input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" required autocomplete="current-password"></div></div>
            <div class="text-center"><button type="submit" class="btn login-submit text-white"><i class="fas fa-sign-in-alt me-2"></i>Ingresar</button></div>
        </form>
        <div class="text-center mt-3"><a href="<?=htmlspecialchars(AuthRoutes::recuperarPassword(),ENT_QUOTES,'UTF-8')?>">¿Olvidaste tu contraseña?</a></div>
        <div class="text-center mt-2"><small class="text-muted">v <?=defined('APP_VERSION')?htmlspecialchars(APP_VERSION):'1.0'?></small></div>
    </div>
</main>
<?php include dirname(__DIR__,2).'/components/login-scripts.php'; ?>
