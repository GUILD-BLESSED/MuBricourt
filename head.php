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
function head()
{

?>
	<table class="table_head" >
		<tr>
			<td>
				<?
	$pagina = basename($_SERVER['REQUEST_URI']);
	$lang = stripslashes($_REQUEST['lang']);
	
	if ($_SESSION['lang'] == '') {
		$_SESSION['lang'] = 'esp';
	}
	if ($lang == '') {
		$lang = $_SESSION['lang'];
	}
	if ($lang == 'esp' || $lang == 'eng') {
		$_SESSION['lang'] = $lang;
		if ($_SESSION['lang'] == 'esp') {
			include 'resource/lang_es.php';
		}
		if ($_SESSION['lang'] == 'eng') {
			include 'resource/lang_en.php';
		}
		
	}
	

	?>
	<style type="text/css">
		
		
		.page_name{
		
			width: 515px;
			height: 110px;
			position: absolute;
			margin-left: 178px;
    		margin-top: -20px;
    		background-image: url('img/page_name.png'); 
    		animation-duration: 5s;
    		animation-timing-function: cubic-bezier(0.44, 0.4, 1, 1);
    		animation-delay: 5s;
    		animation-iteration-count: infinite;
    		animation-direction: alternate;
    		animation-fill-mode: forwards;
    		animation-play-state: running;
    		animation-name: change-color;
		}
		@keyframes change-color{
			to {
				/*mix-blend-mode: lighten;*/
				background-image: url('img/trans.png');
			}
		}

		.snow{
			position: absolute;
			background-image: url('img/back_box_top.gif');
			width: 900px;
   		 	height: 290px;
    		margin-top: -50px;
    		background-size: contain;
	    	mix-blend-mode: multiply;
	    	animation-duration: 2s;
    		animation-timing-function: cubic-bezier(0.44, 0.4, 1, 1);
    		animation-delay: 3s;
    		animation-iteration-count: 5;
    		animation-direction: alternate;
    		animation-fill-mode: forwards;
    		animation-play-state: running;
    		animation-name: move-snow;
		}
		@keyframes move-snow{
			to{
				background-image: url('img/trans.png');
			}
		}
	</style>
	 
	<!-- <img class="snow" src="img/trans.png"> -->
	<img class="page_name" src="img/trans.png">
	<form action="<?=$pagina;?>" method="post">
		<input type="hidden" value="esp" name="lang">
		<input class="langesp" type="submit" value="Espa&ntilde;ol">
	</form>
	<form action="<?=$pagina;?>" method="post">
		<input type="hidden" value="eng" name="lang">
		<input class="langeng" type="submit" value="English">
	</form>
				<style type="text/css">
					.cabezera {
	width:fit-content;
	height:40px;
	margin-left: 150px;
    margin-top: 165px;
	background-repeat: no-repeat;
	background-color: transparent;
	transform: scale3d(1.0,1.0,1.5);
	z-index:2;
	}

	.cabezera li {
	float:left;
	list-style: none;
	background-image: url('img/button_back_center.png');
	background-repeat-y: no-repeat;
	transform: scale3d(1.0,1.0,1.5);
	}


	.cabezera ul li a {
	display:block;
	font-family: 'Secret Service Typewriter';
	font-size:15px;
	color:#8f7a60;
	text-shadow: 0px 0px 5px rgba(255,255,0,0.2);
	padding:11px 30px;
	border-right:1px solid #1e1a18;
	border-left:0px solid #302a26;
	text-decoration: none;
	transform: scale3d(1.0,1.0,1.5);
	transition: .5s;

	
	/*margin-top: 140px;*/
	}

	.button_back_left{
	position: absolute;
	text-shadow: 0px 0px 5px rgba(255,255,0,0.2);
	transition: .5s;
	width: 9px;
	height: 40px;
	background-image: url('img/button_back_left.png');
	background-position: 0px;
	background-repeat: no-repeat;
	margin-left: 31px;
	/*margin-top: 140px;*/
	}
	.button_back_right{
	position: absolute;
	text-shadow: 0px 0px 5px rgba(255,255,0,0.2);
	transition: .5s;
	width: 9px;
	height: 40px;
	background-image: url('img/button_back_right.png');
	background-position: 0px;
	background-repeat: no-repeat;
	<? if ($_SESSION['lang'] == 'esp'){		;?>
	margin-left: 516px;
	<? } ?>
	<? if ($_SESSION['lang'] == 'eng'){		;?>
	margin-left: 510px;
	<? } ?>
	transform: scale3d(1.0,1.0,1.5);
	/*margin-top: 140px;*/
	}

	.cabezera li a:hover {
	color:#d4a262;
	background-color:rgba(255,100,0,0.2);
	text-decoration: none;
	transform: scale3d(1.0,1.0,1.5);
	transition: .5s;
	}	
	
				</style>
				<?php 
				if ($_REQUEST['page']) {
				?>
				<style type="text/css">
						
				</style>
				<div class=cabezera>
					<div class="button_back_left"></div>
					<ul>
						<form action="?page=<?php echo $alm->id > 0 ? 'actualizar' : 'registrar'; ?>" method="post">
						<li><a href="?page=home"><?= home;?></a></li>
						<li><a href="?page=register"><?= reg;?></a></li>
						<li><a href="?page=ranking">RANKING</a></li>
						<li><a href="?page=webshop"><?= webshop;?></a></li>
					</form>
					</ul>
					<div class="button_back_right"></div>
				</div>
				<?php
				}
				?>
				<?php 
				if ($_REQUEST['user_cp']) {
				?>
				<div class=cabezera>
					<div class="button_back_left"></div>
					<ul>
						<form action="?page=<?php echo $alm->id > 0 ? 'actualizar' : 'registrar'; ?>" method="post">
						<li><a href="?page=home"><?= home;?></a></li>
						<li><a href="?page=register"><?= reg;?></a></li>
						<li><a href="?user_cp=ranking">RANKING</a></li>
						<li><a href="?user_cp=webshop"><?= webshop;?></a></li>
					</form>
					</ul>
					<div class="button_back_right"></div>
				</div>
				<?php
				}
				?>
			</td>
		</tr>
	</table>
	<table class="table_body">
		<tr>
			<td>
				<table  align="right" width="700px"> <!-- TABLA DE CONTENIDO DEL CUERPO -->
					<tr>
						<td>
<?php
}
?>