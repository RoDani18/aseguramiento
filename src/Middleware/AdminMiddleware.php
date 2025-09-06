<?php
class AdminMiddleware {
    
    public static function verificarAdmin() {
        session_start();
        
        // Verificar si el usuario está logueado
        if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
            header('Location: login.php');
            exit();
        }
        
        // Verificar si el usuario es admin
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            // Redirigir con mensaje de error
            $_SESSION['error_message'] = 'Acceso denegado. Solo los administradores pueden acceder a esta sección.';
            header('Location: index.php');
            exit();
        }
        
        return true;
    }
    
    public static function esAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
    }
    
    public static function obtenerRolUsuario() {
        return isset($_SESSION['user_rol']) ? $_SESSION['user_rol'] : null;
    }
    
    public static function verificarAutenticacion() {
        session_start();
        
        if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
            header('Location: login.php');
            exit();
        }
        
        return true;
    }
}
?>