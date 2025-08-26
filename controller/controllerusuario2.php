<?php 

if (isset($_POST['registraradmin'])) {
    $id= $_POST['id'];
    $nombre= $_POST['nombre'];
    $clave=$_POST['clave'];
    $email= $_POST['email'];
    $direccion= $_POST['direccion'];
    $telefono= $_POST['telefono'];
    
    require_once 'conexionUsuario.php';
    $respuesta1 = $conexion->query("SELECT *FROM administrador WHERE email= '$email'");
    $info1BD = $respuesta1->fetchAll(PDO::FETCH_OBJ);
    $numero1 = count($info1BD);

    $respuesta2 = $conexion->query("SELECT *FROM administrador WHERE id= '$id'");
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
    <br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">El email y/o el ID que ingreso ya se encuentra registrado.<br>Por favor intente con otro correo y/o ID, o inicie sesión.</p>
        <a class="link" href='../views/registeradmin.php'>Regresar</a> &sbnp<a class="link" href='../views/logginadmin.php'>Iniciar Sesión</a>
    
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
        $registro = $conexion ->prepare("INSERT INTO administrador (id, nombre_completo, email, clave, telefono, direccion) VALUES (?,?,?,?,?,?);");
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
    <br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">

    <p style="color:white;">Datos registrados con exito.</p>
    <a class="link" href='../views/logginadmin.php'>Iniciar Sesión</a>&sbnp<a class="link" href='../views/index.php'>Continuar sin Iniciar Sesión</a>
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
    <br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">No fue posible registrar sus datos. <br>Por favor valide la información e intente de nuevo.</p>
        <a class="link" href='../views/registeradmin.php'>Regresar</a>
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
if(isset($_POST['Loginadmin'])){
    session_start();
    $email = $_POST['email'];
    $clave = $_POST['clave'];
    
    require_once 'conexionUsuario.php';
    $respuesta = $conexion->query("SELECT * FROM administrador WHERE email = '$email'");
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
    <br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <p style="color:white;">Email incorrecto. <br></p>
        <a class="link" href='../views/logginadmin.php'>Intentar de nuevo</a>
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
    require_once('../views/navlayadmin.php');
        ?>
</nav>
<body class="body">
    <center>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="formulario">
    <div class="contenedor">
    
    <h2 style="color:white;">Bienvenido(a) <?php echo $_SESSION['name'];?><br></h2>
        <a class="link" href='../views/indexadmin.php'>Ir a la Página de Administrador</a>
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
<br><br><br><br><br><br><br>
<div class="formulario">
<div class="contenedor">

<p style="color:white;">Email y/o Contraseña incorrectos. <br></p>
    <a class="link" href='../views/logginadmin.php'>Intentar de nuevo</a>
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
if (isset($_POST['Logout'])){
    session_start();
    session_destroy();
    header('location: ../views/index.php');
}
?>