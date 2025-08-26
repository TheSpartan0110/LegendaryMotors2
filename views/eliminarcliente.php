<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Editar - Legendary Motors S.A</title>
	<link rel="stylesheet" type="text/css" href="../assets/css/logginstyle.css">
	<link rel="stylesheet" type="text/css" href="../assets/css/styles.css">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <link rel="icon" type="image/x-icon" href="../model/img/navbar-logo.png" />
        <script src="https://use.fontawesome.com/releases/v5.12.1/js/all.js" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        
</head>
<body class="body">
<br><br><br><br>
		<nav>
			<?php 
			require_once('navlay3.php');
			?>
		</nav>
                <br><br><br><br><br><br><br><br>
        <?php 
        include_once '../controller/conexionUsuario.php';
        $id = $_GET['id'];
        ?>
	<center>
    <!--<div class="masthead-heading1 text-uppercase">LEGENDARY MOTORS</div>-->
    <form action="../controller/controllerusuario.php" class="formulario" method="post">

		<p style="color:white;">¿Está seguro de querer eliminar los datos del usuario?</p>
		<div class="contendedor">
                <div class="input-contenedor">
                        <input type="submit" value="Si" name="eliminar" class="button"><br><br>
                        <a href="listaclientes.php" type="submit" class="button">No</a>
		</div>
	   </form>
	
</center>
<br><br><br><br><br><br><br>
<footer>
<?php 
		require_once('footerlay.php');
        ?>
</footer>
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