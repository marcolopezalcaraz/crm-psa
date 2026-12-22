<?php
/**
 * Componente Scripts Simple - JavaScript básico sin DataTables
 * Russell Bedford Paraguay CRM
 */

// Verificar si se necesitan charts
$include_charts = isset($include_charts) ? $include_charts : false;
?>

<!-- Bootstrap core JavaScript-->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>

<?php if ($include_charts): ?>
<!-- Chart.js -->
<script src="assets/lib/chartjs/chart.umd.min.js"></script>
<?php endif; ?>

<!-- Custom scripts for all pages-->
<script src="js/sb-admin-2.min.js"></script>

<!-- Scripts básicos adicionales -->
<script src="assets/js/common-simple.js"></script>
