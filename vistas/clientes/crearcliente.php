<?php
	$controlador = new controladorcliente();

 if(isset($_POST['registrar'])){


    $r= $controlador->crear($_POST['nom_cli'],$_POST['dir_cli'], $_POST['tel_cli'], $_POST['fecha_nac'], $_POST['sexo']);
    echo $r;
    if($r){
      echo "
 
          <script>
              if(confirm(\"¿Desea realizar un nuevo registro?\")){
                    window.location.href='?cargar=crearcliente';
                  }else{
                  window.location.href='?cargar=iniciocliente';
                  }
          </script>";
    
          }
  }


?>

<h1 class="titulo-formulario"><b>Registro de clientes</b></h1>
<section>
    	<div class="container">
    		<div>
    			<div class="col-md-10 col-md-offset-2">
    					<div class="panel panel-primary">
                      
                      <table width="100%" color="#fff">
                      <form action="" method="post" id="frmproducto" enctype="multipart/form-data">
                      <tr class="espacio"> 
                      <td align="right"> <label for="nombre" class="colorlabel">Nombre:</label></td><td><input type="text" class="form-control" name="nom_cli" id="nom_cli" placeholder="Ingresa un nombre" pattern="[a-zA-Z\u00C0-\u017F ]{2,254}" oninvalid="this.setCustomValidity('No se aceptan números')" autofocus required></td>
                      </tr> 
                      <tr class="espacio"> 
                      <td align="right"> <label for="cantidad" class="colorlabel">Dirección:</label></td><td><input type="text" class="form-control" name="dir_cli" id="dir_cli" placeholder="Ingresa la dirección"required></td>
                      </tr> 
                      <tr class="espacio"> 
                       <td align="right"> <label for="precio_uni" class="colorlabel">Teléfono:</label></td><td><input type="text" class="form-control" name="tel_cli" id="tel_cli" placeholder="Ingresa el teléfono "></td>
                      </tr>
                     
                      <tr class="espacio"> 
                      <td align="right"> <label for="fecha_cad" class="colorlabel">Fecha de nacimiento:</label></td><td><input type="date" class="form-control" name="fecha_nac" id="fecha_nac"></td>
                      </tr> 
                      <tr>
                      <tr class="espacio"> 
                      <td align="right"> <label for="clasi" class="colorlabel">Sexo:</label></td><td><select class="form-control" name="sexo" id="sexo" >
                        <option value="Mujer">MUJER</option>
                        <option value="Hombre">Hombre</option>
                      </select>
                      </td>
                      </tr> 
        			  <td align="center" colspan="2"><input type="submit"  name="registrar" class="btn btn-primary" value="Registrar"  title="Registrar"></td>
                      </tr>
                  	  </form>
                      </table>
                      <!-- termina la tabla -->
                      </div>
                      </div>
    			</div>
    		</div>
    	</div>
    </section>
