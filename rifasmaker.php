<?


switch ($_REQUEST['add_rifa']) {
		case 'add_rifa':
			add_rifa2();
			break;
		case '':
			add_rifa();
			break;
	}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<link rel="shortcut icon" href="./img/favicon.png">
	<script src="js/jquery.min.js"></script>
	<title>Rifas Maker</title>
<style type="text/css">


.hide {
    /*display: none;*/
    opacity: 0%;
    transition: .5s;
}
.show {
    /*display: block;*/
    opacity: 100%;
    transition: .5s;  
}

</style>
<script type="text/javascript">
$(document).ready(function(){
	$("#button").click(function(){
	    $(".items").hide();
	});

	$("#button").click(function(){
	    $(".Creditos").show();
	});
});
   /*$("#button").mouseover(function(){
       $(".item").show();
       $(".items").hide();
   });*/
</script>
<script type="text/javascript">
function irA($tipo_premio){
	var $tipo_premio = $tipo_premio.options[$tipo_premio.selectedIndex].value;
	/*window.alert($tipo_premio);*/
	if ($tipo_premio == 0) {
		$(".Creditos").hide();
		$(".Pcpoints").hide();
		$(".Set").hide();
		$(".Miscelaneos").hide();
	
	}
	if ($tipo_premio == 1) {
		$(".Creditos").show();
		$(".Pcpoints").hide();
		$(".Set").hide();
		$(".Miscelaneos").hide();
	}
	if ($tipo_premio == 2) {
		$(".Creditos").hide();
		$(".Pcpoints").show();
		$(".Set").hide();
		$(".Miscelaneos").hide();
	}
	if ($tipo_premio == 3) {
		$(".Creditos").hide();
		$(".Pcpoints").hide();
		$(".Set").show();
		$(".Miscelaneos").hide();
	}
	if ($tipo_premio == 4) {
		$(".Creditos").hide();
		$(".Pcpoints").hide();
		$(".Set").hide();
		$(".Miscelaneos").show();
	}
}
</script>

</head>
<body>
	<!-- <span id="button">$item[2]</span>
	<span class="items">$item ]</span> -->

<? 
function add_rifa(){ 
	
	$id_rifa_1 = rand(100000000,999999999);
	?>
<form action="?add_rifa=add_rifa" method="post" id="add_rifa" >
	<input type="submit" value="CONTINUAR"><br>
	<select name="rifa_on_off" form="add_rifa">
		<option value="1">ACTIVO</option>
		<option value="0">INACTIVO</option>
	</select> <br>
	<input type="date" name="fecha_rifa" form="add_rifa">
	<input type="time" name="hora_rifa" form="add_rifa"><br>
<input type="text"  name="id_rifa" value="<?=$id_rifa_1;?>" readonly><br>
<input type="text"  name="nombre_rifa" placeholder="Nombre De Rifa"><br>
<input type="number"  name="tickets" placeholder="Numero De Tickets"><br>

<select name="tipo_premio" onChange="irA(tipo_premio)">
	<option value="0">--- Selecciona ---</option>
	<option value="1">Creditos</option>
	<option value="2">PC Points</option>
	<option value="3">Set</option>
	<option value="4">Miscelaneos</option>
</select>

	
</form>

<div class="Creditos" style="display:none;">
    <span>Cantidad de Creditos como Premio: </span><br>
    <input type="number" name="premio_crd" form="add_rifa">
</div>


<div class="Pcpoints" style="display:none;">
    <span>Cantidad de PC Points como Premio: </span><br>
    <input type="number" name="premio_pcp" form="add_rifa">
</div>



<div class="Set" style="display:none;">
    <fieldset>
    	<legend>Set como Premio</legend>
    	<fieldset>
    		<legend>
    		<select name="sets_select" form="add_rifa">	
    	<?
    	$sets_check = Query("select item_name, item_index ,item_type from webshop_items where item_type = '8'");
    	for ($i=0; $i < NumRow($sets_check) ; $i++) { 
    		$sets = Fetch($sets_check);
    		$sets[min] = str_replace(' Armor', '', $sets[0]);
    		?>
    		<option><?=$sets[min];?></option>
    		<?
    	}
    	
    	?>
    		</select>

    		</legend>
    		<input type="checkbox" name="set_1" form="add_rifa"> Helm<br>
    		<input type="checkbox" name="set_2" form="add_rifa"> Armor<br>
    		<input type="checkbox" name="set_3" form="add_rifa"> Pants<br>
    		<input type="checkbox" name="set_4" form="add_rifa"> Gloves<br>
    		<input type="checkbox" name="set_5" form="add_rifa"> Boots<br>
    		
    	</fieldset>
    </fieldset>
</div>


<div class="Miscelaneos" style="display:none;">
    <span>Objeto como Premio: </span><br>
    <input type="text" name="premio_misc" form="add_rifa">
</div>
<?
}

function add_rifa2(){
	$id_rifa = stripslashes($_REQUEST['id_rifa']);
	$nombre_rifa = stripslashes($_REQUEST['nombre_rifa']);
	$tickets = stripslashes($_REQUEST['tickets']);
	$tipo_premio = stripslashes($_REQUEST['tipo_premio']);
	$fecha_rifa = stripslashes($_REQUEST['fecha_rifa']);
	$hora_rifa = stripslashes($_REQUEST['hora_rifa']);
	$rifa_on_off = stripslashes($_REQUEST['rifa_on_off']);
	$numero_ganador = rand(1,$tickets);
	switch ($tipo_premio) {
		case '0':
		echo	"Error";
		header('Location: ?add_rifa');
			break;
		case '1':
		echo	"Creditos Como Premio";
		$premio_crd = stripslashes($_REQUEST['premio_crd']);
			break;
		case '2':
		echo	"Pcpoints Como Premio";
		$premio_pcp = stripslashes($_REQUEST['premio_pcp']);
			break;
		case '3':
		echo	"Sets Como Premio";
		$sets_select = stripslashes($_REQUEST['sets_select']);
		$set_1 = stripslashes($_REQUEST['set_1']);
		$set_2 = stripslashes($_REQUEST['set_2']);
		$set_3 = stripslashes($_REQUEST['set_3']);
		$set_4 = stripslashes($_REQUEST['set_4']);
		$set_5 = stripslashes($_REQUEST['set_5']);

		if ($set_1 == 'on') {
			$helm1 = Query("select item_index, item_type from webshop_items where item_name = '$sets_select Helm'");
			$helm2 = NumRow($helm1);
			$helm = Fetch($helm1);
		}
		if ($set_2 == 'on') {
			$armor1 = Query("select item_index, item_type from webshop_items where item_name = '$sets_select Armor'");
			$armor2 = NumRow($armor1);
			$armor = Fetch($armor1);
		}
		if ($set_3 == 'on') {
			$pants1 = Query("select item_index, item_type from webshop_items where item_name = '$sets_select Pants'");
			$pants2 = NumRow($pants1);
			$pants = Fetch($pants1);
		}
		if ($set_4 == 'on') {
			$gloves1 = Query("select item_index, item_type from webshop_items where item_name = '$sets_select Gloves'");
			$gloves2 = NumRow($gloves1);
			$gloves = Fetch($gloves1);
		}
		if ($set_5 == 'on') {
			$boots1 = Query("select item_index, item_type from webshop_items where item_name = '$sets_select Boots'");
			$boots2 = NumRow($boots1);
			$boots = Fetch($boots1);
		}
		/*$fecha_rifa = ''; 
		$date_format = 'm/d/Y';
    	$date_today = date($date_format, strtotime("now"));
    	$fecha_rifa = date($date_format, strtotime("+90 days"));*/
    	$helm[0] = dechex($helm[0]);
    	$helm[1] = dechex($helm[1]);
    	$armor[0] = dechex( $armor[0]);
    	$armor[1] = dechex( $armor[1]);
    	$pants[0] = dechex( $pants[0]);
    	$pants[1] = dechex( $pants[1]);
    	$gloves[0] = dechex( $gloves[0]);
    	$gloves[1] = dechex( $gloves[1]);
    	$boots[0] = dechex( $boots[0]);
    	$boots[1] = dechex( $boots[1]);
		$premio_set = "$helm[0] $helm[1] $armor[0] $armor[1] $pants[0] $pants[1] $gloves[0] $gloves[1] $boots[0] $boots[1]";
		$add_rifa_a_db = mssql_query("insert into Rifas_System (
			id, nombre, tipo, tickets, premio, fecha_rifa, rifa_on_off
	)values(
	'$id_rifa','$nombre_rifa','$tipo_premio',
	'$tickets','$premio_set','$fecha_rifa','$rifa_on_off'
)");
		Query("insert into Rifas_System2 (
			id, nombre, tickets_reg, tickets_dis, tickets_com)values(
			'$id_rifa','$nombre_rifa','0',
	'$tickets','$tickets'
)");
		Query("insert into Rifas_System4 (
			id,nombre,numero_ganador)values(
			'$id_rifa','$nombre_rifa','$numero_ganador')");
			break;
		case '4':
		echo	"Objeto Como Premio";
		$premio_misc = stripslashes($_REQUEST['premio_misc']);
		
			break;
		
	}
	
	

	


	echo "id_rifa $id_rifa
	nombre_rifa $nombre_rifa
	tipo_premio $tipo_premio
	tickets $tickets
	premio_crd $premio_crd
	premio_pcp $premio_pcp
	fecha_rifa $fecha_rifa
	sets_select $sets_select
	set_1 $set_1
	set_2 $set_2
	set_3 $set_3
	set_4 $set_4
	set_5 $set_5";
}
?>
</body>
</html>
