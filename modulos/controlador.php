<?php
    include ('clases/clientes.php');
	include ('clases/productos.php');
    include ('clases/empleados.php');

    //Clase para productos
	
	class controladorcliente{

		//atributos

		private $cliente;

		//metodos
		
		public function __construct(){
			$this->cliente = new clientes();

		}
		public function index(){
			$resultado = $this->cliente->listar();
			return $resultado;
		}

		public function crear($nom_cli, $dir_cli, $tel_cli, $fecha_nac, $sexo){

			$this->cliente->set("nom_cli", $nom_cli);
			$this->cliente->set("dir_cli", $dir_cli);
			$this->cliente->set("tel_cli", $tel_cli);
			$this->cliente->set("fecha_nac", $fecha_nac);
			$this->cliente->set("sexo", $sexo);


			$resultado = $this->cliente->crear();
			return $resultado;

		}

		public function eliminar($id_cli){
			$this->cliente->set("id_cli", $id_cli);
			$this->cliente->eliminar();

		}

		public function consultar($id_cli){
			$this->cliente->set("id_cli", $id_cli);
			$datos= $this->cliente->consultar();
			return $datos;

		}

		public function editar($id_cli, $nom_cli, $dir_cli, $tel_cli, $fecha_nac, $sexo, ){
			$this->cliente->set("id_cli", $id_cli);
			$this->cliente->set("nom_cli", $nom_cli);
			$this->cliente->set("dir_cli", $dir_cli);
			$this->cliente->set("tel_cli", $tel_cli);
			$this->cliente->set("fecha_nac", $fecha_nac);
			$this->cliente->set("sexo", $sexo);
			$resultado= $this->cliente->editar();
			return $resultado;
		}
	}

	class controladorproducto{
    // Atributos
    private $producto;

    // Métodos

    public function __construct()
    {
        $this->producto = new productos();
    }

    public function index()
    {
        $resultado = $this->producto->listar();
        return $resultado;
    }

    public function crear($nom_prod, $cantidad, $precio_uni, $categoria, $marca, $descripcion)
    {
        $this->producto->set("nom_prod", $nom_prod);
        $this->producto->set("cantidad", $cantidad);
        $this->producto->set("precio_uni", $precio_uni);
        $this->producto->set("categoria", $categoria);
        $this->producto->set("marca", $marca);
        $this->producto->set("descripcion", $descripcion);

        $resultado = $this->producto->crear();
        return $resultado;
    }

    public function eliminar($id_prod)
    {
        $this->producto->set("id_prod", $id_prod);
        $this->producto->eliminar();
    }

    public function consultar($id_prod)
    {
        $this->producto->set("id_prod", $id_prod);
        $datos = $this->producto->consultar();
        return $datos;
    }

    public function editar($id_prod, $nom_prod, $cantidad, $precio_uni, $categoria, $marca, $descripcion)
    {
        $this->producto->set("id_prod", $id_prod);
        $this->producto->set("nom_prod", $nom_prod);
        $this->producto->set("cantidad", $cantidad);
        $this->producto->set("precio_uni", $precio_uni);
        $this->producto->set("categoria", $categoria);
        $this->producto->set("marca", $marca);
        $this->producto->set("descripcion", $descripcion);

        $resultado = $this->producto->editar();
        return $resultado;
    }
}

class controladorempleado{
    // Atributos
    private $empleado;

    // Métodos

    public function __construct()
    {
        $this->empleado = new empleados();
    }

    public function index()
    {
        $resultado = $this->empleado->listar();
        return $resultado;
    }

    public function crear($nom_emp, $dir_emp, $tel_emp, $salario, $puesto)
    {
        $this->empleado->set("nom_emp", $nom_emp);
        $this->empleado->set("dir_emp", $dir_emp);
        $this->empleado->set("tel_emp", $tel_emp);
        $this->empleado->set("salario", $salario);
        $this->empleado->set("puesto", $puesto);

        $resultado = $this->empleado->crear();
        return $resultado;
    }

    public function eliminar($id_emp)
    {
        $this->empleado->set("id_emp", $id_emp);
        $this->empleado->eliminar();
    }

    public function consultar($id_emp)
    {
        $this->empleado->set("id_emp", $id_emp);
        $datos = $this->empleado->consultar();
        return $datos;
    }

    public function editar($id_emp, $nom_emp, $dir_emp, $tel_emp, $salario, $puesto)
{
    $empleado = new empleados();

    $empleado->set("id_emp", $id_emp);
    $empleado->set("nom_emp", $nom_emp);
    $empleado->set("dir_emp", $dir_emp);
    $empleado->set("tel_emp", $tel_emp);
    $empleado->set("salario", $salario);
    $empleado->set("puesto", $puesto);

    return $empleado->editar();
}
}




?>