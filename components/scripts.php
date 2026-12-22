<?php
/**
 * Componente Scripts - JavaScript común y librerías
 * Russell Bedford Paraguay CRM
 */

// Verificar si se necesitan DataTables
$include_datatables = isset($include_datatables) ? $include_datatables : false;
$include_charts = isset($include_charts) ? $include_charts : false;
$include_fullcalendar = isset($include_fullcalendar) ? $include_fullcalendar : false;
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

<?php if ($include_fullcalendar): ?>
<!-- FullCalendar JavaScript -->
<script src="assets/lib/fullcalendar/index.global.min.js"></script>
<?php endif; ?>

<?php if ($include_datatables): ?>
<!-- DataTables JavaScript -->
<script src="assets/lib/datatables/js/jquery.dataTables.min.js"></script>
<script src="assets/lib/datatables/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/lib/datatables/js/dataTables.buttons.min.js"></script>
<script src="assets/lib/datatables/js/buttons.bootstrap4.min.js"></script>
<script src="assets/lib/jszip/jszip.min.js"></script>
<script src="assets/lib/pdfmake/pdfmake.min.js"></script>
<script src="assets/lib/pdfmake/vfs_fonts.js"></script>
<script src="assets/lib/datatables/js/buttons.html5.min.js"></script>
<script src="assets/lib/datatables/js/buttons.print.min.js"></script>
<script src="assets/lib/datatables/js/buttons.colVis.min.js"></script>
<?php endif; ?>

<!-- Custom scripts for all pages-->
<script src="js/sb-admin-2.min.js"></script>

<!-- Scripts personalizados adicionales -->
<script src="assets/js/common.js"></script>
<?php if ($include_datatables): ?><script src="assets/js/common-datatables.js"></script><?php endif; ?>
<?php if ($include_charts): ?><script src="assets/js/common-charts.js"></script><?php endif; ?>

</html> 
