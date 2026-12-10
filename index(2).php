<?php
header('Content-Type: text/html; charset=UTF-8');
require("engine/functions.php");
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

$debug = 0;

    	if ($debug == 1) {
	echo "<link rel=stylesheet type=text/css href=debug.css />";
	}


    ?>
    <!--<link rel="stylesheet" type="text/css" href="./resource/style.css" />-->
  <style>
<!--
/*
* {outline: 1px dotted lightgreen;}
** {outline: 1px dotted green;}
*** {outline: 1px dotted orange;}
**** {outline: 1px dotted blue;}

***** {outline: 1px solid red;}
****** {outline: 1px solid green;}
******* {outline: 1px solid orange;}
******** {outline: 1px solid blue;}
*/


body > span#web_site_off {
	background-color: black;
	color: red;
	text-shadow: 0px 0px 5px red;
	text-align: center;
}

body > span#web_site_off_message {
	background-color: black;
	color: black;
	text-shadow: 0px 0px 5px gold;
	text-align: center;
}

/*
body {
	font-family:MuseoSans, Arial, Helvetica, Sans-seif;
	font-size:12px;
	color:#655645;
	background-image:/*url(img/bo0y.png),url(img/pie.png),*//**url(img/head.png); 
	background-repeat:no-repeat;
	background-position:/*bottom center, bottom center, *//*top center;
	background-color: #060606;
	text-shadow:1px 1px 0px #000;
	/*margin-top:200px;*/
/*	
}*/

#bo0y_bg {
	position:absolute;
	background-image:url(img/bo0y.png);
	height:20px;
	width:1650px;
	left:50%;
	margin-left:-825px;
	z-index:1;
}

#head {
	position: absolute;
	height: 500px;
	width: 20%;
	margin-top: 0px;
	margin-left: 10px;
	background-image:url(img/box.png);
	background-size: 100% 359px;
	background-repeat: no-repeat;
	float: left;

	text-align: center;

	display:block;
	font-family: 'Secret Service Typewriter';
	font-size:16px;
	color:#8f7a60;
	text-decoration: none;

}
#bottom_bg {
	position:absolute;
	background-image:url(img/pie.png);
	height:916px;
	width:1650px;
	left:50%;
	margin-left:-825px;
	z-index:1;
}



*, ul, li, h1, h2, p, b {
	margin:0px;
	padding:0px;
	list-style:none;
	line-height:1.5;
}

#menu {
	height:30px;
	/*position:absolute;*/
	width:500px;
	margin-top:215px;
	margin-left: 198px;
	background-repeat: no-repeat;
	background-color: transparent;
	z-index:2;
}



#menu li {
float:left;
}

#menu li a {
	display:block;
	margin-top:0px;
	font-family: 'Secret Service Typewriter';
	font-size:16px;
	color:#8f7a60;
	padding:3px 30px;
	border-right:1px solid #1e1a18;
	border-left:1px solid #302a26;
	text-decoration: none;
}

#menu li a:hover {
	color:#d4a262;
	background-color:rgba(255,100,0,0.2);
	text-decoration: none;
}

#menu li:first-child a {
	border-left:none;
}

#menu li:last-child a {
	border-right:none;
}

/* Move the first link away from the panda's hand */
#menu li:first-child {
	margin-left:0px;
}


div#body {
	height: 100%;
    /* position: absolute; */
    width: 935px;
    margin-top: 50px;
    margin-left: 10px;
    /* background-repeat: no-repeat; */
    /* background-color: transparent; */
    /* background: radial-gradient(black,transparent); */
    /* z-index: 2; */
    background-image: url(img/bo0y.png);
    background-position-x: -362px;
    /* background-position-y: center; */
    background-size: 1651px ;

}





#menu_izq_1 {
	/*position: absolute;*/
	height: fit-content;
	width: fit-content;
	margin-top: 60px;
	margin-left: 15px;
	float: left;
	text-align: center;
}

#menu_izq_1 ul li a {
	display:block;
	margin-top:0px;
	font-family: 'Secret Service Typewriter';
	font-size:16px;
	color:#8f7a60;
	text-shadow: 0px 0px 5px rgba(255,255,0,0.2);
	padding:3px 30px;
	text-decoration: none;

}
#menu_izq_1 ul li a:hover {
	color:#000;
	text-shadow: 0px 0px 5px gold;
	/*color:#d4a262;*/
	background-color:rgba(255,100,0,0.2);
	text-decoration: none;
	transition: .5s;
}

#contenido {
	height: 100%;
    width: 75%;
    margin-top: 55px;
    margin-left: 227px;
    /* float: right; */

}



#pie {
	/*position: absolute;*/
	height: 100px;
	width: 940px;
	margin-top: 0px;
	margin-left: 5px;
	background-image:url(img/pie.png);
	background-position: -357px;
	background-size: 1651px 100px;
	background-repeat: no-repeat;
	/*float: left;*/

	text-align: center;




}
#status {
	position: absolute;
	height: 400px;
	width: 20%;
	margin-top: 420px;
	margin-left: 10px;
	float: left;

}

  

.Copyright {
	font-family: "Copperplate Gothic", bold;
	text-align: center;
	text-shadow: 0px 0px 2px red;
}

.Copyright:hover {
	text-align: center;
	color: #000;
	text-shadow: 0px 0px 2px gold;
}

#admin {
	text-shadow: 0px 0px 2px gold;
}
#admin:hover {
	color: #000;
	text-shadow: 0px 0px 4px gold;
}



/****************************************/
body {
	width: 100%;
	height: 1296px;
	margin-top: 0px;
	margin-left: 0px;
	background-color: rgba(0,0,0,100);
	background-image:url(img/head.png);
	background-position: top center;
	background-size: 2187px 1296px;
	background-repeat: no-repeat;
	font-family: 'MuseoSans';
	font-size:16px;
	color:#8f7a60;
	text-decoration: none;
}
















.cabezera {
	width:fit-content;
	height:30px;
	margin-top:215px;
	margin-left: 198px;
	background-repeat: no-repeat;
	background-color: transparent;
	z-index:2;
}

.cabezera li {
float:left;
}


.cabezera ul li a {
	display:block;
	font-family: 'Secret Service Typewriter';
	font-size:15px;
	color:#8f7a60;
	text-shadow: 0px 0px 5px rgba(255,255,0,0.2);
	padding:3px 30px;
	border-right:1px solid #1e1a18;
	border-left:1px solid #302a26;
	text-decoration: none;

}

.cabezera li a:hover {
	color:#d4a262;
	background-color:rgba(255,100,0,0.2);
	text-decoration: none;
}


.menu_izq_1 {
	position: relative;
	height: 359px;
	width: 185px;
	margin-top: 0px;
	margin-left: 10px;
	background-image:url(img/box.png);
	background-size: 100% 100%;
	background-repeat: no-repeat;
	

	text-align: center;

	font-family: 'Secret Service Typewriter';
	font-size:16px;
	color:#8f7a60;
	text-decoration: none;
}

.menu_izq_1 ul li a {
	text-align: left;
	margin-left: 10px;
	width: 100px;
	display:block;
	color:#8f7a60;
	text-decoration: none;
	text-shadow: 0px 0px 2px rgba(255,100,0,0.5);
	padding:3px 30px;
	transition: .5s;
}

.menu_izq_1 ul li a:hover {
	text-align: center;
	background-color: rgba(255,100,0,0.2);
	color:#000;
	text-decoration: none;
	text-shadow: 0px 0px 2px rgba(255,255,0,1);
}



.input_login {
	width: 100px;
	background: linear-gradient(transparent, rgba(0,0,0,0.9), transparent);
	border-radius: 5px 0px 0px 5px;
	border-color: rgba(255,100,0,0.2);
	font-family: 'Secret Service Typewriter';
	font-size:12px;
	color:#8f7a60;
	text-shadow: 0px 0px 5px rgba(255,255,0,0.0);
	box-shadow: 0px 0px 5px rgba(255,255,0,0.0);
	transition: .5s;
	}  

.input_login:hover {
	width: 100px;
	background: linear-gradient(transparent, rgba(255,100,0,0.2), transparent);
	border-radius: 5px 0px 0px 5px;
	border-color: rgba(255,100,0,0.2);
	color:#000;
	text-shadow: 0px 0px 5px rgba(255,255,0,1);
	/*box-shadow: 0px 0px 5px rgba(255,255,0,1);*/
	transition: .5s;
	} 


.status_izq {
	position: relative;
	height: 60px;
	width: 20%;
	margin-top: 0px;
	margin-left: 10px;
	background-image:url(img/box.png);
	background-size: 100% 359px;
	background-repeat: no-repeat;
	float: left;

	text-align: center;

	display:block;
	font-family: 'Secret Service Typewriter';
	font-size:16px;
	color:#8f7a60;
	text-decoration: none;
}

.status_izq_1 {
	position: relative;
	height: fit-content;
	width: 20%;
	margin-top: 60px;
	margin-left: -190px;
	background-image:url(img/box_center.png);
	background-size: 100% ;
	/*background-repeat-x: no-repeat;*/
	float: left;

	text-align: center;

	display:block;
	font-family: 'Secret Service Typewriter';
	font-size:16px;
	color:#8f7a60;
	text-decoration: none;
}

.status_izq_2 {
	position: relative;
	height: 50px;
	width: 100%;
	margin-top: 0px;
	margin-left: 0px;
	background-image:url(img/box_down.png);
	background-size: 100% ;
	background-repeat: no-repeat;
	float: left;

	text-align: center;

	display:block;

}


#contenido {
	height: fit-content;
    width: 935px;
    margin-top: -365px;
    margin-left: 12px;
    /*margin-top: -300px;
    margin-left: 227px;*/
    background-image: url(img/bo0y.png);
    background-position-x: -365px;
    /* background-position-y: center; */
    background-size: 1651px ;
     float: left; 

}

div#cuerpo {
	height: 100%;
    /* position: absolute; */
    width: 935px;
    margin-top: 50px;
    margin-left: 10px;
    /* background-repeat: no-repeat; */
    /* background-color: transparent; */
    /* background: radial-gradient(black,transparent); */
    /* z-index: 2; */
    background-image: url(img/bo0y.png);
    background-position-x: -362px;
    /* background-position-y: center; */
    background-size: 1651px ;

}

.bodycontent {
	margin-left: 230px;
	width: 650px;
}
.bodycontenttit {
	background: linear-gradient(transparent,black,gray);
}
.bodycontent_c {
	background-color: rgba(0,0,0,0.2);
	border-right:2px groove #1e1a18;
	border-left:2px groove #1e1a18;
	border-bottom:2px groove #1e1a18;
}

.table_rank{ 
margin-left: 5px;
width: 175px;
border-style:groove;
border-color:#8f7a60;
border:double;
box-shadow: 0px 0px 5px #8f7a60;
}

div.table_rank{
padding: 5px 33.5px;
margin-left: 5px;
width: 100px;
color: #8f7a60;
text-shadow: 0px 0px 2px #bfba60;
border-style:groove;
border-color:#8f7a60;
border:double;
box-shadow: 0px 0px 5px #8f7a60;
}

#pie {
	position: relative;
	height: 2px;
	width: 940px;
	margin-top: 0px;
	margin-left: 8px;
	background-image:url(img/pie.png);
	background-position: -357px;
	background-size: 1646px 100px;
	background-repeat: no-repeat;
	float: left;
}

.Copyright {
	position: relative;
	font-family: "Copperplate Gothic", bold;
	margin-left: 25%;
	text-align: center;
	text-shadow: 0px 0px 2px red;
	float: left;
	transition: .5s;
}

.Copyright:hover {
	text-align: center;
	color: #000;
	text-shadow: 0px 0px 2px gold;
}

#admin {
	text-shadow: 0px 0px 2px gold;
}
#admin:hover {
	color: #000;
	text-shadow: 0px 0px 4px gold;
}

//-->
</style> 

</head>
<body>
<?php
if ($core['web_on_off'] == "1")
{ ?>



<div class=cabezera>
	<ul>
		<li><a href="">INICIO</a></li>
		<li><a href="">REGISTRO</a></li>
		<li><a href="">RANKING</a></li>
		<li><a href="">WEBSHOP</a></li>
	</ul>
</div>
<div class="cuerpo">
	<div class="menu_izq_1">
		MENU
		<form>
			<table class="input_login">
				<tr>
					<th style="font-family: Secret Service Typewriter">User:</th>
					<td><input type="text" name="user" maxlength="12" class="input_login" /><br></td>
				</tr>
				<tr>
					<th style="font-family: Secret Service Typewriter">Password:</th>
					<td><input type="password" name="pwd" maxlength="12" class="input_login"  /><br></td>
				</tr>
				<tr>
					<td colspan="2"><input type="submit" value="LogIn" class="input_login"/></td>
				</tr>
			</table>

		</form>

		<ul>
			<li><a href="index.php" direct="0">HOME</a></li>
			<li><a href="index.php" direct="0">REGISTER</a></li>
			<li><a href="index.php" direct="0">RANKINGS</a></li>
			<li><a href="index.php" direct="0">WEBSHOP</a></li>
			<li><a href="index.php" direct="0">CONTACT US</a></li>
			<li><a href="index.php" direct="0">FORUM</a></li>
			<li><a href="index.php" direct="0">LOGIN</a></li>
			<li><a href="index.php" direct="0">TERMS OF USE</a></li>
		</ul>

	</div>
	<div class="status_izq">
	Stats
	</div>
	<div class="status_izq_1">
		<div>Status Server:</div>
		<div>
			<span>Server 1</span><br>
			<span>
			<?php echo $status > 0 ? 
			'<span style="text-shadow: 0px 0px 5px green; color: green;">On-Line</span>' 
		  : '<span style="text-shadow: 0px 0px 5px red; color: red;">Off-Line</span>' ?>
			</span><br>
			<span>Drop</span><br>
			<span style="color: #8faa60;">100%</span><br>
			<span>Exp</span><br>
			<span style="color: #8faa60;">100%</span><br>
			<span>Total Users</span><br>
			<span style="color: #8faa60;">
			<?php	
			$memb_guid = "SELECT memb_guid from MEMB_INFO";
			$ms_check_connect_users = mssql_query($memb_guid);
    		$totalusers = mssql_fetch_row($ms_check_connect_users);
    		echo $totalusers[0];
			?></span><br>
			<span>Total Users <br>On-Line</span><br>
			<span style="color: #8faa60;">
			<?php	
			$memb___id = "SELECT count(memb___id) from MEMB_STAT where ConnectStat = '1'";
			$ms_check_connect_users_on = mssql_query($memb___id);
    		$totaluserson = mssql_fetch_row($ms_check_connect_users_on);
    		echo $totaluserson[0];
			?>
			/ 1000</span><br>
			<span>Total Guilds</span><br>
			<span style="color: #8faa60;">
			<?php	
			$g_name = "SELECT count(g_name) from guild";
			$ms_check_guilds = mssql_query($g_name);
    		$total_guilds = mssql_fetch_row($ms_check_guilds);
    		echo $total_guilds[0];
			?>
			</span>
		</div>

		<span><div class="table_rank">Ranking TOP 5</div></span>
		<?php
		$charecter_rank = "Select  top 5Name, clevel, Class, Resets , Grand_Resets from Character where CtlCode < 1 order by grand_resets desc, resets desc, clevel desc";
		$ms_check_rank_resets = mssql_query($charecter_rank);
		$rank_resets0 = mssql_num_rows($ms_check_rank_resets);
		
		echo '<table class="table_rank" ><tr>';
		echo '<td>Character</td>';
		echo '<td>Res</td>';
		echo '<td>Master Reset</td>';
				
				
		echo '</tr>';
				
				for($i=0;$i<5;$i++){
					$rank_resets1 = mssql_fetch_row($ms_check_rank_resets);
			switch ($i) {

					case '0':
						$color_text = "rgba(255,200,0,1)";
						break;
					case '1':
						$color_text = "rgba(255,150,0,1)";
						break;
					case '2':
						$color_text = "rgba(255,100,0,1)";
						break;
					case '3':
						$color_text = "rgba(255,50,0,1)";
						break;
					case '4':
						$color_text = "rgba(255,0,0,1)";
						break;
				}	
			echo '<tr>';
			echo '<td style="text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_resets1[0].'</td>';
			echo '<td style="text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_resets1[3].'</td>';
			echo '<td style="text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_resets1[4].'</td>';
			echo '</tr>';
		}
		?>

		</table>

		<span><div class="table_rank">TOP 5 Guilds</div></span>
		<?php
		$guild_rank = "Select top 5 G_Name, G_Mark ,G_Score from Guild order by G_Score desc";
		$ms_check_guild_rank = mssql_query($guild_rank);
		$rank_guild0 = mssql_num_rows($ms_check_guild_rank);
		
		echo '<table class="table_rank" ><tr>';
		echo '<td>Logo</td>';
		echo '<td>Name</td>';
		echo '<td>Score</td>';
				
				
		echo '</tr>';
				
				for($i=0;$i<5;$i++){
					$rank_guild0 = mssql_fetch_row($ms_check_guild_rank);
			switch ($i) {

					case '0':
						$color_text = "rgba(255,200,0,1)";
						break;
					case '1':
						$color_text = "rgba(255,150,0,1)";
						break;
					case '2':
						$color_text = "rgba(255,100,0,1)";
						break;
					case '3':
						$color_text = "rgba(255,50,0,1)";
						break;
					case '4':
						$color_text = "rgba(255,0,0,1)";
						break;
				}	
			echo '<tr>';
			
			echo '<td  style="font-size: 5px;text-align-last: justify;outline-style: double;text-shadow: 0px 0px 2px '.$color_text.';">';

			/*$rank_guild0 = mssql_fetch_row($ms_check_guild_rank);*/
			$m = bin2hex($rank_guild0[1]);

			
			/*$m = str_replace('a', 'A', $m);*/

			/*echo $m.'<br>';*/
			$num = 0;
		for ($x=0; $x < 64; $x++) { 
			if ($x == 8 || 
				$x == 16 || 
				$x == 24 ||
				$x == 32 ||
				$x == 40 ||
				$x == 48 ||
				$x == 56 ||
				$x == 64) {
				echo '<br>';
			}
			$color = substr($m, $num,1);
			$color1 = hexdec($color);
			switch ($color1) {
				case 0:
					$color = "00000000";
				break;
				case 1:
					$color = "000000";
				break;
				case 2:
					$color = "777777";
				break;
				case 3:
					$color = "ffffff";
				break;
				case 4:
					$color = "ff0000";
				break;
				case 5:
					$color = "ff8000";
				break;
				case 6:
					$color = "ffff00";
				break;
				case 7:
					$color = "449100";
				break;
				case 8:
					$color = "00ff00";
				break;
				case 9:
					$color = "4480ff";
				break;
				case 10:
					$color = "44ffff";
				break;
				case 11:
					$color = "5f44e1";
				break;
				case 12:
					$color = "0000ff";
				break;
				case 13:
					$color = "9d009d";
				break;
				case 14:
					$color = "ff00ff";
				break;
				case 15:
					$color = "ff2fff";
				break;
			}
			echo '<span style=" background-color: #'.$color.';">&nbsp;</span>';
			$num++;

		}



			echo '<td style="text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[0].'</td>';
			echo '<td style="text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[2].'</td>';
			echo '</tr>';
		}
		?>



		</table>
		
		<div>Events:</div>
		<table class="table_rank" style="margin-left: 5px;width: 175px;">
			<tr>
				<td>Event</td>
				<td>Interval Time</td>
				
			</tr>
		</table>
		<table class="table_rank" style="margin-left: 5px;width: 175px;">
			<tr>
				<td>Blood Castle</td>
				<td>1 hr</td>
			</tr>
			<tr>
				<td>Chaos Castle</td>
				<td>1 Hr</td>
			</tr>
			<tr>
				<td>Devil Square</td>
				<td>1 Hr</td>
			</tr>
			<tr>
				<td>Illusion Temple</td>
				<td>15 Min</td>
			</tr>
			<tr>
				<td>Arena</td>
				<td>Ever</td>
			</tr>
			<tr>
				<td>Invasion</td>
				<td>15 Min</td>
			</tr>
			<tr>
				<td colspan="2">Castle Siege</td>
			</tr>
			<tr><td colspan="2">Sun. 00:00 Hrs</td></tr>
			<tr><td colspan="2">Mon. 23:59 Hrs</td></tr>
			<tr><td colspan="2">Tue. 00:00 Hrs</td></tr>
			<tr><td colspan="2">Wed. 00:00 Hrs</td></tr>
			<tr><td colspan="2">Thu. 12:00 Hrs</td></tr>
			<tr><td colspan="2">Thu. 19:00 Hrs</td></tr>
			<tr><td colspan="2">Fri. 20:00 Hrs</td></tr>
			<tr><td colspan="2">Fri. 22:00 Hrs</td></tr>
			<tr><td colspan="2">Sat. 00:00 Hrs</td></tr>
		</table>
		<div class="status_izq_2"></div>
		</div>
</div>


	<div id="contenido">
		<div class="bodycontent"> 
			<div class="bodycontenttit"> 
				<span>Conteni0o</span>
				<span style="float: right;">Fecha: <?=date('D, d/m/Y - h:ia')?></span></span></div>
			<div class="bodycontent_c">
<?php for ($i=0; $i < 100 ; $i++) { ?>
		<span>hola<br></span>
	<?php } ?>
</div>
		</div>
		<div class="bodycontent"> 
			<div class="bodycontenttit"> Hola Niños</div>
			<div class="bodycontent_c">
<span>Como Esta La Cosa</span>
</div>
		</div>
	</div>
	<div id="pie"></div>
	<div class="Copyright">MuBricourt Season 4 MMORPG Copyright &copy; 1997-<?=date('Y');?> <br>
Admin: <span id="admin">Aravigel</span></div>
</div>





<!--
<div>
	<div id=head>
		<div id=menu>
			<ul>
				<li><a href="index.php" direct="0">HOME</a></li>
				<li><a href="index.php" direct="0">REGISTER</a></li>
				<li><a href="index.php" direct="0">RANKINGS</a></li>
				<li><a href="index.php" direct="0">WEBSHOP</a></li>
			</ul>
		</div>
	</div>
	
</div>

<div id=body>
	<div class="menu_izq">
		MENU
	</div>
	<div id="menu_izq_1">
		<form>
			<table class="input_login">
				<tr>
					<th style="font-family: Secret Service Typewriter">Login:</th>
					<td><input type="text" name="user" maxlength="12" class="input_login" /><br></td>
				</tr>
				<tr>
					<th style="font-family: Secret Service Typewriter">Password:</th>
					<td><input type="password" name="pwd" maxlength="12" class="input_login"  /><br></td>
				</tr>
			</table>

		</form>
		<ul>
			<li><a href="index.php" direct="0">HOME</a></li>
			<li><a href="index.php" direct="0">REGISTER</a></li>
			<li><a href="index.php" direct="0">RANKINGS</a></li>
			<li><a href="index.php" direct="0">WEBSHOP</a></li>
			<li><a href="index.php" direct="0">CONTACT US</a></li>
			<li><a href="index.php" direct="0">FORUM</a></li>
			<li><a href="index.php" direct="0">LOGIN</a></li>
			<li><a href="index.php" direct="0">TERMS OF USE</a></li>
		</ul>
	</div>
	<div class="status_izq">
	Stats
	</div>
	<div class="status_izq_1">
		<div>Status Server:</div>
		<div>
			<span>Server 1</span><br>
			<span>On-Line</span><br>
			<span>Drop</span><br>
			<span>100%</span><br>
			<span>Exp</span><br>
			<span>100%</span><br>
			<span>Total Users</span><br>
			<span>123123123</span><br>
			<span>Total Users <br>On-Line</span><br>
			<span>542</span><br>
			<span>Total Guilds</span><br>
			<span>324</span>
		</div>
		<div>Rank:</div>
		<table style="margin-left: 5px;width: 100px;">
			<tr>
				<td>Character</td>
				<td>Resets</td>
			</tr>
			<tr>
				<td>Aravigel</td>
				<td>500</td>
			</tr>
		</table>
		<table style="margin-left: 5px; width: 100px;">
			<tr>
				<td colspan="3">Guilds</td>
			</tr>
			<tr>
				<td>Logo</td>
				<td>Guild</td>
				<td>Score</td>
			</tr>
			<tr>
				<td></td>
				<td>Aravigel</td>
				<td>500</td>
			</tr>
		</table>
		<div>Events:</div>
		<table style="margin-left: 5px;width: 100px;">
			<tr>
				<td>Event</td>
				<td>Time</td>
				
			</tr>
			<tr>
				<td>Blood Castle</td>
				<td>Hrs</td>
			</tr>
			<tr>
				<td>Chaos Castle</td>
				<td>Hrs</td>
			</tr>
			<tr>
				<td>Devil Square</td>
				<td>Hrs</td>
			</tr>
			<tr>
				<td>Illusion Temple</td>
				<td>Hrs</td>
			</tr>
			<tr>
				<td>Arena</td>
				<td>Hrs</td>
			</tr>
			<tr>
				<td>Invasion</td>
				<td>Hrs</td>
			</tr>
			<tr>
				<td>Castle Siege</td>
				<td>Hrs</td>
			</tr>
		</table>
		<div class="status_izq_2"></div>
		</div>
	



	<div id="contenido">Conteni0o
<?php for ($i=0; $i < 20 ; $i++) { ?>
		<span>hola<br></span>
	<?php } ?>


	</div>
	
</div>
<div id="pie"></div>
<div class="Copyright">MuBricourt Season 4 MMORPG Copyright &copy; 1997-<?=date('Y');?> <br>
Admin: <span id="admin">Aravigel</span></div>



<!--<div id=bo0y_bg>bo0y</div>
<div id=bottom_bg>pie</div>-->

	
<?php 
}
else 
{
	echo "<span id=web_site_off><center>La Pagina Web Esta En Mantenimiento</center></span><br><br>";
	echo "<span id=web_site_off_message><center>MuBricourt &copy;, ".date(Y)."</center></span>";
}


?>
</body>
</html>