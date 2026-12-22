<?php include 'components/head.php'; ?>
<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>
                
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">
                        <i class="fas fa-user-edit mr-2"></i>Editar Contacto
                    </h1>
                    <p class="mb-4">Modifica la información del contacto seleccionado.</p>
                    
                    <?php include 'components/alerts.php'; ?>
                    
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-user mr-2"></i>Información del Contacto
                            </h6>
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
