<?php
    
    if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
      
    $mensaje = "";


    if(isset($_POST['btnAccion'])){
        switch($_POST['btnAccion']){
            case 'Comprar':
                
                    if(is_numeric( $_POST['id'])){
                        $ID = ( $_POST['id']);
                        $mensaje.="ID Correcto... ".$ID."<br/>";
                    }else{
                        $mensaje.="Upss... ID Incorecto".$ID."<br/>";
                    }


                    if(is_string( $_POST['nombre'])){
                        $NOMBRE = ( $_POST['nombre']);
                        $mensaje.="Nombre ".$NOMBRE."<br/>";
                    }else{
                        $mensaje.="Upss... Algo paso con tu nombre".$NOMBRE."<br/>";
                    }


                    if(is_numeric( $_POST['cantidad'])){
                        $CANTIDAD = ( $_POST['cantidad']);
                        $mensaje.="Cantidad ".$CANTIDAD."<br/>";
                    }else{
                        $mensaje.="Upss... ID Incorecto".$CANTIDAD."<br/>";
                    }


                    if(is_numeric( $_POST['precio'])){
                        $PRECIO = ( $_POST['precio']);
                        $mensaje.="El precio es... ".$PRECIO."<br/>";
                    }else{
                        $mensaje.="Upss... ID Incorecto".$PRECIO."<br/>";
                    }
                  
                    if(!isset($_SESSION['CARRITO'])){
                        $producto=array(
                            'id'=> $ID,
                            'nombre'=> $NOMBRE,
                            'cantidad'=> $CANTIDAD,
                            'precio'=> $PRECIO 
                        );
                        $_SESSION['CARRITO'][0]=$producto;
                    }
                    else{
                        $numeroproductos=count($_SESSION['CARRITO']);
                        $producto=array(
                            'id'=> $ID,
                            'nombre'=> $NOMBRE,
                            'cantidad'=> $CANTIDAD,
                            'precio'=> $PRECIO 
                        );
                        $_SESSION['CARRITO'][$numeroproductos]=$producto;


                    }
                 $mensaje= print_r($_SESSION, true);
                break;
                case "Eliminar":
                    if(is_numeric($_POST['id'])){

                        $ID = ( $_POST['id']);
                        $mensaje.="ID Correcto... ".$ID."<br/>";

                        foreach($_SESSION['CARRITO'] as $indice=>$producto){

                            if($producto['id']==$ID){
                                unset($_SESSION['CARRITO'][$indice]);
                                echo "<script>alert('Elemento borrado');</script>";
                            }

                        }
                    }else{
                        $mensaje.="Upss... ID Incorecto".$ID."<br/>";

                    }
                
                break;
        }
header('location:../views/vistacarro.php');

    }
?>