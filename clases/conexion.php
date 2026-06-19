<?php
    class conexion{
        private $host;
        private $user;
        private $pass;
        private $db;
        private $con;

        //metodos
        public function __construct(){
            $this->host = "localhost";
            $this->user = "root";
            $this->pass = "";
            $this->db = "refaccionaria"; //nombre de la base de datos

            $this->con = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
            if($this->con){
                mysqli_select_db($this->con, $this->db);
                $this->con->set_charset("UTF8");
    } else{
        die("Error de conexion: " . mysqli_connect_error());
    }
    }
    public function consultaSimple($sql){
        mysqli_query($this->con, $sql);
    }
    public function consultaRetorno($sql){
        $consulta = mysqli_query($this->con, $sql);
        return $consulta;
    }
    public function getConexion(){
        return $this->con;
    }
    }
?>