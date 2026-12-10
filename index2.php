<?php
header('Content-Type: text/html; charset=UTF-8');
//require("engine/functions.php");
session_start( );
ob_start( );
require_once( "config.php" );
require_once( "functions.php" );



if(Check_Connect_GameServer("127.0.0.1",55900))
          {
              $status = 1;//'<font color="#00ff00"><b>Online</b></font>';
          }
          else
          {
              $status = 0;//'<font color="#e4151d"><b>Offline</b></font>';
          }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title><?=$core['webtitle'];?></title>
    <?php
    $datecomp = date('D d, M y h:i a');
$debug = 0;

    	if ($debug == 1) {
	echo "<link rel=stylesheet type=text/css href=debug.css />";
	}


    ?>
    <link rel="stylesheet" type="text/css" href="resource/style.css" />
  <style>

	

  </style>

  </head>
<body >
	<?php 
	require_once('head.php');
	head();
	?>
			<!-- APARTIR DE AQUI INSERCION DE MODULOS -->

			<?php			
if (isset($_SESSION['usuario'])) {
	if ($_REQUEST['page']) {
		header('Location: ?user_cp=user');
	}
}


	switch($_REQUEST['user_cp'])
	{
		case 'check_user':
			check_user();
		break;
		case 'user':
			user();
		break;
		case 'logout':
			logout();
		break;
	}
	
	switch($_REQUEST['page'])
	{
		case '':

		break;

		case 'home':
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
		case 'ranking_guild':
			ranking_guild_form();
		break;
		case 'ranking_dw':
			ranking_form_dw();
		break;
		case 'ranking_sm':
			ranking_form_sm();
			break;
		case 'ranking_gm':
		 	ranking_form_gm();
		 	break;
		case 'ranking_dk':
		 	ranking_form_dk();
		 	break;
		case 'ranking_bk':
		 	ranking_form_bk();
		 	break; 
		case 'ranking_bm':
		 	ranking_form_bm();
		 	break;
		case 'ranking_fe':
			ranking_form_fe();
		 	break;
		case 'ranking_me':
		 	ranking_form_me();
		 	break;
		case 'ranking_he':
		 	ranking_form_he();
		 	break;
		case 'ranking_dl':
		 	ranking_form_dl();
		 	break;
		case 'ranking_le':
		 	ranking_form_le();
		 	break;
		case 'ranking_mg':
		 	ranking_form_mg();
		 	break;
		case 'ranking_dm':
		 	ranking_form_dm();
		 	break;
		case 'ranking_su':
		 	ranking_form_su();
		 	break;
		case 'ranking_bs':
		 	ranking_form_bs();
		 	break;
		case 'ranking_ds':
		 	ranking_form_ds();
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
		 	
		 	
		 	
		 	
		 	
		
		
		
		
		
		
		
		
	}
			?>					
							
<?php
require_once('footer.php');
footer()
?>

						