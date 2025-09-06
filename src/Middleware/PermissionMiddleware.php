<?php
class PermissionMiddleware {
    
    // Definir permisos por rol
    private static $permissions = [
        'admin' => [
            'usuarios', 'empleados', 'sucursales', 'menus', 'pedidos', 
            'facturas', 'horastrabajadas', 'inventario', 'movimientoinventario'
        ],
        'gerente' => [
            'empleados', 'menus', 'pedidos', 'facturas', 'horastrabajadas', 
            'inventario', 'movimientoinventario'
        ],
        'empleado' => [
            'menus', 'pedidos', 'facturas'
        ]
    ];
    
    /**
     * Verificar si el usuario tiene acceso a una página específica
     */
    public static function tienePermiso($pagina) {
        if (!isset($_SESSION['user_rol'])) {
            return false;
        }
        
        $rol = $_SESSION['user_rol'];
        
        if (!isset(self::$permissions[$rol])) {
            return false;
        }
        
        return in_array($pagina, self::$permissions[$rol]);
    }
    
    /**
     * Obtener las páginas permitidas para el rol actual
     */
    public static function obtenerPaginasPermitidas() {
        if (!isset($_SESSION['user_rol'])) {
            return [];
        }
        
        $rol = $_SESSION['user_rol'];
        
        if (!isset(self::$permissions[$rol])) {
            return [];
        }
        
        return self::$permissions[$rol];
    }
    
    /**
     * Verificar acceso y redirigir si no tiene permisos
     */
    public static function verificarAcceso($pagina) {
        if (!self::tienePermiso($pagina)) {
            $_SESSION['error_message'] = 'No tienes permisos para acceder a esta página.';
            header('Location: index.php');
            exit();
        }
    }
    
    /**
     * Obtener el nombre de la página actual
     */
    public static function obtenerPaginaActual() {
        $script = $_SERVER['SCRIPT_NAME'];
        $pagina = basename($script, '.php');
        return $pagina;
    }
}
?> 