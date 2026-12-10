<?php 
$Page_Request = strtolower(basename($_SERVER['REQUEST_URI']));
$Page_File = strtolower(basename(__FILE__));
if ($Page_Request == $Page_File)
    {
    exit("

        <title>FUERA DE AQUI INTRUSO</title>
        <span style=\"
        border:1px dashed #c00; 
        color:#c00; 
        padding:6px; 
        background-color:#ffebe8;
        vertical-align: 10px;
        \"><strong>Error: Acceso Prohibido.</strong></span>");
    }
if ($_SESSION['usuario'] == '') {
    header('Location: ?page=login');
}
?>
<style>
   .menu_webshop ul {
    }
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
    <?


   /* echo $_REQUEST['user_cp'];
    echo $_REQUEST['item'];*/
    ?>
    <!-- <img src="./img/supermod.gif"> -->
    <!--<IMG src="bnbnbn.php?x=200&y=30&per=65&bg=#FF4356&fg=#456890">-->
    <span>AVISO IMPORTANTE: PARA COMPRAR EN LA TIENDA SIN RIESGOS DE PERDER OBJETOS
    DEBERAS DEJAR EN EL BAUL UNOS ESPACIOS MINIMOS DE 5x4 AL PRINCIPIO, SI NO LO HACE
    PERDERA SUS OBJETOS QUE TENGA EN ESA POSICION</span><br>
    <center>
    <img src="./img/ware_webshop.png" width="30%" height="30%">
    </center>
    <br>
    <span>METODOS DE COMPRA EN LA TIENDA</span>
    <ul>
        <li><a href="?user_cp=webshop&pay_with=0">Creditos</a></li>
        <!-- <li><a href="?user_cp=webshop&pay_with=1">PC Points</a></li>
        <li><a href="?user_cp=webshop&pay_with=2">Zen + Reset</a></li>
        <li><a href="?user_cp=webshop&pay_with=3">Resets + Master Resets</a></li>
        <li><a href="?user_cp=webshop&pay_with=4">Intercambio</a></li> -->
    </ul>
</td>
</tr>
<tr>
    <td>
        <span>CATEGORIAS</span>
        <?php if ($_REQUEST['user_cp'] == 'webshop' && $_REQUEST['pay_with'] != '') {
            ?>
    <ul>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=0">Swords</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=1">Axes</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=2">Maces | Scepters</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=3">Spears</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=4">Bows | Crossbows</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=5">Staffs</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=6">Shields</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=7">Helms</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=8">Armors</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=9">Pants</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=10">Gloves</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=11">Boots</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=12"> Wings | Orbs | Seed | Spheres </a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=13"> Pets | Rings | Amulets </a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=14">Items Simples</a></li>
        <li><a href="?user_cp=webshop&pay_with=<?=$_REQUEST['pay_with'];?>&item=15">Scrolls</a></li>
    </ul>
    <?php }?>
</td>
</tr>
</table>

    <?php 
    t_center1(100,left);
    if ($_REQUEST['user_cp'] == 'webshop' && $_REQUEST['pay_with'] != '') {
      switch ($_REQUEST['item']) {
                case '':
                    echo '<center>WEBSHOP MU BRICOURT</center>';
                break;
                case 0:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 1:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 2:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 3:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 4:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 5:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 6: 
               item($_REQUEST['item'],$_REQUEST['pay_with']);             
                break;

                case 7:
               item($_REQUEST['item'],$_REQUEST['pay_with']);                
                break;
                
                case 8:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 9:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 10:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 11:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 12:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 13:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 14:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

                case 15:
               item($_REQUEST['item'],$_REQUEST['pay_with']);
                break;

        }
    }
    t_center2();


    function item($item,$pay){
        $select_items = Query("select 
    item_type, item_index, item_name,
    item_x, item_y, item_lvl, item_opc,
    item_exc, item_luck, item_skill,
    item_380, item_dur, item_soc, item_num_soc,
    item_anc, item_harmony, item_req_class, item_img,
    item_price, item_pay from Webshop_Items where item_type = '$item' and item_pay = '$pay' and item_in_store = '1' order by item_type asc, item_index asc ");
$select_item_nums = NumRow($select_items);
t_center1(100,left);
?>
    </td>
</tr>
<tr>
    <td>
        <style type="text/css">
            div.items{
                width: 30%;
                height: 350px;
                text-align: center;
                float: left;
                background:linear-gradient(black,black,transparent,black,black);
                font-size: 12px;
                border-style: groove;
                border-image: url(img/border.png) 4 stretch;
                transition: .5s;
            }
            div.items:hover{
                text-align: center;
                float: left;
                background:linear-gradient(black,black,rgba(255,0,0,1),black,black);
                transition: .5s;
            }
           div span.items{
                background:linear-gradient(black,rgba(255,100,100,0.5),black);
                display: block;
                transition: .5s;
            }
           div span.items:hover{
                background:linear-gradient(black,rgba(255,0,0,1),black);
                display: block;
                transition: .5s;
            }
            input.items{
                 width: 100%;
                height: fit-content;
                text-align: center;
                padding: 15px 3px;
                float: left;
                background:linear-gradient(black,rgba(150,150,0,1),black);
                transition: .5s;
                font-family: Secret Service Typewriter;
                font-size: 12px;
            }
            input.items:hover{
                height: fit-content;
                text-align: center;
                float: left;
                color: red;
                background:linear-gradient(black,rgba(255,255,0,1),black);
                transition: .5s;
            }
            div.hidden{
                width: 240px;
                height: 300px;
                position: absolute;
                color: rgba(255,255,255,0);
                background-color: rgba(100,100,100,0);
            }
            div.hidden:hover{
                visibility: 100%;
                position: absolute;
                color: rgba(255,255,255,100);
                background-color: rgba(100,100,100,1);
            }
        </style>
<?php
for ($i=0; $i < $select_item_nums; $i++) { 
$item = Fetch($select_items);
//echo $item[17];
?>
<div  class="items" title="
    Comprar por <?=$item[18];?> <?=pay($item[19]);?>

    <?php echo ($item[7] > '0') ? 'Excellent' : '';?> <?=$item[2]?> +<?=$item[5]?> 
    +<?=$item[6]?>(Opt) 
    <?php echo ($item[8] > '0') ? '+ Luck' : '';?>
    
    <?php echo ($item[9] > '0') ? '+ Skill' : '';?>

    <?php echo ($item[13] > '0') ? '+'.$item[13].' Sockets' : '';?>

    ---------------------------------------
    Puede ser equipado por <?=classes($item[16]);?>
    ">


<style type="text/css">
    div.hidden{
                width: 240px;
                height: 300px;
                position: absolute;
                color: rgba(255,255,255,0);
                background-color: rgba(100,100,100,0);
            }
    div.hidden:hover{
                visibility: 100%;
                position: absolute;
                color: rgba(255,255,255,100);
                background-color: rgba(100,100,100,1);
            }
    input{
                
            }
        </style>
<!-- <div class="hidden">
   <span ><?php echo ($item[7] > '0') ? 'Excellent' : '';?> <?=$item[2]?></span>
<span>+<?=$item[5]?> +<?=$item[6]?>(Opt)
<?php echo ($item[8] > '0') ? '+Luck' : '';?>
    <?php echo ($item[9] > '0') ? '+Skill' : '';?>
    <?php echo ($item[13] > '0') ? '+'.$item[13].' Sockets' : '';?>

    </span>



</div> -->

<br><span class="items"><?=$item[2]?></span>
<form action="?user_cp=webshop&pay_with=<?=$item[19];?>&item=<?=$item[0];?>&action=buy" method="post">
<input type="hidden" name="item_type" value="<?=$item[0];?>">    
<input type="hidden" name="item_index" value="<?=$item[1];?>">    
<input type="hidden" name="item_name" value="<?=$item[2];?>">    
<input type="hidden" name="item_pay" value="<?=$item[19];?>">    
<input type="submit" value="Comprar" class="items"><br>
</form>
<br><span>+<?=$item[5]?> +<?=$item[6]?>(Opt) 
    <?php echo ($item[7] > '0') ? '+ Excellent' : '';?> 
    <?php echo ($item[8] > '0') ? '+ Luck' : '';?>
    <?php echo ($item[9] > '0') ? '+ Skill' : '';?>
    <?php echo ($item[13] > '0') ? '+'.$item[13].' Sockets' : '';?>

    </span>
    <?php 
    $item[3]*=32;
    $item[3].='px';
    $item[4]*=32;
    $item[4].='px';

    ?>
    <style type="text/css">
        img.item_img{

                /*width: <?=$item[3];?>;
                height: <?=$item[4];?>;*/
        }
        div.item_img{
            height: fit-content;
            mix-blend-mode: overlay;
            transition: .5s;
        }
        div.item_img:hover{
            height: 100%;
            mix-blend-mode: normal;
            transition: .5s;
        }

    </style>

<div class="item_img" >
<br><span><center></center><img class="item_img"  width="<?=$item[3];?>" height="<?=$item[4];?>" src="./items2/<?=$item[0];?>/<?=$item[17];?>"></span>
<br><span>Precio: <?=$item[18];?> <?=pay($item[19]);?></span>
<br><span>Req Clase: <?=classes($item[16]);?></span>


</div>
</div>



<?php
    }
?>
</td>
</tr>
<tr>
    <td>
<?php
//echo $select_item_nums;
t_center2();
    }


if ($_REQUEST['user_cp'] == 'webshop' && 
    $_REQUEST['pay_with'] >= '0' &&
    $_REQUEST['pay_with'] <= '4' &&
    $_REQUEST['item'] != '' &&
    $_REQUEST['action'] == 'buy') {
    buy_item();
        }

function buy_item(){
    $item_type = stripslashes($_REQUEST['item_type']);
    $item_index = stripslashes($_REQUEST['item_index']);
    $item_name = stripslashes($_REQUEST['item_name']);
    $item_pay = stripslashes($_REQUEST['item_pay']);
    $Query = Query("select 
    item_type, item_index, item_name,
    item_x, item_y, item_lvl, item_opc,
    item_exc, item_luck, item_skill,
    item_380, item_dur, item_soc, item_num_soc,
    item_anc, item_harmony, item_req_class, item_img,
    item_price, item_pay from Webshop_Items 
    where item_type = '$item_type' 
    and item_pay = '$item_pay'
    and item_name = '$item_name'
    and item_index = '$item_index'");
    $item_check = NumRow($Query);
    $item_check2 = Fetch($Query);
    $serial0 = Query("select 
    item_serial from Webshop_Items 
    where item_type = '$item_type' 
    and item_pay = '$item_pay'
    and item_name = '$item_name'
    and item_index = '$item_index'");
    $serial1 = Fetch($serial0);
    $serial = $serial1[0];
if ($item_check == 1) {
      $usuario = base64_decode($_SESSION['usuario']);
$item_type = dechex($item_check2[0]);
$item_type = (strlen($item_type) == 1)? "0$item_type" : "$item_type";

$item_index = dechex($item_check2[1]);
$item_index = (strlen($item_index) == 1)? "0$item_index" : "$item_index";


echo "$item_type $item_index <br>";
    for ($i=0; $i < 108; $i++) { 
        $Query2 = Query("select 
            substring(Items,  ($i * 16 + 1) ,16) 
            from warehouse where AccountID='$usuario'");
        $Query3 = Query("select 
            substring(Items,  ($i * 16 + 1) ,1) 
            from warehouse where AccountID='$usuario'");
        $Query4 = Query("select 
            substring(Items,  ($i * 16 + 10) ,1) 
            from warehouse where AccountID='$usuario'");

        $warehouse_item = Fetch($Query2);
        $warehouse_item3 = Fetch($Query3);
        $warehouse_item4 = Fetch($Query4);

        $warehouse_item2 = bin2hex($warehouse_item[0]);

        $warehouse_item3 = bin2hex($warehouse_item3[0]);
        $warehouse_item4 = bin2hex($warehouse_item4[0]);

        
        $warehouse_item4 = substr($warehouse_item4, 0,1);
        $item_type_to_db = hexdec($warehouse_item4);
        $item_index_to_db = hexdec($warehouse_item3);

        $warehouse_item1 .= bin2hex($warehouse_item[0]);
        
        $Query5 = Query("select item_x,item_y from Webshop_Items 
            where item_type = '$item_type_to_db' 
            and item_index = '$item_index_to_db'");

        $item_real_long = Fetch($Query5);

      //echo "$warehouse_item2 $warehouse_item3 $warehouse_item4 $item_index_to_db $item_type_to_db $i <br>";
        //echo "$warehouse_item1";
    }
    

      
}

    $check_credits = Query("select AccountID, Credits from Memb_Credits where AccountID = '$usuario'");
    $creditos = Fetch($check_credits);
    
    if ($creditos[1] >= $item_check2[18]) {
        $creditos[1] -= $item_check2[18];
        $Query2 = Query("select 
            substring(Items,  (0 * 16 + 1) ,16) 
            from warehouse where AccountID='$usuario'");
        $Query2_item = Fetch($Query2);
        


        $index = dechex($item_check2[1]);
        $level = 'EFFF';
        $opc = '007F00';
        $type = dechex($item_check2[0]);

        echo "$index index $item_check2[1]<br>";
        echo "$level level<br>";
        echo "$serial serial<br>";
        echo "$opc <br>";
        echo $type."D type $item_check2[0]<br>";
        //$vault = str_replace($Query2_item[0], replace, subject) 
    }
    echo "$creditos[1]";
    echo "$item_check2[18]";
    /*echo $item_type;
    echo $item_index;
    echo $item_name;
    echo $item_pay;*/

}


    function classes($classes){
    switch ($classes) {
        case '999':
            $classes = 'Cualquiera';
            return $classes;
            break;
        case '0':
            $classes = 'Dark Wizard';
            return $classes;
            break;
        case '1':
            $classes = 'Soul Master';
            return $classes;
            break;
        case '2':
            $classes = 'Grand Master';
            return $classes;
            break;
        case '16':
            $classes = 'Dark Knight';
            return $classes;
            break;
        case '17':
            $classes = 'Blade Knight';
            return $classes;
            break;
        case '18':
            $classes = 'Blade Master';
            return $classes;
            break;
        case '32':
            $classes = 'Fairy Elf';
            return $classes;
            break;
        case '33':
            $classes = 'Muse Elf';
            return $classes;
            break;
        case '34':
            $classes = 'High Elf';
            return $classes;
            break;

        case '48':
            $classes = 'Magic Gladiator';
            return $classes;
            break;
        case '49':
            $classes = 'Duel Master';
            return $classes;
            break;
        case '50':
            $classes = 'Duel Master';
            return $classes;
            break;
        case '64':
            $classes = 'Dark Lord';
            return $classes;
            break;
        case '65':
            $classes = 'Lord Emperor';
            return $classes;
            break;
        case '66':
            $classes = 'Lord Emperor';
            return $classes;
            break;
        case '80':
            $classes = 'Summoner';
            return $classes;
            break;
        case '81':
            $classes = 'Bloody Summoner';
            return $classes;
            break;
        case '82':
            $classes = 'Dimension Master';
            return $classes;
            break;
    }
}

function pay($pay){
    switch ($pay) {
        case '0':
            $pay = 'Creditos';
            return $pay;
            break;
        case '1':
            $pay = 'PC Points';
            return $pay;
            break;
        case '2':
            $pay = 'Zen + Resets';
            return $pay;
            break;
        case '3':
            $pay = 'Resets + Master Resets';
            return $pay;
            break;
        case '4':
            $pay = 'Intercambio';
            return $pay;
            break;
    }
}
    ?>