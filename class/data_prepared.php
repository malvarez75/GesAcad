<?php
class data extends sources {
    var $conexion;
    var $bit_conexion;
    var $bdatos;
    var $resultado;
    var $numregistros;
    var $ano_act;
    var $registro;
    var $listado;
    var $sql_consulta;
    var $conectado=false;
    var $servidor_conectado=0;
    var $affected_rows=0;
    var $id_inserted=0;
    var $campos;

    public function __construct() {
        @session_start();
        date_default_timezone_set("America/Bogota");
        $ano = date('Y', time());
        $this->ano_act = $ano;

        if(isset($_SESSION['ie'])){
            $this->bdatos = $this->bdatos_car.$_SESSION['ie'];
            $this->bd_conectar();
            if(!$this->conectado && isset($this->bdatos_car2)){
                $this->bdatos = $this->bdatos_car2.$_SESSION['ie'];
            }
        }
        return true;
    }

    function bd_conectar() {
        $this->servidor_conectado=1;
        $this->conectado = true;
        $this->conexion = @mysqli_connect($this->iphost, $this->usuario, $this->contrasena, $this->bdatos);
        if(!$this->conexion){
            $this->conectado=false;
            $this->servidor_conectado=0;
        } else {
            mysqli_set_charset($this->conexion, 'utf8mb4');
        }
        return $this->conectado;
    }

    function bd_desconectar(){
        @mysqli_close($this->conexion);
        $this->conectado=false;
    }

    // Método genérico para ejecutar consultas preparadas
    function bd_preparar_consulta($sql, $params = [], $types = '') {
        if(!$this->conectado){ $this->bd_conectar(); }
        $stmt = $this->conexion->prepare($sql);
        if($stmt === false){
            throw new Exception("Error en la preparación de la consulta: ".$this->conexion->error);
        }
        if(!empty($params)){
            if($types === ''){
                // Si no se especifican tipos, asumimos todos como strings
                $types = str_repeat('s', count($params));
            }
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $this->affected_rows = $stmt->affected_rows;
        $this->id_inserted = $stmt->insert_id;
        $stmt->close();
        return $result;
    }

    // SELECT con parámetros
    function bd_consultar($sql, $params = [], $types = '', $desconeccion=''){
        $this->resultado = $this->bd_preparar_consulta($sql, $params, $types);
        $this->numregistros = ($this->resultado) ? $this->resultado->num_rows : 0;
        if($this->resultado){
            $this->campos = [];
            while($metadatos = $this->resultado->fetch_field()){
                if($metadatos && $metadatos->name != "id"){
                    $this->campos[] = $metadatos->name;
                }
            }
        }
        if($desconeccion==""){ $this->bd_desconectar(); }
        return $this->affected_rows;
    }

    // INSERT
    function bd_insertar($sql, $params = [], $types = '', $desconeccion=''){
        $this->bd_preparar_consulta($sql, $params, $types);
        if($desconeccion==""){ $this->bd_desconectar(); }
        return $this->id_inserted;
    }

    // UPDATE / DELETE
    function bd_modificar($sql, $params = [], $types = '', $desconeccion=''){
        $this->bd_preparar_consulta($sql, $params, $types);
        if($desconeccion==""){ $this->bd_desconectar(); }
        return $this->affected_rows;
    }

    // Listado de resultados
    function bd_listado_consulta($sql, $params = [], $types = ''){
        $this->resultado = $this->bd_preparar_consulta($sql, $params, $types);
        $this->listado = [];
        if($this->resultado && $this->resultado->num_rows > 0){
            while($row = $this->resultado->fetch_assoc()){
                $this->listado[] = $row;
            }
        }
        $this->numregistros = count($this->listado);
        return $this->listado;
    }
}
?>