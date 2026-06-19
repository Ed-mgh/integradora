<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
class enrutador
{
    public $con;

    public function __construct()
    {
        $this->con = new conexion();
    }

    public function cargarVista($vista)
    {
        if (@$_SESSION['validada'] == 1) {

            switch ($vista) {

                case "crearcliente":
                    include_once('vistas/clientes/' . $vista . '.php');
                    break;

                case "editarcliente":
                    include_once('vistas/clientes/' . $vista . '.php');
                    break;

                case "eliminarcliente":
                    include_once('vistas/clientes/' . $vista . '.php');
                    break;

                case "iniciocliente":
                    include_once('vistas/clientes/' . $vista . '.php');
                    break;
                case "crearproducto":
                    include_once('vistas/productos/' . $vista . '.php');
                    break;
                case "editarproducto":
                    include_once('vistas/productos/' . $vista . '.php');
                    break;

                case "eliminarproducto":
                    include_once('vistas/productos/' . $vista . '.php');
                    break;

                case "inicioproducto":
                    include_once('vistas/productos/' . $vista . '.php');
                    break;
                case "crearempleado":
                    include_once('vistas/empleados/' . $vista . '.php');
                    break;
                case "editarempleado":
                    include_once('vistas/empleados/' . $vista . '.php');
                    break;  
                case "eliminarempleado":
                    include_once('vistas/empleados/' . $vista . '.php');
                    break;
                case "inicioempleado":
                    include_once('vistas/empleados/' . $vista . '.php');
                    break;

                case "cerrar":
                    session_destroy();
                    echo " <script language='JavaScript'> window.location.href='index.html'; </script>";
                    break;

                default:
                    include_once('vistas/error.php');
            }

        } else {
            include_once('index2.php');
        }
    }

    public function validarGet($variable)
    {
        if (isset($variable)) {
            return true;
        } else {

            if (@$_SESSION['validada'] == 1 && @$_SESSION['bandera'] == 1)
                include_once('vistas/productos/inicioproducto.php');
            else if (@$_SESSION['validada'] == 1 && @$_SESSION['bandera'] == 2)
                include_once('vistas/usuarios/inicioUsuario.php');
            else
                echo " <script language='JavaScript'> window.location.href='index.html'; </script>";
        }
    }
}
?>