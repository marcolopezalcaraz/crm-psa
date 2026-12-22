<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Acceso No Autorizado - Russell Bedford</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="/assets/lib/fonts/local-fonts.css" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
    <link href="css/russell-bedford-colors.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <div class="mb-4">
                                            <i class="fas fa-exclamation-triangle fa-4x text-warning"></i>
                                        </div>
                                        <h1 class="h4 text-gray-900 mb-4">Acceso No Autorizado</h1>
                                        <p class="text-gray-600 mb-4">
                                            No tienes permisos para acceder a esta página. 
                                            Si crees que esto es un error, contacta al administrador del sistema.
                                        </p>
                                        
                                        <div class="alert alert-warning" role="alert">
                                            <i class="fas fa-info-circle"></i>
                                            <strong>Información:</strong> Tu sesión está activa, pero no tienes los permisos necesarios para esta funcionalidad.
                                        </div>
                                        
                                        <div class="mt-4">
                                            <a href="javascript:history.back()" class="btn btn-primary btn-user btn-block">
                                                <i class="fas fa-arrow-left"></i> Volver Atrás
                                            </a>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <a href="<?=htmlspecialchars(AuthRoutes::inicio(),ENT_QUOTES,'UTF-8')?>" class="btn btn-secondary btn-user btn-block">
                                                <i class="fas fa-home"></i> Ir al Dashboard
                                            </a>
                                        </div>
                                        
                                        <hr>
                                        <div class="text-center">
                                            <a class="small" href="<?=htmlspecialchars(AuthRoutes::logout(),ENT_QUOTES,'UTF-8')?>">Cerrar Sesión</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <link rel="stylesheet" href="assets/css/unauthorized.css">
</body>
</html>
