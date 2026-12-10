<?php
$rand = 'usuario_de_mu_bricourt';
$rand = base64_encode($rand);
define(SESSION_NAME, "$rand");
# paginas de hosting gratis
#Geocities
#Starmedia
#NBCI
ob_start();
session_name(SESSION_NAME);
session_register(SESSION_NAME);
session_start(SESSION_NAME);

header('Content-Type: text/html; charset=UTF-8');
require("engine/functions.php");
require_once "sql_inject.php"; 
include_once('sql_check.php');
require_once( "config.php" );
require_once( "functions.php" );



if(Check_Connect_GameServer("127.0.0.1",55557))
          {
              $status = 1;//'<font color="#00ff00"><b>Online</b></font>';
          }
          else
          {
              $status = 0;//'<font color="#e4151d"><b>Offline</b></font>';
          }
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="shortcut icon" href="./img/favicon.png">
	<script src="js/jquery.min.js"></script>
    <title><?=$core['webtitle'];?></title>
    <?php
    $datecomp = date('D d, M y h:i a');
$debug = 0;
Check_Jobs();
    	if ($debug == 1) {
	echo "<link rel=stylesheet type=text/css href=debug.css />";
	}


    ?>
    	<link rel="stylesheet" type="text/css" href="resource/style.css"/>
<!--    <link rel="stylesheet" type="text/css" href="resource/style.css" media="all and (min-width:769px)" />-->
<!--	<link rel="stylesheet" type="text/css" href="resource/style.css" media="all and (min-width:321px) and (max-width: 768px)" />    -->
<!--	<link rel="stylesheet" type="text/css" href="resource/style.css" media="all and (min-width:0px) and (max-width: 320px)"/> -->
  <style>
body{
	width: fit-content;
    height: fit-content;
    margin: auto;
    background-image: url(img/12.gif);
    background-size: 200px 64px;
    background-repeat-y: no-repeat;
    background-position-y: bottom;
    background-blend-mode: hard-light;

}
* {
cursor: url(img/cursor/1.cur), auto;
}

*:active {
cursor: url(img/cursor/3.png), auto;
}
*:focus{
cursor: url(img/cursor/3.png), auto;
}
*:focus-within {
cursor: url(img/cursor/3.png), auto;
}
*:focus-visible {
cursor: url(img/cursor/3.png), auto;
}
a:hover,input[type=button]:hover,input[type=submit]:hover {
cursor: url(img/cursor/2.cur), auto;
}
a:active,input:active {
cursor: url(img/cursor/3.cur), auto;
}
a:focus,input:focus{
cursor: url(img/cursor/3.png), auto;
}
a:focus-within,input:focus-within {
cursor: url(img/cursor/3.png), auto;
}
a:focus-visible,input:focus-visible {
cursor: url(img/cursor/3.png), auto;
}
/*body:active,a:active,input:active,textarea:active,button:active,select:active,option:active {
cursor: url(img/cursor/1.cur), auto;
}

a:hover,input:hover,textarea:hover,button:hover,select:hover,option:hover {
cursor: url(img/cursor/2.cur), auto;
}*/

input, select, option, button, textarea{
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
                z-index: 9999;
                transition: .5s;

}	
	
input:hover, select:hover, option:hover, button:hover, textarea:hover{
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
                z-index: 9999;
                transition: .5s;
}	

.langesp{
	width: fit-content;
	background-image: url('img/flags/espanol.gif');
	background-position: left;
	background-repeat: no-repeat;
	text-align: right;
	padding-left: 20px;
	transition: 0.5s all;
	box-shadow: 0px 0px 0px #8f7a60;
	float: left;
	transform: scale3d(1.0,1.0,1.5);
}
.langesp:hover{
	width: fit-content;
	background-image: url('img/flags/espanol.gif');
	background-position: center;
	background-repeat: no-repeat;
	text-align: right;
	padding-left: 20px;
	transform: scale3d(2.5, 2.5, 1.5) translateX(30px);
	box-shadow: 0px 0px 5px #8f7a60 inset;
	z-index: 9999;
	transition: 0.5s all;
}
.langeng{
	width: fit-content;
	background-image: url('img/flags/us.gif');
	background-position: left;
	background-repeat: no-repeat;
	text-align: right;
	padding-left: 20px;
	transition: 0.5s all;
	box-shadow: 0px 0px 0px #8f7a60;
	transform: scale3d(1.0,1.0,1.5);
	float: left;
}
.langeng:hover{
	width: fit-content;
	background-image: url('img/flags/us.gif');
	background-position: center;
	background-repeat: no-repeat;
	text-align: right;
	padding-left: 20px;
	box-shadow: 0px 0px 5px #8f7a60 inset;
	transform: scale3d(2.5, 2.5, 1.5) translateX(-2px);
	z-index: 9999;
	transition: 0.5s all;
}

  </style>

  </head>
<body class="body">
	
	
  
	<!-- <div class="rain"></div>
	<style type="text/css">
		:root{
			--bar-color:#ccc;
			/*--fill-size:-100;*/
			--fill-size:0;
		}
		/*.rain{
			position: relative;
			width: 100%;
			height: 1000px;
			background-color: transparent;
			border-radius: 2em;
			overflow: hidden;
		}*/
		.rain::before{
			content: '';
			position: absolute;
			width: 32px;
			height: 32px;
			/*background-color: var(--bar-color);*/
			background-image: url('img/moderador.gif');
			/*transform: translateX(-100%);*/
			/*animation: fill-bar 8s 3s ease-in-out forwards;
			fill-bar 8s 3s cubic-bezier(0.44, 0.4, 1, 1) forwards;*/
   /* transform: translate3d(0px, 7000%, 10px);*/
   transform: scale3d(1.5,1.5,1.5) rotate3d(0, 1, 0, 180deg);
    animation-duration: 3s;
    animation-timing-function: cubic-bezier(0.44, 0.4, 1, 1);
    animation-delay: 3s;
    animation-iteration-count: infinite;
    animation-direction: alternate;
    animation-fill-mode: forwards;
    animation-play-state: running;
    animation-name: fill-bar;
		}
		@keyframes fill-bar {
			to{
				/*transform: translateX(var(--fill-size));*/
				/*transform: translate3d(0px, var(--fill-size), 10px);*/
				transform: rotate3d(0, var(--fill-size), 0, 180deg);

			}
		}
	</style>  --> 

<script>
	function iniciar(){
		user=document.getElementById("userid");
		pwd=document.getElementById("pwd");

		user.addEventListener("input", validacion, false);
		pwd.addEventListener("input", validacion, false);
		validacion();
	}
	function validacion(){
		if(user.value==''){
			user.setCustomValidity('Ingrese usuario');
		}else{
			user.setCustomValidity('');
		}
		if(pwd.value==''){
			pwd.setCustomValidity('Ingrese contraceña');
		}else{
			pwd.setCustomValidity('');
		}
	}
window.addEventListener("load", iniciar, false);
</script>
	<?php 
 
	require_once('head.php');
head();
	?>
			<!-- APARTIR DE AQUI INSERCION DE MODULOS -->

			<?php
			//echo $_SESSION['usuario'];
			/*if (isset($_SESSION['usuario'])){
				if ($_REQUEST['page']) {				
					header('Location: ?user_cp='.$_SESSION['usuario']);
				}
					
			}*/
			
if (isset($_SESSION['usuario'])) {
	if ($_REQUEST['page']) {
		header('Location: ?user_cp=user');
	}
}




/*	$GLOBALS['$usu1'] = stripslashes($_REQUEST['user_cp']);
if ($_REQUEST['user_cp'] == $GLOBALS['$usu1']) {
	$GLOBALS['$verify_user'] = 1;
	usuario_verificado($GLOBALS['$usu1'],$GLOBALS['$verify_user']);
}
else {
	$GLOBALS['$verify_user'] = 0;
}*/?>
 <!--onmouseenter="alert('hizo clic!')">mi_enlace1</a>-->
<?php
if (strtolower(basename($_SERVER['REQUEST_URI'])) == 'mubricourt' ||
	strtolower(basename($_SERVER['REQUEST_URI'])) == 'index.php') {
 	header('Location: index.php?page=home');
 } 
	switch($_REQUEST['user_cp'])
	{

		case 'check_user':
			check_user();
			user();
		break;
		case 'user':
			slider();
			user();
		break;
		case 'logout':
			logout();
		break;
		case 'ranking':
			ranking_form();
			user();
		break;
		case 'reset':
		 	reset_char();
			user();
		 	break;
		 case 'resetcharacter':
		 	reset_character();
			user();
		 	break;
		case 'mreset':
		 	mreset_char();
			user();
		 	break;
		 case 'mresetcharacter':
		 	mreset_character();
			user();
		 	break;
		case 'add_points':
		 	add_points();
			user();
		 	break;
		case 'vault':
		 	vault();
			user();
		 	break;
		 case 'inventory':
		 	inventory();
			user();
		 	break;
		case 'status':
		 	status();
			user();
		 	break;
		case 'delete_char':
		 	delete_char();
			user();
		 	break;
		 case 'delete_char2':
		 	delete_char2();
			user();
		 	break;
		 	// INCOMPLETO
		case 'chg_class':
		 	chg_class();
			user();
		 	break;
		 	// INCOMPLETO
		 case 'chg_class2':
		 	chg_class2();
			user();
		 	break;
		 	// INCOMPLETO
		 case 'chg_class3':
		 	chg_class3();
			user();
		 	break;

		case 'add_skill':
		 	add_skill();
			user();
		 	break;
		 	// INCOMPLETO
		case 'c_credits':
		 	c_credits();
			user();
		 	break;
		 	// INCOMPLETO
		case 'donate':
		 	donate();
			user();
		 	break;
		case 'maps':
		 	maps();
			user();
		 	break;
		case 'webshop':
		 	webshop();
			user();
		 	break;
		 // INCOMPLETO
		case 'buy_vip':
			buy_vip();
			user();
		break;
		// INCOMPLETO
		case 'buy_vip1':
			buy_vip1();
			user();
		break;
		// INCOMPLETO
		case 'buy_vip1_1':
			buy_vip1_1();
			user();
		break;
		case 'add_seed_in_items':
			add_seed_in_items();
			user();
		break;
		case 'add_seed_in_items2':
			add_seed_in_items2();
			user();
		break;
		case 'select_item':
			select_item();
			user();
		break;
		case 'select_seed':
			select_seed();
			user();
			break;

		case 'select_socket':
			select_socket();
			user();
			break;

			// INCOMPLETO
		case 'credits':
			credits();
			user();
			break;


		case 'add_seed':
			add_seed();
			user();
		break;

		case 'chat':
			chat_area();
			user();
			break;

		case 'luck':
			luck();
			user();
		break;
		case 'luck1':
			luck1();
			user();
		break;

		case 'reg_number':
			reg_number();
			user();
			break;

		case 'misions':
			misions();
			user();
			break;	

		case 'test':
			test();
			user();
		break;

		 	
	}
	
/*if ($_REQUEST['page']) {
	$GLOBALS['$verify_user'] = 0;
}
if ($_REQUEST['user_cp']) {
	$GLOBALS['$verify_user'] = 1;
}*/


	switch($_REQUEST['page'])
	{
		case '':

			
		break;

		case 'home':
			slider();
			home_form();
		break;

		case 'register':
			register_form();
		break;
		case 'ranking':
			ranking_form();
		break;
		case 'new_reg':
			new_reg_form();
		break;
		 case 'webshop':
		 	webshop();
		 	break;
		case 'contact':
		 	contact();
		 	break;
		case 'terms':
			terms();
			break;
		case 'login':
			login();
			break;
		case 'chat':
			chat_area();
			break;
		 	
		 	
		 	
		 	
		 	
		
		
		
		
		
		
		
		
	}
			?>					
							
<?php
require_once('footer.php');
footer()
?>

						