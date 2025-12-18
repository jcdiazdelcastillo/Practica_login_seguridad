<?php
    include 'gestionUsuariosPrepare.php';
    
    $mensaje=null;

    if(isset($_POST['correo']) && isset($_POST['password'])){

        $consultas = new GestionUsuariosPrepare();

        $correo=$_POST['correo'];
        $password = $_POST['password'];

        $CorreoEncontrado = $consultas->buscarEmail($correo);

        if($CorreoEncontrado->num_rows>0){

            $PasswordEncontrado=$consultas->buscarPassword($correo, $password);
            if($PasswordEncontrado->num_rows>0){
                header("Location: validar.php");
                exit();
            }else{
                $mensaje="Contraseña incorrecta";
            }
        }else{
            $mensaje="Usuario no registrado";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css">
        <title>Document</title>
    </head>
    <body>
        <div>
            <form action="index.php" method="POST">
                <label for="correo">Correo: </label>
                <input type="text" id="email" name="correo">
                <label for="password">Password: </label>
                <input type="password" id="password" name="password">
                <input type="submit" value="enviar">
            </form>
            <div id="mensaje">
                <?php
                    if($mensaje!=null){
                        echo $mensaje;
                    }
                ?>
            </div>
        </div>
    </body>
</html>