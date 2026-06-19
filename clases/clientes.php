<?php
include_once('conexion.php');

class clientes{

	//atributos

	private $id_cli;
	private $nom_cli;
	private $dir_cli;
	private $tel_cli;
	private $fecha_nac;
	
	private $sexo;
	private $con;

	//metodos

	public function __construct(){

		$this->con = new conexion();
	}

	public function set($atributo, $contenido){
		$this->$atributo = $contenido;
	}

	public function get($atributo){
		return $this->$atributo;
	}

	public function listar(){
		$sql = "SELECT * FROM clientes";
		$resultado = $this->con->consultaRetorno($sql);
		return $resultado;
	}

	public function filtrar($valor){
		$sql = "SELECT * FROM clientes where nom_cli like  '$valor%'";
		$resultado = $this->con->consultaRetorno($sql);
		return $resultado;
	}

	public function crear(){

		$sql = "INSERT INTO clientes(nom_cli,dir_cli,tel_cli,fecha_nac,sexo) 
		        VALUES ('{$this->nom_cli}', '{$this->dir_cli}', '{$this->tel_cli}','{$this->fecha_nac}','{$this->sexo}')";

		$this->con->consultaSimple($sql);
		return true;
	}

	public function eliminar(){
		$sql = "DELETE FROM clientes WHERE id_cli ='{$this->id_cli}'";
		$resultado = $this->con->consultaRetorno($sql);
		
		
	}

	public function consultar(){

		$sql = "SELECT * FROM clientes WHERE id_cli = '{$this->id_cli}'";
		$resultado = $this->con->consultaRetorno($sql);
		$row = mysqli_fetch_assoc($resultado);

		//set

		$this->id_cli = $row['id_cli'];
		$this->nom_cli = $row['nom_cli'];
		$this->dir_cli = $row['dir_cli'];
		$this->tel_cli = $row['tel_cli'];
		$this->fecha_nac = $row['fecha_nac'];
		$this->sexo = $row['sexo'];
		 return $row;
	}

	public function editar(){
		$sql = "UPDATE clientes SET nom_cli = '{$this->nom_cli}', dir_cli = '{$this->dir_cli}', tel_cli = '{$this->tel_cli}', 
		fecha_nac = '{$this->fecha_nac}', sexo = '{$this->sexo}' WHERE id_cli = '{$this->id_cli}'";
		$this->con->consultaSimple($sql);
		return true;
	}

	
}
?>