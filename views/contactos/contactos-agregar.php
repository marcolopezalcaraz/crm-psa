<?php include 'components/head.php';
?>

<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>
                
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Agregar Nuevo Contacto</h1>
                    <p class="mb-4">Completa el formulario para agregar un nuevo contacto al sistema.</p>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> Error: <?php echo htmlspecialchars($_GET['error']); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Información del Contacto</h6>
                        </div>
                        <div class="card-body">
                            <?php require __DIR__.'/_formulario.php'; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>

    <?php include 'components/scripts.php'; ?>
    
    <script src="assets/js/contactos-formulario.js"></script>
</body>
</html>
