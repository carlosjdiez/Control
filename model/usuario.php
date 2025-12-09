<?php
require_once 'db.php';

class Usuario {
    public static function login(string $email, string $password) {
        $conn = DB::connect();
        $stmt = $conn->prepare("SELECT id, email, rol, password FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $usuario = $res->fetch_assoc();
            if (password_verify($password, $usuario['password'])) {
                // devolvemos sin el hash
                unset($usuario['password']);
                return $usuario;
            }
        }
        return false;
    }
}

?>