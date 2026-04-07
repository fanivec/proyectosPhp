<?php
  session_start();
  if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
      header('location:login/login.php');   }

?>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center text-secundary">ASISTENCIA DE EMPLEADOS</h4>
  
  <table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">EMPLEADO</th>
            <th scope="col">DNI</th>
            <th scope="col">CARGO</th>
            <th scope="col">ENTRADA</th>
            <th scope="col">SALIDA</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="row">1</th>
            <td>Mark</td>
            <td>Otto</td>
            <td></td>
        </tr>
        
    </tbody>
  </table>

</div>
</div>
<!-- fin del contenido principal -->


<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>