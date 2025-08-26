<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Prueba de Manejo - Legendary Motors S.A</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <link rel="stylesheet" type="text/css" href="../assets/css/logginstyle.css">
        <link rel="stylesheet" type="text/css" href="../assets/css/styles.css">
        <link rel="icon" type="image/x-icon" href="../model/img/navbar-logo.png" />
        <script src="https://use.fontawesome.com/releases/v5.12.1/js/all.js" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
		
    </head>
<nav>
    <?php 
		require_once('navlay4.php');
        ?>
</nav>
<br><br><br><br><br><br>
<body class="body">
    <center>
        <form action="../controller/controllerusuario.php" method="post" class="formulario">
            <br><h4 style="color:white;">Solicitud de Prueba de Manejo</h4>
            <div class="contenedor">
                <div class="input-contenedor">
                    <i class="fas fa-envelope-square icon"></i>
                    <input type="text" placeholder="Nombre Completo"  name="ncommanejo" required>
                </div>
                <div class="input-contenedor">
                    <i class="fas fa-envelope-square icon"></i>
                    <input type="text" placeholder="Correo Electrónico"  name="correomanejo" required>
                </div>
                <div class="input-contenedor">
                    <i class="fas fa-envelope-square icon"></i>
                    <input type="text" placeholder="Teléfono"  name="telmanejo" required>
                </div>
                <div class="input-contenedor">
                    <i class="fas fa-envelope-square icon"></i>
                    <input type="text" placeholder="Mensaje"  name="menmanejo" required>
                </div>
                <div class="input-contenedor">
                    <i class="fas fa-envelope-square icon"></i>
                    <input type="datetime-local" placeholder="Fecha de Encuentro"  name="fechamanejo" required>
                </div>
                <input type="submit" value="Solicitar Prueba de Manejo" class="button" name="pmanejo"><hr>
                <p style="color: grey;">Dentro de los próximos 3 días hábiles deberá recibir un mensaje de verificación al correo que ingreso.</p>
                <p style="color: grey;">De no ser así o en caso de presentar problemas o dificultades recuerde contactar con nuestros asesores.</p>
                <p style="color: grey;">También puede contactar a nuestros asesores para resolución de dudas o ver disponibilidad.</p>
            </div>
            

        </form>
    </center>


<br><br><br>
<footer>
<?php 
		require_once('footerlay.php');
        ?>
</footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <!-- Third party plugin JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <!-- Contact form JS-->
        <script src="../model/mail/jqBootstrapValidation.js"></script>
        <script src="../model/mail/contact_me.js"></script>
        <!-- Core theme JS-->
        <script src="../assets/js/scripts.js"></script>
</body>
</html>