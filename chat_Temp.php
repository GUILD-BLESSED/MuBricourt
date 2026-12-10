<?php
require('resource/chat_config.php');
?>
<!DOCTYPE html>
<html>
<head>
	<title>Area de Chat</title>
	<style type="text/css">
/** {outline: 1px dotted yellow;}
** {outline: 1px dotted darkred;}
*** {outline: 1px dotted orange;}
**** {outline: 1px dotted blue;}

***** {outline: 1px solid red;}
****** {outline: 1px solid darkred;}
******* {outline: 1px solid orange;}
******** {outline: 1px solid blue;}*/
* {
cursor: url(img/cursor/1.cur), auto;
}
.msg_table{
	color: #8f7a60;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align-last: left;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                transition: .5s;

}
.msg_table1{
	background: linear-gradient(transparent,rgba(255,100,255,0.1),transparent);
	color: #8f7a60;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align-last: left;

                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                transition: .5s;
}
.table_user{
	margin: auto;
	color: #8f7a60;
	height: 80px;
}
.table_user tr td span{
	margin: auto;
	color: #8f7a60;
	height: 80px;
}
input{
	background: #000000a0;
                width: 100%;
                margin: auto;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align: center;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                transition: .5s;
	}
	input:hover{
				background: #a0a0a00f;
                width: 100%;
                margin: auto;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align: center;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                transition: .5s;
}
	textarea, hr{
	background: #000000a0;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 2px solid #8f7a60; 
                border-bottom: 2px solid #8f7a60; 
                border-right: 2px solid #8f7a60; 
                border-left: 2px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                transition: .5s;
	}
	textarea:hover{
				background: #a0a0a00f;
                width: 100%;
                margin: auto;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align: left;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                transition: .5s;
}

	</style>

	<script>
	function iniciar(){
		usuario=document.getElementById("usuario");
		pass=document.getElementById("pass");
		nombre=document.getElementById("nombre");
		msg =document.getElementById("msg");

		
		

		usuario.addEventListener("input", validacion, false);
		pass.addEventListener("input", validacion, false);
		nombre.addEventListener("input", validacion, false);
		msg.addEventListener("input", validacion, false);
		validacion();
	}
	function validacion(){
		if(usuario.value==''){
			usuario.setCustomValidity('Ingrese usuario');
		}else{
			usuario.setCustomValidity('');
		}
		if(pass.value==''){
			pass.setCustomValidity('Ingrese contraceña');
		}else{
			pass.setCustomValidity('');
		}
		if(nombre.value==''){
			nombre.setCustomValidity('Ingrese nombre');
		}else{
			nombre.setCustomValidity('');
		}
		if(msg.value==''){
			msg.setCustomValidity('Ingrese Mensaje');
		}else{
			msg.setCustomValidity('');
		}
	}
window.addEventListener("load", iniciar, false);
</script>



</head>
<?php
//$msg = stripslashes($_REQUEST['msg'])
function chat($usuario,$pass){
?>
<style type="text/css">
	body{
		background: transparent;
	}
</style>
<body>
	<FORM action="?chat=post_msg" method="POST">
		<table width="450px" name="_window">
			<tr><td width="450px">
		<table class="table_user">
			<tr>
		 		<td>
		 			<span>Nombre</span>
		 		</td>
		 		<td>
		 			<input type="text" name="nombre" id="nombre">
		 		</td>
		 	</tr>
		 	<tr>
		 		<td>
		 			<span>Mostrar</span>
		 		</td>
		 		<td>
		 			<input style="width: fit-content;" type="radio" id="view_name" name="view_name" value="1">Nombre
		 			<input style="width: fit-content;" type="radio" id="view_name" name="view_name" value="0">Usuario
		 		</td>
		 	</tr>
		 	<tr>
		 		<td>
		 			<span>Usuario</span>
		 		</td>
		 		<td>
		 			<input type="text" name="usuario" id="usuario">
		 		</td>
		 	</tr>
		 	<tr>
		 		<td>
		 			<span>Contraceña</span>
		 		</td>
		 		<td>
		 			<input type="password" name="pass" id="pass">
		 		</td>
		 	</tr>
		 	<tr>
		 		<td>
		 		<span>Mensaje: (max 150 Carac.)</span>
		 		</td>
		 		<td>
		 		<input type="text" name="msg" id="msg" maxlength="150">
		 		</td>
		 	</tr>
		 	<tr>
		 		<td colspan="2">
		 			<center>
		 		<input type="submit" value="Enviar">
		 			</center>
		 		</td>
		 	</tr>
		 </table>
		 <hr width="350px">
		 <table width="450px" >
		 	<?
		 	
		 			$mgss_check = mssql_query("select Name, date_msg, msg from chat order by date_msg desc");
		 			for ($i=0; $i < 10; $i++) { 
		 				$mgs_view = mssql_fetch_row($mgss_check);
		 				$mgs_view[2] = str_replace(':p', '<img src="smilies/5880.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':/', '<img src="smilies/unsure.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('o:)', '<img src="smilies/angel.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':-(', '<img src="smilies/cry.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('::(', '<img src="smilies/embarass.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':0', '<img src="smilies/foot.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':(', '<img src="smilies/frown.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('8)', '<img src="smilies/grin.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':*', '<img src="smilies/kiss.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':x', '<img src="smilies/lipssealed.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':$', '<img src="smilies/money.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('8-)', '<img src="smilies/shades.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':)', '<img src="smilies/smile.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':o', '<img src="smilies/surprice.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('6)', '<img src="smilies/wink.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(';o', '<img src="smilies/yell.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = strtolower($mgs_view[2]);
		 				$mgs_view[2] = str_replace('puta', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('puto', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('maldito', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('maldita', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('mierda', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('coño', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('joder', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('cabron', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('mamar', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('maman', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('chup', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('pene', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('vagin', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('culo', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('cuca', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('pito', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('vulv', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('clitor', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('fuck', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('bitch', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('zorr', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('teta', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('ching', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('madre', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('joda', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('html', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('br>', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('span>', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('style=', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('php', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<?', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('?>', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('if (', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('if(', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('for (', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('switch', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('echo "', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('print ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('printf ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('print_r ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('foreach', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('while (', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('case ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('break;', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('function ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('class ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('die(', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('exit(', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<input', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<button', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<textarea', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<select', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<option', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('ñ', '&ntilde;', $mgs_view[2]);

		 		  echo "<tr>	
		 					<td class=\"msg_table\" height=\"80px\">
		 						<span style=\"font-size: 10px ;\">$mgs_view[0]</span>
		 					</td>
		 					<td class=\"msg_table\" height=\"80px\">
		 						<span style=\"font-size: 11px ;\">$mgs_view[1]</span>
		 					</td>
		 					<td class=\"msg_table\" height=\"80px\">
		 						<span style=\"font-size: 12px ;\">&nbsp; $mgs_view[2]</span>
		 					</td>
		 				</tr>
		 				
		 				";
		 				$mgs_view = mssql_fetch_row($mgss_check);
		 				$mgs_view[2] = str_replace(':p', '<img src="smilies/5880.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':/', '<img src="smilies/unsure.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('o:)', '<img src="smilies/angel.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':-(', '<img src="smilies/cry.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('::(', '<img src="smilies/embarass.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':0', '<img src="smilies/foot.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':(', '<img src="smilies/frown.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('8)', '<img src="smilies/grin.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':*', '<img src="smilies/kiss.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':x', '<img src="smilies/lipssealed.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':$', '<img src="smilies/money.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('8-)', '<img src="smilies/shades.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':)', '<img src="smilies/smile.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(':o', '<img src="smilies/surprice.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('6)', '<img src="smilies/wink.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = str_replace(';o', '<img src="smilies/yell.gif"></img>', $mgs_view[2]);
		 				$mgs_view[2] = strtolower($mgs_view[2]);
		 				$mgs_view[2] = str_replace('puta', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('puto', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('maldito', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('maldita', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('mierda', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('coño', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('joder', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('cabron', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('mamar', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('maman', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('chup', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('pene', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('vagin', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('culo', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('cuca', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('pito', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('vulv', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('clitor', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('fuck', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('bitch', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('zorr', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('teta', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('ching', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('madre', '****', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('html', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('br', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('span', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('style', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('php', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('<?', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('?>', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('if (', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('if(', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('for', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('switch', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('echo', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('print', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('printf', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('print_r', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('foreach', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('while', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('case ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('break', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('function ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('class ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('die ', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('exit', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('input', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('button', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('textarea', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('select', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('option', '', $mgs_view[2]);
		 				$mgs_view[2] = str_replace('ñ', '&ntilde;', $mgs_view[2]);



		 		  echo "<tr>	
		 					<td class=\"msg_table1\" height=\"80px\">
		 						<span style=\"font-size: 10px ;\">$mgs_view[0]</span>
		 					</td>
		 					<td class=\"msg_table1\" height=\"80px\">
		 						<span style=\"font-size: 11px ;\">$mgs_view[1]</span>
		 					</td>
		 					<td class=\"msg_table1\" height=\"80px\">
		 						<span style=\"font-size: 12px ;\">&nbsp; $mgs_view[2]</span>
		 					</td>
		 				</tr>
		 				
		 				";
		 			}
		 			
		 			?>
		 	
		 </table>
		 
		 </td></tr>
		</table> 
    </FORM>
</body>
<?php
}
?>
</html>
<?php
switch ($_REQUEST['chat']) {
	case 'post_msg':
	$msg = stripslashes($_REQUEST['msg']);
	$usuario_chat = stripslashes($_REQUEST['usuario']);
	$pass_chat = stripslashes($_REQUEST['pass']);
	$nombre = stripslashes($_REQUEST['nombre']);
	$view_name = stripslashes($_REQUEST['view_name']);
		post_msg($msg,$usuario_chat,$pass_chat,$nombre,$view_name);
		break;
	case 'chat':
	$usuario_chat = stripslashes($_REQUEST['usuario']);
	$pass_chat = stripslashes($_REQUEST['pass']);
	$nombre = stripslashes($_REQUEST['nombre']);
	$view_name = stripslashes($_REQUEST['view_name']);
		//chat($usuario_chat,$pass_chat);
		break;
}


function post_msg($msg,$usuario,$pass,$nombre,$view_name){
	if ($view_name == 0) {
		$check_usuario = mssql_query("select memb___id, memb__pwd from memb_info where memb___id = '$usuario' and memb__pwd = '$pass'");
 		$check_usuario1 = mssql_num_rows($check_usuario);
	}
	if ($view_name == 1) {
		$check_usuario = mssql_query("select memb___id, memb__pwd from memb_info where memb___id = '$usuario' and memb__pwd = '$pass'");
 		$check_usuario1 = mssql_num_rows($check_usuario);
	}
if ($check_usuario1 == 0) {?>
	<script>
    function mostraralerta(){
    alert('Razon: \n El usuario no existe');
    }
    window.onload=mostraralerta();
    </script>
    <?
	die(chat($usuario,$pass,$nombre,$view_name));
}

 if ($check_usuario1 > 0) {
 	$date_of_msg = date('d/m/Y h:i:s A', strtotime("-4 hours -30 minutes"));
 	$date_md = date('d',time()-86400);
 	$date_mh = date('h',time()-18000);
 	$date_mm = date('i',time()+1800);
 	$date_ms = date('s');
 	$ip = $_SERVER['REMOTE_ADDR'];
 	//$date_msg = $date_md.'/'.date('m/Y').' '.$date_mh.':'.$date_mm.':'.$date_ms.' '.date('a',time()+43200);
 	//echo "$date_msg";
 	$date_msg = $date_of_msg;
 	if ($view_name == 0) {
 		$query = mssql_query("
 		insert into chat (
 		name,ip,msg,date_msg
 	)values(
 	'$usuario','$ip','$msg','$date_msg')");
 	}
 	if ($view_name == 1) {
 		$query = mssql_query("
 		insert into chat (
 		name,ip,msg,date_msg
 	)values(
 	'$nombre','$ip','$msg','$date_msg')");
 	}
 	
 }
 
}
/*if ($_REQUEST['chat'] == 'post_msg') {
	?>
	<META HTTP-EQUIV="Refresh" CONTENT="0.1;URL=?chat=chat">
	<?php
}*/
die(chat($usuario,$pass,$nombre,$view_name));
?>
