<?php
define(SESSION_NAME, "administrador");
# paginas de hosting gratis
#Geocities
#Starmedia
#NBCI
ob_start();
session_name(SESSION_NAME);
session_register(SESSION_NAME);
session_start(SESSION_NAME);

header('Content-Type: text/html; charset=UTF-8');
if ($_REQUEST['logout'] == 'logout') {
	unset($_SESSION['user']);
    unset($_SESSION['contra']);
    unset($_SESSION['pagina']);
    echo $_SESSION['user'];
    echo $_SESSION['contra'];
    echo $_SESSION['pagina'];
    session_unregister('user');
    session_destroy();
	}	
function Conect_DB()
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
mssql_close($link); //cierra la conexion
define("MSSQL_Security_Log", true);
/*function MSSQL_Log($SQL_Log, $Command)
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
    }*/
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
                Error #2: Error al ejecutar Query : <strong>\"{$CTM_MSSQL}\"</strong></span>");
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


$usuario = stripslashes($_REQUEST['user']);
$password = stripslashes($_REQUEST['password']);
$page = stripslashes($_REQUEST['page']);
?>
<form action="?logout=logout" method="post">
<input type="submit" value="CERRAR SESION EN <?=strtoupper($_SESSION['pagina'])?>">
</form>
<?

if ($_SESSION['user'] == '' || $_SESSION['contra'] == '' || $_SESSION['pagina'] =='') {
?>
<center>

<input type="text" name="user" placeholder="usuario" form="destino"><br>
<input type="password" name="password" placeholder="Contracena" form="destino"><br>
<input type="radio" name="page" value="webshop" form="destino"> Webshop Maker <br>
<input type="radio" name="page" value="news" form="destino"> News Maker <br>
<input type="radio" name="page" value="rifa" form="destino"> Rifas Maker <br>

<form method="post" action="login_admin.php" id="destino">
	<input type="submit" value="IR">
</form>

</center>
<?

}

if ($usuario != '' && $password != '') {
	$check_user = Query("select User_ID , PWD from Admin_CP where User_ID = '$usuario' and PWD = '$password'");
	$user = NumRow($check_user);
	if ($user > 0) {
        $_SESSION['user'] = $usuario;
        $_SESSION['contra'] = $password;
        $_SESSION['pagina'] = $page;
	switch ($page) {
		case 'webshop':
			require_once('webshopmaker.php');
			break;
		case 'news':
			require_once('newsmaker.php');
			break;
		case 'rifa':
			require_once('rifasmaker.php');
			break;
		
		
	}
	}
}

if ($_SESSION['usuario'] != '' && $_SESSION['contracena'] != '' && $_SESSION['pagina']  != '') {
	switch ($_SESSION['pagina']) {
		case 'webshop':
			require_once('webshopmaker.php');
			break;
		case 'news':
			require_once('newsmaker.php');
			break;
		case 'rifa':
			require_once('rifasmaker.php');
			break;
		
		
	}
	}


?>
