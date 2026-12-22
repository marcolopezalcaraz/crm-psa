<?php include dirname(__DIR__,2).'/components/login-head.php'; ?>
<body class="bg-light d-flex justify-content-center align-items-center" style="min-height:100vh">
<div class="card border-primary shadow" style="width:460px;max-width:calc(100% - 30px)">
    <div class="card-header text-white text-center" style="background-color:#252951!important"><h5 class="mb-0">Establecer nueva contraseña</h5></div>
    <div class="card-body p-4">
        <p class="text-center text-muted">Hola, <?=htmlspecialchars($user['name'],ENT_QUOTES,'UTF-8')?>. Debe cambiar la contraseña temporal antes de continuar.</p>
        <?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif;?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_cambiar_password'],ENT_QUOTES,'UTF-8')?>">
            <div class="form-group"><label for="password_nueva" class="font-weight-bold">Nueva contraseña</label><input type="password" class="form-control" id="password_nueva" name="password_nueva" minlength="10" autocomplete="new-password" required autofocus><small class="form-text text-muted">Mínimo 10 caracteres, con mayúscula, minúscula y número.</small></div>
            <div class="form-group"><label for="password_confirmacion" class="font-weight-bold">Confirmar contraseña</label><input type="password" class="form-control" id="password_confirmacion" name="password_confirmacion" minlength="10" autocomplete="new-password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Guardar y continuar</button>
        </form>
        <div class="text-center mt-3"><a href="<?=htmlspecialchars(AuthRoutes::logout(),ENT_QUOTES,'UTF-8')?>">Cerrar sesión</a></div>
    </div>
</div>
<?php include dirname(__DIR__,2).'/components/login-scripts.php'; ?>
</body>
</html>
