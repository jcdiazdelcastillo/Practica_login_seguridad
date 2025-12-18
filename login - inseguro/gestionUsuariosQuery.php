<?php
    include 'conexion.php';

    class GestionUsuariosQuery extends Conexion{

        function buscarEmail($email){
            $sql = "SELECT * from usuario WHERE correo ='".$email."'";
            return $this->conexion->query($sql);
        }

        function buscarPassword($email, $pw){
            $sql = "SELECT * from usuario WHERE correo ='".$email."' && pw='".$pw."'";
            return $this->conexion->query($sql);
        }

    }
?>