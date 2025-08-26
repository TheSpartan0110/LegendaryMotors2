<?php
include '../controller/config.php';
include '../controller/carrito.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
        <title>LISTA DEL CARRITO - Legendary Motors S.A</title>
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
        <br>
        <nav>
                <?php
                require_once('navlay5.php');
                ?>
        </nav>
        <br><br>
        <?php

        if (empty(!$_SESSION['CARRITO'])) { ?>
                <br><br><br><br><br><br>
                <center>
                        <!--<div class="masthead-heading1 text-uppercase">LEGENDARY MOTORS</div>-->
                        <form action="../controller/carrito.php" class="formulario" method="POST">

                                <h1>LISTA DEL CARRITO</h1>
                            
                                        <table class="table table-dark table-bordered">
                                                <tbody>

                                                        <tr>
                                                                <th>Descripción</th>
                                                                <th>Cantidad</th>
                                                                <th>Precio</th>
                                                                <th>Total</th>
                                                                <th>--</th>
                                                        </tr>
                                                        <?php $total = 0; ?>
                                                        <?php foreach ($_SESSION['CARRITO'] as $indice => $producto) { ?>
                                                                <tr>
                                                                        <td><?php echo $producto['nombre'] ?></td>
                                                                        <td><?php echo $producto['cantidad'] ?></td>
                                                                        <td><?php echo $producto['precio'] ?></td>
                                                                        <td><?php echo number_format($producto['precio'] * $producto['cantidad'], 2) ?></td>

                                                                        <form action="" method="post">
                                                                                <input type="hidden" name="id" id="id" value="<?php echo $producto['id']; ?>">
                                                                                <td><button class="btn btn-danger" type="submit" name="btnAccion" value="Eliminar">Eliminar</button></td>
                                                                        </form>
                                                                </tr>
                                                                <?php $total = $total + ($producto['precio'] * $producto['cantidad']); ?>
                                                        <?php } ?>
                                                        <tr>
                                                                <td colspan="3" align="right">
                                                                        <h3>Total</h3>
                                                                </td>
                                                                <td align="right">
                                                                        <h3><?php echo number_format($total, 3); ?></h3>
                                                                </td>
                                                                <td></td>
                                                        </tr>
                                                </tbody>
                                        </table>
                              

                        </form>

                <?php } else { ?>
                        <br><br><br><br><br><br>
                        <div class="alert alert-warning">
                                <center>No hay productos en el carrito</center>
                        </div>
                <?php } ?>
                <center><a href="index2.php"><button class="btn btn-danger" type="button">Seguir comprando</button></a></center>
                <br><br><br><br><br><br>
                </center>
                <br><br>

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


<br>
<br>
<br>
<footer>
        <?php
        require_once('footerlay.php');
        ?>
</footer>

</html>