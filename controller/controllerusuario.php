<?php 
if(isset($_GET['editaradmin'])){
    $id= $_GET['id'];
    $nombre= $_GET['nombre'];
    $clave=$_GET['clave'];
    $email= $_GET['email'];
    $direccion= $_GET['direccion'];
    $telefono= $_GET['telefono'];

    include_once 'conexionUsuario.php';
    $passencriptado = password_hash($clave, PASSWORD_DEFAULT);
    $actualizar = $conexion->prepare("UPDATE usuarios SET nombre_completo = ?,email = ?,clave = ?,telefono = ?, direccion = ? WHERE id = ?");
    $resp = $actualizar->execute([$nombre, $email, $passencriptado, $telefono, $direccion, $id]);

    if ($resp === TRUE){
        ?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">Datos actualizados con éxito. <br></p>
        <a class="link" href='../views/listaclientes.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
    } else{
        ?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">No fue posible actualizar los datos. <br>
Esto puede deberse a que el id o email del usuario ya se encuentra registrado. <br>
Por favor verifique los datos e intente de nuevo.</p>
        <a class="link" href='../views/listaclientes.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
    }
}
if (isset($_GET['registrar'])) {
    $id= $_GET['id'];
    $nombre= $_GET['nombre'];
    $clave=$_GET['clave'];
    $email= $_GET['email'];
    $direccion= $_GET['direccion'];
    $telefono= $_GET['telefono'];
    
    require_once 'conexionUsuario.php';
    $respuesta1 = $conexion->query("SELECT *FROM usuarios WHERE email= '$email'");
    $info1BD = $respuesta1->fetchAll(PDO::FETCH_OBJ);
    $numero1 = count($info1BD);

    $respuesta2 = $conexion->query("SELECT *FROM usuarios WHERE id= '$id'");
    $info2BD = $respuesta2->fetchAll(PDO::FETCH_OBJ);
    $numero2 = count($info2BD);

    if ($numero1 >=1 && $numero2>=1) {?>
        <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">El email y/o el ID que ingreso ya se encuentra registrado.<br>Por favor intente con otro correo y/o ID, o inicie sesión.</p>
        <a class="link" href='../views/register.php'>Regresar</a> &sbnp<a class="link" href='../views/loggin.php'>Iniciar Sesión</a>
    
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
</html><?php
    }else{
        $passencriptado = password_hash($clave, PASSWORD_DEFAULT);
        $registro = $conexion ->prepare("INSERT INTO usuarios (id, nombre_completo, email, clave, telefono, direccion) VALUES (?,?,?,?,?,?);");
        $resultado = $registro->execute([$id, $nombre, $email, $passencriptado, $telefono, $direccion]);
        if ($resultado ===TRUE) {?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">

    <p style="color:white;">Datos registrados con exito.</p>
    <a class="link" href='../views/loggin.php'>Iniciar Sesión</a>&sbnp<a class="link" href='../views/index.php'>Continuar sin Iniciar Sesión</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
</html><?php
        }else{?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">No fue posible registrar sus datos. <br>Por favor valide la información e intente de nuevo.</p>
        <a class="link" href='../views/register.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
        }
    }

}


if (isset($_POST['eliminar'])){
    $id = $_GET['id'];
    include_once 'conexionUsuario.php';
    $eliminar = $conexion->prepare ("DELETE FROM usuarios WHERE id = ?;");
    $respuestael = $eliminar->execute([$id]);
    if ($respuestael === TRUE){
        ?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">Datos eliminados con éxito. <br></p>
        <a class="link" href='../views/listaclientes.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
    } else{
        ?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">No fue posible eliminar los datos. <br></p>
        <a class="link" href='../views/listaclientes.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
    }
}
if(isset($_POST['Login'])){
    session_start();
    $email = $_POST['email'];
    $clave = $_POST['clave'];
    
    require_once 'conexionUsuario.php';
    $respuesta = $conexion->query("SELECT * FROM usuarios WHERE email = '$email'");
    $infoBD = $respuesta->fetch(PDO::FETCH_OBJ);

    if (is_bool($infoBD)) {?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">Email incorrecto. <br></p>
        <a class="link" href='../views/loggin.php'>Intentar de nuevo</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
    } elseif (password_verify($clave, $infoBD->clave)) {
        $_SESSION['loggedin'] = true;
        $_SESSION['name'] = $infoBD->nombre_completo;
        $_SESSION['mail'] = $infoBD->email;;
        $_SESSION['start'] = time();
        $_SESSION['expire'] = $_SESSION['start'] + (5*60);
        ?>
            <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr2.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <h2 style="color:white;">Bienvenido(a) <?php echo $_SESSION['name'];?><br></h2>
        <a class="link" href='../views/index2.php'>Ir a la Página Principal</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br><br>
    <footer>
<?php 
		require_once('../views/footerlay.php');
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
        <?php
    } else {?>
        <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Legendary Motors S.A</title>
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
require_once('../views/navlaycr.php');
    ?>
</nav>
<body class="body">
<center>
<br><br><br><br><br><br><br><br><br><br><br><br><br>
<div class="formulario">
<div class="contenedor">

<p style="color:white;">Email y/o Contraseña incorrectos. <br></p>
    <a class="link" href='../views/loggin.php'>Intentar de nuevo</a>
</div>
</div>
</center>
<br><br><br><br><br><br><br><br><br>
<footer>
<?php 
    require_once('../views/footerlay.php');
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
    <?php
    }
    
}
if(isset($_POST['rcompra'])){
    session_start();
    $ncom = $_POST['ncomcom'];
    $email = $_POST['correocom'];
    $tel = $_POST['telcom'];
    $mensaje = $_POST['mencom'];
    $fecha = $_POST['fechacom'];

    require_once 'conexionUsuario.php';
    $respuesta = $conexion->query("SELECT * FROM usuarios WHERE email = '$email'");
    $infoBD = $respuesta->fetch(PDO::FETCH_OBJ);

    $respuesta2 = $conexion->query("SELECT *FROM rcompra WHERE fecha= '$fecha'");
    $info2BD = $respuesta2->fetchAll(PDO::FETCH_OBJ);
    $numero2 = count($info2BD);

    if ($numero2>=1) {?>
        <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Legendary Motors S.A</title>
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
require_once('../views/navlaycr2.php');
    ?>
</nav>
<body class="body">
<center>
<br><br><br><br><br><br><br><br><br><br><br>
<div class="formulario">
<div class="contenedor">

<p style="color:white;">La fecha solicitada ya se encuentra ocupada. <br>
        Por favor registre los datos de nuevo. <br></p>
    <a class="link" href='../views/rcompra.php'>Regresar</a>
</div>
</div>
</center>
<br><br><br><br><br><br><br><br><br><br>
<footer>
<?php 
    require_once('../views/footerlay.php');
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
    <?php
    } elseif (is_bool($infoBD)) {?>
        <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Legendary Motors S.A</title>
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
require_once('../views/navlaycr2.php');
    ?>
</nav>
<body class="body">
<center>
<br><br><br><br><br><br><br><br><br><br><br>
<div class="formulario">
<div class="contenedor">

<p style="color:white;">El email que registró no corresponde al email de la cuenta que inició sesión. <br>
        Por favor registre los datos de nuevo. <br></p>
    <a class="link" href='../views/rcompra.php'>Regresar</a>
</div>
</div>
</center>
<br><br><br><br><br><br><br><br><br>
<footer>
<?php 
    require_once('../views/footerlay.php');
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
    <?php
    }else {
        $registro = $conexion ->prepare("INSERT INTO rcompra (nombre_completo, email, telefono, mensaje, fecha) VALUES (?,?,?,?,?);");
        $resultado = $registro->execute([$ncom, $email, $tel, $mensaje, $fecha]);
        if ($resultado ===TRUE) {?>
            <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr2.php');
        ?>
    </nav>
    <body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <h3 style="color:white;">Datos registrados con éxito<br></h3>
    <p style="color:white;">Recuerde que la verificación de Reunión deberá llegarle al correo ingresado en los próximos 3 días hábiles, incluyendo su ID de reunión. <br></p>
        <a class="link" href='../views/index2.php'>Seguir Navegando</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><b></b>
    <footer>
    <?php 
        require_once('../views/footerlay.php');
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
        <?php
        }else{?>
            <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr2.php');
        ?>
    </nav>
    <body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">No fue posible registrar sus datos.<br> Por favor Intente de nuevo. <br></p>
        <a class="link" href='../views/rcompra.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br>
    <footer>
    <?php 
        require_once('../views/footerlay.php');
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
        <?php
        }
    }

}
if(isset($_POST['pmanejo'])){
    session_start();
    $ncom = $_POST['ncommanejo'];
    $email = $_POST['correomanejo'];
    $tel = $_POST['telmanejo'];
    $mensaje = $_POST['menmanejo'];
    $fecha = $_POST['fechamanejo'];

    require_once 'conexionUsuario.php';
    $respuesta = $conexion->query("SELECT * FROM usuarios WHERE email = '$email'");
    $infoBD = $respuesta->fetch(PDO::FETCH_OBJ);

    $respuesta2 = $conexion->query("SELECT *FROM pmanejo WHERE fecha= '$fecha'");
    $info2BD = $respuesta2->fetchAll(PDO::FETCH_OBJ);
    $numero2 = count($info2BD);

    if ($numero2>=1) {
        ?>
        <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Legendary Motors S.A</title>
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
require_once('../views/navlaycr2.php');
    ?>
</nav>
<body class="body">
<center>
<br><br><br><br><br><br><br><br><br><br><br>
<div class="formulario">
<div class="contenedor">

<p style="color:white;">La fecha solicitada ya se encuentra ocupada. <br>
        Por favor registre los datos de nuevo. <br></p>
    <a class="link" href='../views/pmanejo.php'>Regresar</a>
</div>
</div>
</center>
<br><br><br><br><br><br><br><br><br><br>
<footer>
<?php 
    require_once('../views/footerlay.php');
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
    <?php
    } elseif (is_bool($infoBD)) {
        ?>
        <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Legendary Motors S.A</title>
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
require_once('../views/navlaycr2.php');
    ?>
</nav>
<body class="body">
<center>
<br><br><br><br><br><br><br><br><br><br><br>
<div class="formulario">
<div class="contenedor">

<p style="color:white;">El email que registró no corresponde al email de la cuenta que inició sesión. <br>
        Por favor registre los datos de nuevo. <br></p>
    <a class="link" href='../views/pmanejo.php'>Regresar</a>
</div>
</div>
</center>
<br><br><br><br><br><br><br><br><br>
<footer>
<?php 
    require_once('../views/footerlay.php');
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
    <?php
    }else {
        $registro = $conexion ->prepare("INSERT INTO pmanejo (nombre_completo, email, telefono, mensaje, fecha) VALUES (?,?,?,?,?);");
        $resultado = $registro->execute([$ncom, $email, $tel, $mensaje, $fecha]);
        if ($resultado ===TRUE) {
            ?>
            <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr2.php');
        ?>
    </nav>
    <body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <h3 style="color:white;">Datos registrados con éxito<br></h3>
    <p style="color:white;">Recuerde que la verificación de Reunión deberá llegarle al correo ingresado en los próximos 3 días hábiles, incluyendo su ID de reunión. <br></p>
        <a class="link" href='../views/index2.php'>Seguir Navegando</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><b></b>
    <footer>
    <?php 
        require_once('../views/footerlay.php');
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
        <?php
        }else{
            ?>
            <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8" />
        <title>Legendary Motors S.A</title>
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
    require_once('../views/navlaycr2.php');
        ?>
    </nav>
    <body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">No fue posible registrar sus datos.<br> Por favor Intente de nuevo. <br></p>
        <a class="link" href='../views/pmanejo.php'>Regresar</a>
    </div>
    </div>
    </center>
    <br><br><br><br><br><br><br><br><br>
    <footer>
    <?php 
        require_once('../views/footerlay.php');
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
        <?php
        }
    }

}
if (isset($_POST['Logout'])){
    session_start();
    session_destroy();
    header('location: ../views/index.php');
}
?>