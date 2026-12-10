<!DOCTYPE html>
<html lang="es">
<?php 
require("engine/functions.php");
require_once( "config.php" );
require_once( "functions.php" );
?>
<head>
<SCRIPT LANGUAGE="JavaScript">
<!--
function abrir_ventana(url,nombre,caract) {
window.open(url,nombre,caract); 
}
//-->
</SCRIPT> 
    <meta charset="UTF-8">
    <meta charset="iso-8859-1"> 
    <title><?php print $webtitle; ?></title>
    <!-- depurador.css -->
    <link rel="stylesheet" type="text/css" href="./resource/depurador.css" />
  

</head>
<body>
<table class="backg" width="100%" height="100%">
    <tr>
        <td>
            
          
        
          </td>
          </tr>
          
          <tr>
          <td>
                  
          <!-- diseño body -->
         <table align="center" width="90%" height="100%" cellspacing="5">
           
          
           
            <tr>

                 <td width="50%" id="td5" align="center">
                     

                     
                   
					<form method="post" name=regform action=newreg.php>
					<?php 
					/*$width = stripslashes($_REQUEST['width']);*/
					/*echo $width.'width';*/
					$id = rand(100000000,999999999);
					?>
					<table>
					
					<tr><td>
				   <input id="inputregister" name="id" type=text value="<?=$id?>" readonly /><br>
				   </td><td><span>ID de Registro</span></td></tr>
					
					<tr><td>
				   <input id="inputregister" name="name1" type=text placeholder="Primer Nombre" /><br>
				   </td><td><span>Primer Nombre</span></td></tr>
				   
				   
				   
				   <tr><td>
				   <input id="inputregister" name="lastname1" type=text placeholder="Primer Apellido"/><br>
				   </td><td><span>Primer Apellido</span></td></tr>
				   
				   
				   
					<tr><td>
				   <input id="inputregister" name="user" type=text placeholder="Usuario" maxlength=12 /><br>
				   </td><td><span>Usuario</span></td></tr>
				
					<tr><td>
				   <input id="inputregister" name="pass" type=password placeholder="Contraceña" maxlength=12 /><br>
				   	</td><td><span>Contrace&ntilde;a</span></td></tr>
				   
				   <tr><td>
				   <input id="inputregister" name="repass" type=password placeholder="Repite Contraceña" maxlength=12 /><br>
				   </td><td><span>Repite Contrace&ntilde;a</span></td></tr>
				   <tr><td>
				   <input id="inputregister" name="email" type=email placeholder="Correo Electronico" /><br>
				   </td><td><span>Correo Electronico</span></td></tr>
				   
				   <tr><td>
				   <input id="inputregister" name="datebirth" type=date placeholder="Fecha de Nacimiento" /><br>
				   </td><td><span>Fecha De Nacimiento</span></td></tr>
				   
				   <tr><td>
				   <select id="inputregister" name="gender">
				   <option id="inputregister" name="gender">Hombre</option>
				   <option id="inputregister" name="gender">Mujer</option>
				   </select><br>
				   </td><td><span>Genero</span></td></tr>
				   
				   <tr><td>
					
					

				   
<select>
	<?php
for ($i=0; $i < 241; $i++) { 
	echo '<option>'.$country[$i].'</option>';
}
	?>
</select>
				   </td><td>

				   	<span>Pais</span>
		
				   </td></tr>

				   
				   <tr><td>
	
				   <tr><td align="center" colspan="2">
				   <input id="inputregister" type=submit value="Registrar"/>
				   <input id="inputregister" type=reset value="Limpiar" />
				   </td>
				   </tr>
				   </table>
				   </form>
                  
             
                 <!--   <meter min="0" max="10" value="5"></meter> 
                   <progress min="0" max="100" value="2"></progress>
               -->   </td>
                 
                 
            
				
				 
					
					
				</td>
                 
                
             </tr>
         </table> 
          <!-- fin diseño body -->
          </td>
          </tr>
          
          <tr>
          <td>
		   
		  
          
        </td>
    </tr>
    
</table>
</body>
</html>
