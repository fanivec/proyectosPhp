<?php 

if(!empty($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conexion->query(" delete from usuario where id_usuario=$id");
    if ($sql == true) { ?>
                <script>
                    $(function notificacion() {
                    new PNotify({
                        title: "CORRECTO",
                        type: "success",
                        text: "El usuario se ha modificado correctamente",
                        styling: "bootstrap3"
                    })
                })
            </script>
   <?php } else { ?>
            <script>
                    $(function notificacion() {
                    new PNotify({
                        title: "CORRECTO",
                        type: "success",
                        text: "El usuario se ha modificado correctamente",
                        styling: "bootstrap3"
                    })
                })
            </script>
  <?php  } ?>
<script>
        setTimeout(() => {
            window.history.replaceState(null, null, window.location.pathname);
        }, 0);
    </script>

<?php }
