<?php
define('MSSQL_Security_Log', TRUE);
/*function Conect_DB()
{
if (!($link=mssql_connect("localhost","aravigel","rti6uewb"))) 
 { 
 echo "Error conectando a la base de datos."; 
 exit(); 
 } 
 if (!mssql_select_db("MuOnline",$link)) 
 { 
 echo "Error seleccionando la base de datos."; 
 exit(); 
 } 
 return $link; 
} 
$link=Conect_DB(); 
$connectstatus = "Conectado"; 
mssql_close($link); //cierra la conexion*/

$debug = 0;

    	if ($debug == 1) {
	echo "<link rel=stylesheet type=text/css href=debug.css />";
	}

	switch ($_REQUEST['module']) {
		case '':
			add_item();
			break;
		case 'start':
			add_item();
			break;

		case 'add_item':
			add_item();
			break;
		case 'add_item_to_db':
			add_item_to_db();
			break;


		case 'edit':
			edit_item();
			break;
		case 'edit_item_to_db':
			edit_item_to_db();
			break;
	}
?>
<?php
function add_item(){
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<title>Webshop Admin</title>
	</head>
	<body>
		<style type="text/css">
			body{
				background-color: black;
			}
			td{
			box-shadow: 0px 0px 5px grey;
			background-color: rgba(100,100,100,0.1);
			color: darkgrey;
			}
		</style>
<form action="?module=add_item_to_db" method="post">
<table align="center" cellspacing="0" cellpadding="0" style="
box-shadow: 0px 0px 15px red;
">
	<tr>
		<td colspan="2">
			<span>Agregar Item</span>
		</td>
	</tr>
	<tr>
		<td >
			<span>Objeto en Venta</span>
		</td>
		<td >
			<select name="item_in_store">
				<option value="1">SI</option>
				<option value="0">NO</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Type Item</span>
		</td>
		<td>
			<?
			if ($_REQUEST['item'] == 'all') {
				?>
			<select name="item_type" value="<?=$_REQUEST['item'];?>">
				<option name="item_type">0</option>
				<option name="item_type">1</option>
				<option name="item_type">2</option>
				<option name="item_type">3</option>
				<option name="item_type">4</option>
				<option name="item_type">5</option>
				<option name="item_type">6</option>
				<option name="item_type">7</option>
				<option name="item_type">8</option>
				<option name="item_type">9</option>
				<option name="item_type">10</option>
				<option name="item_type">11</option>
				<option name="item_type">12</option>
				<option name="item_type">13</option>
				<option name="item_type">14</option>
				<option name="item_type">15</option>
			</select>
			<?
			}else{
			?>
			<input type="text" name="item_type" value="<?=$_REQUEST['item'];?>" readonly>
			<!--  -->
			<?
		} ?>
		</td>
	</tr>
	<tr>
		<td>
			<span>Index Item</span>
		</td>
		<td>
			<input type="number" name="item_index" maxlength="3">
		</td>
	</tr>
	<tr>
		<td>
			<span>Nombre Item</span>
		</td>
		<td>
			<input type="text" name="item_name" maxlength="30">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item en Inventario (X)</span>
		</td>
		<td>
			<input type="number" name="item_x" maxlength="2">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item en Inventario (Y)</span>
		</td>
		<td>
			<input type="number" name="item_y" maxlength="2">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Serial</span>
		</td>
		<td>
			<?php 
			$rand1 = 2684354560;
			$rand2 = 42949672950;
			$item_ser = rand($rand1,$rand2);
			$item_ser = dechex($item_ser);
			?>
			<input type="text" name="item_serial" maxlength="2" readonly value="<?=$item_ser?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Nivel Max en Webshop</span>
		</td>
		<td>
			<select name="item_lvl">
				<option name="item_lvl">00</option>
				<option name="item_lvl">01</option>
				<option name="item_lvl">02</option>
				<option name="item_lvl">03</option>
				<option name="item_lvl">04</option>
				<option name="item_lvl">05</option>
				<option name="item_lvl">06</option>
				<option name="item_lvl">07</option>
				<option name="item_lvl">08</option>
				<option name="item_lvl">09</option>
				<option name="item_lvl">10</option>
				<option name="item_lvl">11</option>
				<option name="item_lvl">12</option>
				<option name="item_lvl">13</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Opcion Max en Webshop</span>
		</td>
		<td>
			<select name="item_opc">
				<option name="item_opc">00</option>
				<option name="item_opc">08</option>
				<option name="item_opc">12</option>
				<option name="item_opc">16</option>
				<option name="item_opc">20</option>
				<option name="item_opc">24</option>
				<option name="item_opc">28</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Excellent Max en Webshop</span>
		</td>
		<td>
			<select name="item_exc">
				<option name="item_exc">00</option>
				<option name="item_exc">01</option>
				<option name="item_exc">02</option>
				<option name="item_exc">03</option>
				<option name="item_exc">04</option>
				<option name="item_exc">05</option>				
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Luck</span>
		</td>
		<td>
			<select name="item_luck">
				<option name="item_luck" value="1">SI</option>
				<option name="item_luck" value="0">NO</option>				
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Skill</span>
		</td>
		<td>
			<select name="item_skill">
				<option name="item_skill" value="1">SI</option>
				<option name="item_skill" value="0">NO</option>				
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item 380 Opcion</span>
		</td>
		<td>
			<select name="item_380">
				<option name="item_380" value="1">SI</option>
				<option name="item_380" value="0">NO</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Harmony Opcion</span>
		</td>
		<td>
			<select name="item_harmony">
				<option name="item_harmony" value="1">SI</option>
				<option name="item_harmony" value="0">NO</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Precio en Webshop</span>
		</td>
		<td>
			<input type="number" name="item_price">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item tipo de pago en Webshop</span>
		</td>
		<td>
			<select name="item_type_pay">
				<option name="item_type_pay" value="0">Creditos</option>
				<option name="item_type_pay" value="1">PC Point</option>
				<option name="item_type_pay" value="2">Zen + Reset</option>
				<option name="item_type_pay" value="3">Resets + Master Resets</option>
				<option name="item_type_pay" value="4">Intercambio</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Durabilidad</span>
		</td>
		<td>
			<input type="number" name="item_dur">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Socket</span>
		</td>
		<td>
			<select name="item_soc">
				<option name="item_soc" value="1">SI</option>
				<option name="item_soc" value="0">NO</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Max Socket en Webshop</span>
		</td>
		<td>
			<select name="item_soc_q">
				<option name="item_soc_q">0</option>
				<option name="item_soc_q">1</option>			
				<option name="item_soc_q">2</option>			
				<option name="item_soc_q">3</option>			
				<option name="item_soc_q">4</option>			
				<option name="item_soc_q">5</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Ancient en Webshop</span>
		</td>
		<td>
			<select name="item_anc">
				<option name="item_anc">0</option>
				<option name="item_anc">1</option>			
				<option name="item_anc">2</option>			
				<option name="item_anc">3</option>		
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Requerimiento de Clase</span>
		</td>
		<td>
			<select name="item_req_class">
				<option name="item_req_class" value="0">Dark Wizard</option>
				<option name="item_req_class" value="1">Soul Master</option>			
				<option name="item_req_class" value="2">Grand Master</option>
				<option name="item_req_class" value="16">Dark Knight</option>
				<option name="item_req_class" value="17">Blade Knight</option>			
				<option name="item_req_class" value="18">Blade Master</option>			
				<option name="item_req_class" value="32">Fairy Elf</option>			
				<option name="item_req_class" value="33">Muse Elf</option>			
				<option name="item_req_class" value="34">High Elf</option>	
				<option name="item_req_class" value="48">Magic Gladiator</option>
				<option name="item_req_class" value="50">Duel Master</option>			
				<option name="item_req_class" value="64">Dark Lord</option>
				<option name="item_req_class" value="66">Lord Emperor</option>
				<option name="item_req_class" value="80">Summoner</option>			
				<option name="item_req_class" value="81">Bloody Summoner</option>			
				<option name="item_req_class" value="82">Dimension Master</option>		
				<option name="item_req_class" value="999">Todos</option>		
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Imagen (max 128 x 128)</span>
		</td>
		<td>
			<input type="file" name="item_img">
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<center>
			<button type="submit">AGREGAR ITEM</button>
			</center>
		</td>
	</tr>



</table>
</form>
<?php
}
?>

<?php
function add_item_to_db()
{
	$item_in_store = stripslashes($_REQUEST['item_in_store']);
	$item_type = stripslashes($_REQUEST['item_type']);
	$item_index = stripslashes($_REQUEST['item_index']);
	$item_name = stripslashes($_REQUEST['item_name']);
	$item_x = stripslashes($_REQUEST['item_x']);
	$item_y = stripslashes($_REQUEST['item_y']);
	$item_serial = stripslashes($_REQUEST['item_serial']);
	$item_lvl = stripslashes($_REQUEST['item_lvl']);
	$item_opc = stripslashes($_REQUEST['item_opc']);
	$item_exc = stripslashes($_REQUEST['item_exc']);
	$item_luck = stripslashes($_REQUEST['item_luck']);
	$item_skill = stripslashes($_REQUEST['item_skill']);
	$item_380 = stripslashes($_REQUEST['item_380']);
	$item_harmony = stripslashes($_REQUEST['item_harmony']);
	$item_price = stripslashes($_REQUEST['item_price']);
	$item_type_pay = stripslashes($_REQUEST['item_type_pay']);
	$item_dur = stripslashes($_REQUEST['item_dur']);
	$item_soc = stripslashes($_REQUEST['item_soc']);
	$item_soc_q = stripslashes($_REQUEST['item_soc_q']);
	$item_anc = stripslashes($_REQUEST['item_anc']);
	$item_req_class = stripslashes($_REQUEST['item_req_class']);
	$item_img = stripslashes($_REQUEST['item_img']);
	$item = stripslashes($_REQUEST['item_type']);

	$path = ('./items2/'.$item_type.'/');
	$path = "$path$item_img";
	$fp = fopen($path, 'r');
	$file = fread($fp, 1024000);
	fclose($fp);

	
	//echo var_dump($_REQUEST);
$select = Query("select * from Webshop_Items where item_type = '$item_type'and item_index = '$item_index' and item_pay = '$item_type_pay'");
$select1 = NumRow($select);
$select2 = Fetch($select);
if ($select2[0] == '') {
	$id = 0;
}
if ($select2[0] >= '0') {
	$id += 1;
}
if ($item_type == 12 && $item_index == 30) {
	$select1 = 0;
}
if ($item_type == 12 && $item_index == 31) {
	$select1 = 0;
}
if ($item_type == 14 && $item_index == 11) {
	$select1 = 0;
}
if ($item_type == 14 && $item_index == 7) {
	$select1 = 0;
}
if ($item_type == 13 && $item_index == 14) {
	$select1 = 0;
}
if ($item_type == 13 && $item_index == 31) {
	$select1 = 0;
}
//echo $select1;

if ($select1 == 0) {
	$file = bin2hex($file);
	$item_serial = bin2hex($item_serial);
	$item_img = bin2hex($item_img);
	$query = mssql_query("insert into Webshop_Items (
		item_type,item_index,item_name,
		item_x,item_y,item_serial,item_lvl,
		item_opc,item_exc,item_luck,item_skill,
		item_380,item_harmony,item_price,item_pay,
		item_dur,item_soc,item_num_soc,item_anc,
		item_req_class,item_img,item_img_enc,item_in_store
		)values(
		'$item_type','$item_index','$item_name',
		'$item_x','$item_y',0x".$item_serial.",'$item_lvl',
		'$item_opc','$item_exc','$item_luck','$item_skill',
		'$item_380','$item_harmony','$item_price','$item_type_pay',
		'$item_dur','$item_soc','$item_soc_q','$item_anc',
		'$item_req_class',0x".$item_img.",0x".$file.",'$item_in_store')");
}

if ($select1 == 1) {
	die('
		<strong>El Objeto ya existe en la base de datos</strong><br>
		<a href="?module=start&item='.$item.'">CONTINUAR</a>
		');
}
if ($select1 == 0) {
	die('
		<strong>El Objeto ha sido agregado en la base de datos</strong><br>
		<a href="?module=start&item='.$item.'">CONTINUAR</a>
		');
}
/*
echo $item_type.'<br>';
echo $item_index.'<br>';
echo $item_name.'<br>';
echo $item_x.'<br>';
echo $item_y.'<br>';
echo $item_serial.'<br>';
echo $item_lvl.'<br>';
echo $item_opc.'<br>';
echo $item_exc.'<br>';
echo $item_luck.'<br>';
echo $item_skill.'<br>';
echo $item_380.'<br>';
echo $item_harmony.'<br>';
echo $item_price.'<br>';
echo $item_type_pay.'<br>';
echo $item_dur.'<br>';
echo $item_soc.'<br>';
echo $item_soc_q.'<br>';
echo $item_anc.'<br>';
echo $item_img.'<br>';
echo $file.'<br>';*/
}

?>
<hr style="
box-shadow: 0px 0px 12px red;">
<center>
<span style="
color: darkgrey;
text-shadow: 0px 0px 5px gold;
">Items en Shop</span>
<style type="text/css">
		
		.menu_webshop ul li{
        float: left;
        list-style: none;
    }
    .menu_webshop ul li a{
    display: block;
    font-family: 'Secret Service Typewriter';
    font-size: 15px;
    color: #8f7a60;
    text-shadow: 0px 0px 5px rgb(255 255 0 / 20%);
    padding: 3px 15px;
    border-right: 1px groove #ff5500;
    border-left: 1px groove #a14000;
    text-decoration: none;

    
    border-style: groove;
    border-color: #8f7a60;
    border: double;
    box-shadow: 0px 0px 5px #8f7a60;
    transition: .5s;

    }
    .menu_webshop ul li a:hover{
    display: block;
    font-family: 'Secret Service Typewriter';
    font-size: 15px;
    color: #8f7a60;
    text-shadow: 0px 0px 5px rgb(255 255 0 / 20%);
    padding: 3px 17px;
    border-right: 1px groove #ff5500;
    border-left: 1px groove #a14000;
    text-decoration: none;
    background-color: rgba(255,85,0,0.5);
    border-style: groove;
    border-color: #8f7a60;
    border: double;
    box-shadow: 0px 0px 5px #8f7a60;
    }

	</style>
<table class="menu_webshop">
    <tr>
        <td>
	<ul>
		<li><a href="?module=start&item=all">Todos</a></li>
        <li><a href="?module=start&item=0">Swords</a></li>
        <li><a href="?module=start&item=1">Axes</a></li>
        <li><a href="?module=start&item=2">Maces | Scepters</a></li>
        <li><a href="?module=start&item=3">Spears</a></li>
        <li><a href="?module=start&item=4">Bows | Crossbows</a></li>
        <li><a href="?module=start&item=5">Staffs</a></li>
        <li><a href="?module=start&item=6">Shields</a></li>
        <li><a href="?module=start&item=7">Helms</a></li>
        <li><a href="?module=start&item=8">Armors</a></li>
        <li><a href="?module=start&item=9">Pants</a></li>
        <li><a href="?module=start&item=10">Gloves</a></li>
        <li><a href="?module=start&item=11">Boots</a></li>
        <li><a href="?module=start&item=12"> Wings | Orbs | Seed | Spheres </a></li>
        <li><a href="?module=start&item=13"> Pets | Rings | Amulets </a></li>
        <li><a href="?module=start&item=14">Items Simples</a></li>
        <li><a href="?module=start&item=15">Scrolls</a></li>
    </ul>	 	
</td>
</tr>
</table>
</center>
<?php  
if ($_REQUEST['module'] == 'start') {
	switch ($_REQUEST['item']) {
	case '0':
		$type_of_item = 0;
		break;
	case '1':
		$type_of_item = 1;
		break;
	case '2':
		$type_of_item = 2;
		break;
	case '3':
		$type_of_item = 3;
		break;
	case '4':
		$type_of_item = 4;
		break;
	case '5':
		$type_of_item = 5;
		break;
	case '6':
		$type_of_item = 6;
		break;
	case '7':
		$type_of_item = 7;
		break;
	case '8':
		$type_of_item = 8;
		break;
	case '9':
		$type_of_item = 9;
		break;
	case '10':
		$type_of_item = 10;
		break;
	case '11':
		$type_of_item = 11;
		break;
	case '12':
		$type_of_item = 12;
		break;
	case '13':
		$type_of_item = 13;
		break;
	case '14':
		$type_of_item = 14;
		break;
	case '15':
		$type_of_item = 15;
		break;
	case 'all':
		$type_of_item = 99;
		break;
}
}

?>
<?php
echo $_REQUEST['item'];
if ($type_of_item == 99) {
	$select_items = Query("select 
	item_type,item_index,item_name,
	item_x,item_y,item_lvl,item_opc,
	item_exc,item_luck,item_skill,
	item_380,item_dur,item_soc,item_num_soc,
	item_anc,item_harmony,item_req_class,item_img,
	item_price,item_pay,item_in_store from Webshop_Items order by item_type asc, item_index asc  ");

}
if ($type_of_item >= 0 && $type_of_item < 99) {
	$select_items = Query("select 
	item_type,item_index,item_name,
	item_x,item_y,item_lvl,item_opc,
	item_exc,item_luck,item_skill,
	item_380,item_dur,item_soc,item_num_soc,
	item_anc,item_harmony,item_req_class,item_img,
	item_price,item_pay,item_in_store from Webshop_Items where item_type = '$type_of_item' order by item_type asc, item_index asc  ");	
}

$select_item_nums = NumRow($select_items);
?>
<span style="color: rgba(255,100,100,0.5);"><?=$select_item_nums;?> Items </span>
<?php
for ($i=0; $i < $select_item_nums; $i++) { 
$select_items1 = Fetch($select_items);
	?>
	<style type="text/css">
		.table{
			box-shadow: 0px 0px 5px red;
			width: fit-content;
			font-size: 10px;
			text-align: center;
		}
		

	</style>	
	<br>
	 <span style="color: darkgrey;">

	<?=type($select_items1[0]);?>
	<form action="?module=edit" method="post">
	<input type="hidden" name="item_id" value="<?=$select_items1[0]?>">
	<input type="hidden" name="item_index" value="<?=$select_items1[1]?>">
	<input type="hidden" name="item_name" value="<?=$select_items1[2]?>">
	<input type="hidden" name="item_pay" value="<?=$select_items1[19]?>">
	<input type="hidden" name="item_lvl" value="<?=$select_items1[5]?>">
	<input type="submit" value="MODIFICAR ITEM">
	</form>

	<form action="?module=delete" method="post">
	<input type="hidden" name="item_id" value="<?=$select_items1[0]?>">
	<input type="hidden" name="item_index" value="<?=$select_items1[1]?>">
	<input type="hidden" name="item_name" value="<?=$select_items1[2]?>">
	<input type="hidden" name="item_pay" value="<?=$select_items1[19]?>">
	<input type="hidden" name="item_lvl" value="<?=$select_items1[6]?>">
	<input type="submit" value="BORRAR ITEM">
	</form>
	</span>
<table class="table" align="center" cellpadding="0" cellspacing="0">
	<tr>
		<td>
			<span>EN VENTA</span>
		</td>
		<td>
			<span>TIPO</span>
		</td>
		<td>
			<span>INDEX</span>
		</td>
		<td>
			<span>NOMBRE</span>
		</td>
		<td>
			<span>X</span>
		</td>
		<td>
			<span>Y</span>
		</td>
		<td>
			<span>NIVEL</span>
		</td>
		<td>
			<span>OPCION</span>
		</td>
		<td>
			<span>EXCELLENT</span>
		</td>
		<td>
			<span>LUCK</span>
		</td>
		<td>
			<span>SKILL</span>
		</td>
		<td>
			<span>380 OPCION</span>
		</td>
		<td>
			<span>DURABILIDAD</span>
		</td>
		<td>
			<span>SOCKETS</span>
		</td>
		<td>
			<span>ANCIENT OPCION</span>
		</td>
		<td>
			<span>HARMONY OPCION</span>
		</td>
		<td>
			<span>CLASE REQUERIDA</span>
		</td>
		<td>
			<span>IMAGEN</span>
		</td>
		<td>
			<span>PRECIO</span>
		</td>
		<td>
			<span>METODO DE COMPRA</span>
		</td>
	</tr>
	<tr>
		<td>
			<span><?
			echo $select_items1[20] == 1 ? "SI" : "NO" ;
			/*$select_items1[20];*/
			?></span>
		</td>
		<td>
			<span><?=type($select_items1[0]);?></span>
		</td>
		<td>
			<span><?=$select_items1[1]?></span>
		</td>
		<td>
			<span><?=$select_items1[2]?></span>
		</td>
		<td>
			<span><?=$select_items1[3]?></span>
		</td>
		<td>
			<span><?=$select_items1[4]?></span>
		</td>
		<td>
			<span><?=$select_items1[5]?></span>
		</td>
		<td>
			<span><?=$select_items1[6]?></span>
		</td>
		<td>
			<span><?=$select_items1[7]?></span>
		</td>
		<td>
			<span><?=$select_items1[8]?></span>
		</td>
		<td>
			<span><?=$select_items1[9]?></span>
		</td>
		<td>
			<span><?=$select_items1[10]?></span>
		</td>
		<td>
			<span><?=$select_items1[11]?></span>
		</td>
		<td>
			<span><?=$select_items1[12]?> - <?=$select_items1[13]?></span>
		</td>
		<td>
			<span><?=$select_items1[14]?></span>
		</td>
		<td>
			<span><?=$select_items1[15]?></span>
		</td>
		<td>
			<span><?=classes($select_items1[16]);?></span>
		</td>
		<td>
			<span><?=$select_items1[17]?></span>
		</td>
		<td>
			<span><?=$select_items1[18]?></span>
		</td>
		<td>
			<span><?=pay($select_items1[19]);?></span>
		</td>
	</tr>
</table>
<br>
	<?php
}



function type($type){
	switch ($type) {
		case '0':
			$type = 'Swords ('.$type.')';
			return $type;
			break;
		case '1':
			$type = 'Axes ('.$type.')';
			return $type;
			break;
		case '2':
			$type = 'Maces/Scepters ('.$type.')';
			return $type;
			break;
		case '3':
			$type = 'Spears ('.$type.')';
			return $type;
			break;
		case '4':
			$type = 'Bows/CrossBows ('.$type.')';
			return $type;
			break;
		case '5':
			$type = 'Staffs ('.$type.')';
			return $type;
			break;
		case '6':
			$type = 'Shields ('.$type.')';
			return $type;
			break;
		case '7':
			$type = 'Helms ('.$type.')';
			return $type;
			break;
		case '8':
			$type = 'Armors ('.$type.')';
			return $type;
			break;
		case '9':
			$type = 'Pants ('.$type.')';
			return $type;
			break;
		case '10':
			$type = 'Gloves ('.$type.')';
			return $type;
			break;
		case '11':
			$type = 'Boots ('.$type.')';
			return $type;
			break;
		case '12':
			$type = 'Wings | Orbs | Seed | Spheres ('.$type.')';
			return $type;
			break;
		case '13':
			$type = 'Pets | Rings | Amulets ('.$type.')';
			return $type;
			break;
		case '14':
			$type = 'Items Simples ('.$type.')';
			return $type;
			break;
		case '15':
			$type = 'Scrolls ('.$type.')';
			return $type;
			break;
	}
}

function classes($classes){
	switch ($classes) {
		case '999':
			$classes = 'Todos ('.$classes.')';
			return $classes;
			break;
		case '0':
			$classes = 'Dark Wizard ('.$classes.')';
			return $classes;
			break;
		case '1':
			$classes = 'Soul Master ('.$classes.')';
			return $classes;
			break;
		case '2':
			$classes = 'Grand Master ('.$classes.')';
			return $classes;
			break;
		case '16':
			$classes = 'Dark Knight ('.$classes.')';
			return $classes;
			break;
		case '17':
			$classes = 'Blade Knight ('.$classes.')';
			return $classes;
			break;
		case '18':
			$classes = 'Blade Master ('.$classes.')';
			return $classes;
			break;
		case '32':
			$classes = 'Fairy Elf ('.$classes.')';
			return $classes;
			break;
		case '33':
			$classes = 'Muse Elf ('.$classes.')';
			return $classes;
			break;
		case '34':
			$classes = 'High Elf ('.$classes.')';
			return $classes;
			break;

		case '48':
			$classes = 'Magic Gladiator ('.$classes.')';
			return $classes;
			break;
		case '49':
			$classes = 'Duel Master ('.$classes.')';
			return $classes;
			break;
		case '50':
			$classes = 'Duel Master ('.$classes.')';
			return $classes;
			break;
		case '64':
			$classes = 'Dark Lord ('.$classes.')';
			return $classes;
			break;
		case '65':
			$classes = 'Lord Emperor ('.$classes.')';
			return $classes;
			break;
		case '66':
			$classes = 'Lord Emperor ('.$classes.')';
			return $classes;
			break;
		case '80':
			$classes = 'Summoner ('.$classes.')';
			return $classes;
			break;
		case '81':
			$classes = 'Bloody Summoner ('.$classes.')';
			return $classes;
			break;
		case '82':
			$classes = 'Dimension Master ('.$classes.')';
			return $classes;
			break;
	}
}

function pay($pay){
	switch ($pay) {

		case '0':
			$pay = 'Creditos ('.$pay.')';
			return $pay;
			break;
		case '1':
			$pay = 'PC Point ('.$pay.')';
			return $pay;
			break;
		case '2':
			$pay = 'Zen + Reset ('.$pay.')';
			return $pay;
			break;
		case '3':
			$pay = 'Resets + Master Resets ('.$pay.')';
			return $pay;
			break;
		case '4':
			$pay = 'Intercambio ('.$pay.')';
			return $pay;
			break;
	}
}


function edit_item(){
	$item_id = stripslashes($_REQUEST['item_id']);
	$item_index = stripslashes($_REQUEST['item_index']);
	$item_name = stripslashes($_REQUEST['item_name']);
	$item_pay = stripslashes($_REQUEST['item_pay']);
	$item_lvl = stripslashes($_REQUEST['item_lvl']);
	$query = Query("select 
		item_type, item_index, item_name, 
		item_x, item_y, item_serial, item_lvl,
		item_opc, item_exc, item_luck, item_skill,
		item_380, item_harmony, item_price, item_pay,
		item_dur, item_soc, item_num_soc, item_anc,
		item_req_class, item_img, item_img_enc,item_in_store 
		from Webshop_Items 
		where item_type = '$item_id' 
		and item_index = '$item_index' 
		and item_name = '$item_name' 
		and item_pay = '$item_pay'
		and item_lvl = '$item_lvl'");
	$item = Fetch($query);
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<title>Webshop Admin</title>
	</head>
	<body>
		<style type="text/css">
			body{
				background-color: black;
			}
			td{
			box-shadow: 0px 0px 5px grey;
			background-color: rgba(100,100,100,0.1);
			color: darkgrey;
			}
		</style>
<form action="?module=edit_item_to_db" method="post">
<table align="center" cellspacing="0" cellpadding="0" style="
box-shadow: 0px 0px 15px red;
">
	<tr>
		<td colspan="2">
			<span>Editar Item</span>
		</td>
	</tr>
	<tr>
		<td>
			<span>Objeto En Venta</span>
		</td>
		<td>
			<select name="item_in_store">
				<option value="1">SI</option>
				<option value="0">NO</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Type Item</span>
		</td>
		<td>
			<select name="item_type" >
				<option name="item_type">0</option>
				<option name="item_type">1</option>
				<option name="item_type">2</option>
				<option name="item_type">3</option>
				<option name="item_type">4</option>
				<option name="item_type">5</option>
				<option name="item_type">6</option>
				<option name="item_type">7</option>
				<option name="item_type">8</option>
				<option name="item_type">9</option>
				<option name="item_type">10</option>
				<option name="item_type">11</option>
				<option name="item_type">12</option>
				<option name="item_type">13</option>
				<option name="item_type">14</option>
				<option name="item_type">15</option>
			</select>
			<input type="hidden" name="item_type_old" value="<?=$item[0];?>">
			<span> - Objeto en : <?=$item[0];?></span>
		</td>
	</tr>
	<tr>
		<td>
			<span>Index Item</span>
		</td>
		<td>
			<input type="number" name="item_index" maxlength="3" value="<?=$item[1]?>">
			<input type="hidden" name="item_index_old" value="<?=$item[1];?>">
			<span> - Objeto Index : <?=$item[1];?></span>
		</td>
	</tr>
	<tr>
		<td>
			<span>Nombre Item</span>
		</td>
		<td>
			<input type="text" name="item_name" maxlength="30" value="<?=$item[2]?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item en Inventario (X)</span>
		</td>
		<td>
			<input type="number" name="item_x" maxlength="2" value="<?=$item[3]?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item en Inventario (Y)</span>
		</td>
		<td>
			<input type="number" name="item_y" maxlength="2" value="<?=$item[4]?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Serial</span>
		</td>
		<td>
			<?php 
			$item_ser = rand(268435456,4294967295);
			$item_ser = dechex($item_ser);
			?>
			<input type="text" name="item_serial" maxlength="8" value="<?=$item[5]?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Nivel Max en Webshop</span>
		</td>
		<td>
			<select name="item_lvl">
				<option name="item_lvl">00</option>
				<option name="item_lvl">01</option>
				<option name="item_lvl">02</option>
				<option name="item_lvl">03</option>
				<option name="item_lvl">04</option>
				<option name="item_lvl">05</option>
				<option name="item_lvl">06</option>
				<option name="item_lvl">07</option>
				<option name="item_lvl">08</option>
				<option name="item_lvl">09</option>
				<option name="item_lvl">10</option>
				<option name="item_lvl">11</option>
				<option name="item_lvl">12</option>
				<option name="item_lvl">13</option>
			</select>
			<input type="hidden" name="item_lvl_old" value="<?=$item[6];?>">
			<span> - Nivel Actual : <?=$item[6];?></span>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Opcion Max en Webshop</span>
		</td>
		<td>
			<select name="item_opc">
				<option name="item_opc">00</option>
				<option name="item_opc">08</option>
				<option name="item_opc">12</option>
				<option name="item_opc">16</option>
				<option name="item_opc">20</option>
				<option name="item_opc">24</option>
				<option name="item_opc">28</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Excellent Max en Webshop</span>
		</td>
		<td>
			<select name="item_exc">
				<option name="item_exc">00</option>
				<option name="item_exc">01</option>
				<option name="item_exc">02</option>
				<option name="item_exc">03</option>
				<option name="item_exc">04</option>
				<option name="item_exc">05</option>				
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Luck</span>
		</td>
		<td>
			<select name="item_luck">
				<option name="item_luck" value="1">SI</option>
				<option name="item_luck" value="0">NO</option>				
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Skill</span>
		</td>
		<td>
			<select name="item_skill">
				<option name="item_skill" value="1">SI</option>
				<option name="item_skill" value="0">NO</option>				
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item 380 Opcion</span>
		</td>
		<td>
			<select name="item_380">
				<option name="item_380" value="1">SI</option>
				<option name="item_380" value="0">NO</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Harmony Opcion</span>
		</td>
		<td>
			<select name="item_harmony">
				<option name="item_harmony" value="1">SI</option>
				<option name="item_harmony" value="0">NO</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Precio en Webshop</span>
		</td>
		<td>
			<input type="number" name="item_price" value="<?=$item[13]?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item tipo de pago en Webshop</span>
		</td>
		<td>
			<select name="item_type_pay">
				<option name="item_type_pay" value="0">Creditos</option>
				<option name="item_type_pay" value="1">PC Point</option>
				<option name="item_type_pay" value="2">Zen + Reset</option>
				<option name="item_type_pay" value="3">Resets + Master Resets</option>
				<option name="item_type_pay" value="4">Intercambio</option>
			</select>
			<input type="hidden" name="item_type_pay_old" value="<?=$item[14];?>">

		</td>
	</tr>
	<tr>
		<td>
			<span>Item Durabilidad</span>
		</td>
		<td>
			<input type="number" name="item_dur" value="<?=$item[15]?>">
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Socket</span>
		</td>
		<td>
			<select name="item_soc">
				<option name="item_soc" value="1">SI</option>
				<option name="item_soc" value="0">NO</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Max Socket en Webshop</span>
		</td>
		<td>
			<select name="item_soc_q">
				<option name="item_soc_q">0</option>
				<option name="item_soc_q">1</option>			
				<option name="item_soc_q">2</option>			
				<option name="item_soc_q">3</option>			
				<option name="item_soc_q">4</option>			
				<option name="item_soc_q">5</option>			
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Ancient en Webshop</span>
		</td>
		<td>
			<select name="item_anc">
				<option name="item_anc">0</option>
				<option name="item_anc">1</option>			
				<option name="item_anc">2</option>			
				<option name="item_anc">3</option>		
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Requerimiento de Clase</span>
		</td>
		<td>
			<select name="item_req_class">
				<option name="item_req_class" value="0">Dark Wizard</option>
				<option name="item_req_class" value="1">Soul Master</option>			
				<option name="item_req_class" value="2">Grand Master</option>
				<option name="item_req_class" value="16">Dark Knight</option>
				<option name="item_req_class" value="17">Blade Knight</option>			
				<option name="item_req_class" value="18">Blade Master</option>			
				<option name="item_req_class" value="32">Fairy Elf</option>			
				<option name="item_req_class" value="33">Muse Elf</option>			
				<option name="item_req_class" value="34">High Elf</option>	
				<option name="item_req_class" value="48">Magic Gladiator</option>
				<option name="item_req_class" value="50">Duel Master</option>			
				<option name="item_req_class" value="64">Dark Lord</option>
				<option name="item_req_class" value="66">Lord Emperor</option>
				<option name="item_req_class" value="80">Summoner</option>			
				<option name="item_req_class" value="81">Bloody Summoner</option>			
				<option name="item_req_class" value="82">Dimension Master</option>		
				<option name="item_req_class" value="999">Todos</option>		
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<span>Item Imagen (max 128 x 128)</span>
		</td>
		<td>

			<input type="text" value="<?=$item[20]?>" readonly>
			<input type="file" name="item_img">
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<center>
			<button type="submit">MODIFICAR ITEM</button>
			</center>
		</td>
	</tr>



</table>
</form>
<?php
die();
}

function edit_item_to_db(){

	$item_in_store = stripslashes($_REQUEST['item_in_store']);
	$item_type = stripslashes($_REQUEST['item_type']);
	$item_type_old = stripslashes($_REQUEST['item_type_old']);
	$item_index = stripslashes($_REQUEST['item_index']);
	$item_index_old = stripslashes($_REQUEST['item_index_old']);
	$item_name = stripslashes($_REQUEST['item_name']);
	$item_x = stripslashes($_REQUEST['item_x']);
	$item_y = stripslashes($_REQUEST['item_y']);
	$item_serial = stripslashes($_REQUEST['item_serial']);
	$item_lvl = stripslashes($_REQUEST['item_lvl']);
	$item_lvl_old = stripslashes($_REQUEST['item_lvl_old']);
	$item_opc = stripslashes($_REQUEST['item_opc']);
	$item_exc = stripslashes($_REQUEST['item_exc']);
	$item_luck = stripslashes($_REQUEST['item_luck']);
	$item_skill = stripslashes($_REQUEST['item_skill']);
	$item_380 = stripslashes($_REQUEST['item_380']);
	$item_harmony = stripslashes($_REQUEST['item_harmony']);
	$item_price = stripslashes($_REQUEST['item_price']);
	$item_type_pay = stripslashes($_REQUEST['item_type_pay']);
	$item_type_pay_old = stripslashes($_REQUEST['item_type_pay_old']);
	$item_dur = stripslashes($_REQUEST['item_dur']);
	$item_soc = stripslashes($_REQUEST['item_soc']);
	$item_soc_q = stripslashes($_REQUEST['item_soc_q']);
	$item_anc = stripslashes($_REQUEST['item_anc']);
	$item_req_class = stripslashes($_REQUEST['item_req_class']);
	$item_img = stripslashes($_REQUEST['item_img']);
	$item = stripslashes($_REQUEST['item_type']);

	$path = ('./items2/'.$item_type.'/');
	$path = "$path$item_img";
	$fp = fopen($path, 'r');
	$file = fread($fp, 1024000);
	fclose($fp);

	
	//echo var_dump($_REQUEST);
$select = Query("select * 
	from Webshop_Items  
	where item_type = '$item_type_old' 
	and item_index = '$item_index_old'  
	and item_pay = '$item_type_pay_old' 
	and item_lvl = '$item_lvl_old'");
$select1 = NumRow($select);
$select2 = Fetch($select);

//echo $select1;

if ($select1 == 1) {
	$file2 = bin2hex($file);
	//$item_serial = bin2hex($item_serial);
	$item_img_enc = bin2hex($file);
	$item_img = bin2hex($item_img);
	$query = mssql_query("update Webshop_Items set item_img_enc = 0x".$item_img_enc." where item_type = '$item_type_old'and item_index = '$item_index_old'and item_lvl = '$item_lvl_old'and item_pay = '$item_type_pay_old'");
	$query = mssql_query("update Webshop_Items set item_img = 0x".$item_img." where item_type = '$item_type_old'and item_index = '$item_index_old'and item_lvl = '$item_lvl_old'and item_pay = '$item_type_pay_old'");
	$query = mssql_query("update Webshop_Items set item_in_store = '$item_in_store',item_type = '$item_type',item_index = '$item_index',item_name = '$item_name',item_x = '$item_x',item_y = '$item_y',item_serial = '$item_serial',item_lvl = '$item_lvl',item_opc = '$item_opc',item_exc = '$item_exc',item_luck = '$item_luck',item_skill = '$item_skill',item_380 = '$item_380',item_harmony = '$item_harmony',item_price = '$item_price',item_pay = '$item_type_pay',item_dur = '$item_dur',item_soc = '$item_soc',item_num_soc = '$item_num_soc',item_anc = '$item_anc',item_req_class = '$item_req_class' where item_type = '$item_type_old'and item_index = '$item_index_old'and item_lvl = '$item_lvl_old'and item_pay = '$item_type_pay_old'");
}

if ($select1 == 0) {
	die('
		<strong>El Objeto no existe en la base de datos</strong><br>
		<a href="?module=start&item='.$item.'">CONTINUAR</a>
		');
}
if ($select1 == 1) {
	die('
		<strong>El Objeto ha sido modificado en la base de datos</strong><br>
		<a href="?module=start&item='.$item.'">CONTINUAR</a>
		');
}
/*
echo $item_type.'<br>';
echo $item_index.'<br>';
echo $item_name.'<br>';
echo $item_x.'<br>';
echo $item_y.'<br>';
echo $item_serial.'<br>';
echo $item_lvl.'<br>';
echo $item_opc.'<br>';
echo $item_exc.'<br>';
echo $item_luck.'<br>';
echo $item_skill.'<br>';
echo $item_380.'<br>';
echo $item_harmony.'<br>';
echo $item_price.'<br>';
echo $item_type_pay.'<br>';
echo $item_dur.'<br>';
echo $item_soc.'<br>';
echo $item_soc_q.'<br>';
echo $item_anc.'<br>';
echo $item_img.'<br>';
echo $file.'<br>';*/

}

/*
function MSSQL_Log($SQL_Log, $Command)
    {
        @mkdir("modules/Logs");
        if(!file_exists("modules/Logs/CTM_MSSQL.htm"))
        {
            $Creat = @fopen("modules/Logs/CTM_MSSQL.htm", "a+");
            @fwrite($Creat, "*******************************************<br />\n -> Effect Web ".base64_decode(Web_Version)."<br />\n -> MSSQL Security Log<br />\n -> Powered by Erick-Master<br />\n -> CTM Team Softwares<br />\n -> www.ctmts.com.br<br />\n*******************************************<br />\n\n");
            @fclose($Creat);
        }
        
        $Log .= "&bull; Date: <strong>".date("d/m/Y")."</strong><br />\n";
        $Log .= "&bull; Hour: <strong>".date("H:i:s")."</strong><br />\n";
        $Log .= "&bull; Time: <strong>".time()."</strong><br />\n";
        $Log .= "&bull; Recent IP Detected: <strong>".$_SERVER["REMOTE_ADDR"]."</strong><br />\n";
        $Log .= "&bull; File Error: <strong>".__FILE__."</strong><br />\n";
        $Log .= "&bull; Request: <strong>".$_SERVER["REQUEST_URI"]."</strong><br />\n";
        $Log .= "&bull; Command Fail: <strong>".$Command."</strong><br />\n";
        $Log .= "&bull; Exec: <strong>".$SQL_Log."</strong><br />\n";
        $Log .= "==============================================================================================================<br />\n";
        
        $Log_File = @fopen("modules/Logs/CTM_MSSQL.htm", "a");
        @fwrite($Log_File, $Log);
        @fclose($Log_File);
    }
    function Query($CTM_MSSQL)
    {
        $Query = @mssql_query($CTM_MSSQL);
        if($Query == FALSE)
        {
            if(constant("MSSQL_Security_Log") == TRUE)
            {
                MSSQL_Log($CTM_MSSQL, "Query");
            }
            exit("<span style=\"
                border:1px dashed #c00; 
                color:#c00; 
                padding:6px; 
                background-color:#ffebe8;\">
                TNG-Error #2: Error al ejecutar Query : <strong>\"{$CTM_MSSQL}\"</strong></span>");
        }
        return $Query;
    }
    function Fetch($CTM_MSSQL)
    {
        return @mssql_fetch_row($CTM_MSSQL);
    }
    function NumRow($CTM_MSSQL)
    {
        return @mssql_num_rows($CTM_MSSQL);
    }
    function FetchArray($CTM_MSSQL)
    {
        return @mssql_fetch_array($CTM_MSSQL);
    }
    function FetchObject($CTM_MSSQL)
    {
        return @mssql_fetch_object($CTM_MSSQL);
    }
    function NumQuery($CTM_MSSQL)
    {
        return @mssql_num_rows($this->Query($CTM_MSSQL));
    }
    function FetchQuery($CTM_MSSQL)
    {
        return @mssql_fetch_row($this->Query($CTM_MSSQL));
    }

*/
?>

	</body>
	</html>