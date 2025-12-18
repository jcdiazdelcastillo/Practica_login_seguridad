<?php
    include 'conexion.php';

    class GestionUsuariosPrepare extends Conexion {

        function buscarEmail($email) {
            $sql = "SELECT * FROM usuario WHERE correo = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            return $stmt->get_result();
        }

        function buscarPassword($email, $pw) {
            $sql = "SELECT * FROM usuario WHERE correo = ? AND pw = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("ss", $email, $pw);
            $stmt->execute();
            return $stmt->get_result();
        }

    }
?>