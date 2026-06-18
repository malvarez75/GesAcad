<?php
   class data extends sources{  
      var $conexion;
      var $resultado;
      var $numregistros;
      var $ano_act;
      var $bdatos;
      var $listado;
      var $sql_consulta;
      var $conectado=false;
      var $servidor_conectado=0;
      var $affected_rows=0;
      var $id_inserted=0;
      var $campos;
      
      public function __construct()
      {
        @session_start();
        if(isset($_SESSION['ano_lec'])){
          $ano=$_SESSION['ano_lec'];
        }else{
          date_default_timezone_set("America/Bogota");
          $ano=date('Y', time());
        }
        $this->ano_act = $ano;
     	  if(isset($_SESSION['ie'])){$this->bdatos = $this->bdatos_pacad.$ano.$_SESSION['ie'];}
        return true;
      }
	  
      function bd_base ($base, $ie='')
      {
        if($ie==""){
          @session_start();
          $this->bdatos =$base.$_SESSION['ie'];
        }else{
          $this->bdatos =$base.$ie;
        }
        return @mysqli_select_db($this->conexion, $this->bdatos);
      }

      function bd_base_gen (){
        $this->bdatos =$this->bdatos_gen;
        return @mysqli_select_db($this->conexion, $this->bdatos); 
      }
      
       function bd_base_sola ($base)
      {
        $this->bdatos =$base;
        return @mysqli_select_db($this->conexion, $this->bdatos); 
      }

      function bd_conectar ()
      {  
         $this->servidor_conectado=1;
         $this->conectado = true;
         $this->conexion = @mysqli_connect($this->iphost, $this->usuario, $this->contrasena, $this->bdatos);
         if (!$this->conexion){
           $this->conectado=false;
           $this->servidor_conectado=0;
         }else{
            @mysqli_query ($this->conexion, "SET NAMES 'utf8'");
            $_SESSION['ano_lec']=$this->ano_act;
         }
         
         return ($this->conectado);
      }
      
      function bd_desconectar ()
      {  
        mysqli_close($this->conexion);
        $this->conectado=false;
      }
      
      function bd_consultar ($sql,$desconeccion="")
      {  
         if($this->numregistros>0){$this->bd_liberar_consulta();}
         if(!$this->conectado){$this->bd_conectar();}
         if($this->conectado){
            $this->sql_consulta=$sql;
            /*$log="[".date("Y-m-d H:i")."] sql_consulta: ".$sql."\n\n";
            file_put_contents("log_bd_consultar.log",$log,FILE_APPEND);*/         
            if($this->resultado){
               $this->bd_liberar_consulta();
               /*$log="[".date("Y-m-d H:i")."] se liberó consulta\n\n";
               file_put_contents("log_bd_consultar.log",$log,FILE_APPEND);*/
            }
            $this->resultado = @mysqli_query($this->conexion,$sql);
            if ($this->resultado === false) {
               /*$log="[".date("Y-m-d H:i")."] Error: ".@mysqli_error($this->conexion)."\n\n";
               file_put_contents("log_bd_consultar.log",$log,FILE_APPEND); */
            }else{
               /*$log="[".date("Y-m-d H:i")."] No hubo Error\n\n";
               file_put_contents("log_bd_consultar.log",$log,FILE_APPEND);*/
            }
            $this->numregistros = @mysqli_num_rows($this->resultado);
            $this->affected_rows = @mysqli_affected_rows($this->conexion);
            /*$log="[".date("Y-m-d H:i")."] numregistros: ".$this->numregistros."\n\n";
            file_put_contents("log_bd_consultar.log",$log,FILE_APPEND);
            $log="[".date("Y-m-d H:i")."] affected_rows: ".$this->affected_rows."\n\n";
            file_put_contents("log_bd_consultar.log",$log,FILE_APPEND);*/
            if($desconeccion==""){
              $this->bd_desconectar();
            }
          }
          
      }

      function bd_crear_tabla ($sql, $desconeccion = '')
      {  
          if(!$this->conectado){
              $this->bd_conectar();
          }
          
          if(!$this->conectado){
              print "Error: No se pudo conectar a la base de datos<br>";
              return false;
          }
          
          $this->sql_consulta = $sql;
          $this->resultado = mysqli_query($this->conexion, $sql);
          
          if ($this->resultado) {
              $this->affected_rows = @mysqli_affected_rows($this->conexion);
              
              // Determinar el tipo de operación para el mensaje
              if (stripos($sql, 'CREATE TABLE') !== false) {
                  print "Tabla creada exitosamente<br>";
              } elseif (stripos($sql, 'ALTER TABLE') !== false) {
                  print "Tabla modificada exitosamente<br>";
              } else {
                  print "Operación DDL ejecutada exitosamente<br>";
              }              
              $exito = true;
          } else {
              $error = mysqli_error($this->conexion);
              print "Error en operación DDL: " . $error . "<br>";
              print "SQL: " . $sql . "<br>";              
              $exito = false;
          }
          
          if($desconeccion == ""){
              $this->bd_desconectar();
          }
          
          return $exito;
      }  
 
      function bd_campos($tabla_origen,$desconeccion=""){
        $this->campos=array();
        $sql="select * from ".$tabla_origen;
        $this->sql_consulta=$sql;
        $this->bd_conectar();
        $this->resultado = mysqli_query($this->conexion,$sql);
        while ($metadatos = mysqli_fetch_field($this->resultado)){
           if ($metadatos){
              if($metadatos->name!="id"){
                $this->campos[]=$metadatos->name;
              }
           }
        }
        if($desconeccion==""){
           $this->bd_desconectar();
         }   
      }

      function bd_listado_consulta($sql,$cam_filtro="",$filtro="",$cam_ord1,$sentido1,$cam_ord2="",$sentido2="",$tab_filtro="")
      {
         $encabezados = array();
         $this->listado= array();
         $obj_fun= new functions();
         
         if($filtro!=""){
            $posw = strpos(strtoupper($sql), "WHERE");
            if($posw=== false){
              $pos1 = strpos($cam_filtro, 'gru');
              $pos2 = strpos($cam_filtro, 'gra');
              
              if(($pos1===false)&&($pos2===false)){
                $sql.=" where (".$cam_filtro." like '%".$filtro."%')"; 
              }else{
                $sql.=" where (".$cam_filtro." like '".$filtro."%')"; 
              }
            }else{
              if(($pos1===false)&&($pos2===false)){
                $sql.=" and (".$cam_filtro." like '%".$filtro."%')";
              }else{
                $sql.=" and (".$cam_filtro." like '".$filtro."%')";
              }
            }           
         }
         if($cam_ord1!=""){
            $sql.=" ORDER BY ".$cam_ord1;
            if($sentido1!="1")
              $sql.=" DESC";
         }
         if($cam_ord2!=""){
            $sql.=", ".$cam_ord2;
            if($sentido2!="1")
              $sql.=" DESC";
         }
         
         $this->sql_consulta=$sql;
         $this->bd_conectar();
         $this->resultado = mysqli_query($this->conexion,$sql);
         $this->numregistros = @mysqli_num_rows($this->resultado);
         if($this->numregistros>0)
         {
            while ($metadatos = mysqli_fetch_field($this->resultado)){
               if ($metadatos){
                  $encabezados[]=$metadatos->name;
               }
            }
            $i=0;            
            while($i<$this->numregistros)
            {
               $reg=@mysqli_fetch_array($this->resultado); 
               for($k=0;$k<count($encabezados);$k++)
               {
                  if($encabezados[$k]=='id')
                  {
                     $registro['id']=$reg[$k];                     
                  }
                  else
                  {
                     $registro[$k]=$reg[$k];
                  }
               }
                $this->listado[]=$registro;                  
               $i++;
            }
         }
         $this->bd_desconectar();    
      }     
      function bd_listado_consulta2($sql,$cam_filtro="",$filtro="",$cam_ord1,$sentido1,$cam_ord2='',$sentido2='')
      {
         $encabezados = array();
         $this->listado= array();
         $obj_fun= new functions();

         if($filtro!=""){
            $posw = strpos(strtoupper($sql), "WHERE");
            if($posw!== false){
               $sql.=" and (".$cam_filtro." like '%".($filtro)."%')";
            }else{
               $sql.=" where (".$cam_filtro." like '%".($filtro)."%')";
            }
         }
         $this->sql_consulta=$sql;
         $this->bd_conectar();
         $this->resultado = mysqli_query($this->conexion,$sql);
         $this->numregistros = @mysqli_num_rows($this->resultado);
         if($this->numregistros>0)
         {
            //$j = 0;
            while ($metadatos = mysqli_fetch_field($this->resultado)) {
               if ($metadatos)
               {
                  $encabezados[]=$metadatos->name;
               }
               //$j++;
            }            
            $i=0;
            
            while($i<$this->numregistros)
            {
               $reg=@mysqli_fetch_array($this->resultado); 
               for($k=0;$k<count($encabezados);$k++)
               {
                  if(strpos($encabezados[$k],'id')===false)
                  {
                     $registro[$k]=($reg[$k]);
                  }
                  else
                  {
                     $registro[$k]=($reg[$k]);
                     $registro['id']=$reg[$k];
                  }
               }
               /*if($filtro!="")
               {
                  $filtro=trim($filtro);
                  $pos = strpos($registro[$cam_filtro], $filtro);
                  if($pos!== false)
                  {
                     if($pos===0){
                        $this->listado[]=$registro;                  
                     }    
                  }
               }
               else
               {*/
                  $this->listado[]=$registro;                  
               //}
               $i++;
            }
            $this->numregistros=count($this->listado);
            if(count($this->listado)>0)
            {
               foreach ($this->listado as $key => $fila) 
               {
                  $vector1[$key]  = $obj_fun->quitar_tildes($fila[$cam_ord1]); // columna de primera ordenacion
                  if($cam_ord2!="")
                  {
                     $vector2[$key]  = $obj_fun->quitar_tildes($fila[$cam_ord2]); // columna de segunda ordenación
                  }
               }
               if($cam_ord2=="")
               {
                  if($sentido1==1)
                  {
                     array_multisort($vector1, SORT_ASC, $this->listado);            
                  }
                  else
                  {
                     array_multisort($vector1, SORT_DESC, $this->listado);            
                  }
               }
               else
               {
                  if($sentido1==1)
                  {
                     if($sentido2==1)
                     {
                        array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $this->listado);
                     }
                     else
                     {
                        array_multisort($vector1, SORT_ASC,$vector2, SORT_DESC, $this->listado);
                     }
                  }
                  else
                  {
                     if($sentido2==1)
                     {
                        array_multisort($vector1, SORT_DESC,$vector2, SORT_ASC, $this->listado);
                     }
                     else
                     {
                        array_multisort($vector1, SORT_DESC,$vector2, SORT_DESC, $this->listado);
                     }
                  }
               }
            }
         }
         $this->bd_desconectar();         
      }    
      function bd_extraer ()
      {
        return (@mysqli_fetch_array($this->resultado));
      }
      
      function bd_liberar_consulta ()
      { 
         $this->numregistros = 0;
         @mysqli_free_result($this->resultado);
      }
      
      function bd_insertar($tabla, $campos, $valores,$desconeccion="")
      {
         $sql = "INSERT INTO ". $tabla . " (". $campos . ") VALUES (" . $valores .")";
         $this->sql_consulta=$sql;
         if(!$this->conectado){$this->bd_conectar();}
         if($this->conectado){
            $this->resultado = mysqli_query($this->conexion,$sql);
            $this->id_inserted = @mysqli_insert_id($this->conexion);
            if($desconeccion==""){$this->bd_desconectar();}
            return $this->id_inserted;
         }else{
            return false;
         }
      }

      function bd_guardar($tabla,$variables)
      {
         $obj_fun= new functions();

         $can_cam=count($variables)-1;
         $campos="";
         for($x=0;$x<=($can_cam-1);$x++)
         {
            $campos.="cp".$x.",";
         }
         $campos.="cp".$can_cam;
         $valores="";
         for($x=0;$x<=($can_cam-1);$x++)
         {
            $valores.="'".$variables[$x]."',";
         }
         $valores.="'".$variables[$x]."'";
         /*$texto1="<h1>Campos</h1>
                  <p>".$campos."</p>";
         $texto1.="<p>Valores</p>
                  <p>".$valores."</p>";
         return $texto1;*/
         $this->bd_insertar($tabla, $campos, $valores);
      }

      function bd_insertar_nw($tabla, $arr_cam)
      {
        for($k=0;$k<=count($arr_cam)-2;$k++)
        {
          $campos.="cp".$k.",";
        }
        $campos.="cp".(count($arr_cam)-1);
        for($k=0;$k<=count($arr_cam)-2;$k++)
        {
          $valores.="'".$arr_cam[$k]."',";
        }
        $valores.="'".$arr_cam[count($arr_cam)-1]."'";

        $sql = "INSERT INTO ". $tabla . " (". $campos . ") VALUES (" . $valores .")";
        $this->sql_consulta=$sql;
        $this->bd_conectar($this->iphost, $this->usuario, $this->contrasena, $this->bdatos);
        $this->resultado = mysql_query($sql, $this->conexion);
        $this->bd_desconectar();
        
        return ($sql);
      }

      function bd_eliminar($tabla, $criterio,$desconeccion="")
      {
         $sql = "DELETE FROM ".$tabla. " WHERE (". $criterio.")";
         $this->sql_consulta=$sql;
         if(!$this->conectado){$this->bd_conectar();}
         if($this->conectado){
           $this->resultado = mysqli_query($this->conexion,$sql);
           if($desconeccion==""){$this->bd_desconectar();}
         }
      }
	  
      function bd_eliminar_cond($tabla, $condicion,$desconeccion="")
      {
         $sql = "DELETE FROM ".$tabla. " WHERE ". $condicion;
         $this->sql_consulta=$sql;
         if(!$this->conectado){$this->bd_conectar();}
         if($this->conectado){
           $this->resultado = mysqli_query($this->conexion,$sql);
           if($desconeccion==""){$this->bd_desconectar();}
         }
      }
      
      function bd_modificar_cond($tabla, $valores, $condicion='',$desconeccion="")
      {
        if($condicion!='')
        {
          $sql = "UPDATE ".$tabla. " SET ". $valores . " WHERE " . $condicion;
        }
        else
        {
          $sql = "UPDATE ".$tabla. " SET ". $valores;
        }
        $this->sql_consulta=$sql;
        if(!$this->conectado){$this->bd_conectar();}
        if($this->conectado){
          $this->resultado = mysqli_query($this->conexion,$sql);
          if($desconeccion==""){$this->bd_desconectar();}
        }
      }
	  
      function bd_limpiar($tabla)
      {
         $sql = "truncate table ".$tabla;
         $this->sql_consulta=$sql;
         $this->bd_conectar($this->iphost, $this->usuario, $this->contrasena, $this->bdatos);
         $this->resultado = mysqli_query($this->conexion,$sql);
         $this->bd_desconectar();
      }
   }
?>
