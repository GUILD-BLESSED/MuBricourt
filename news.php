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
        \"><strong>Error: Acceso Prohibido.</strong></span>");
    }
	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);
check_date_of_news();
$check_notice = mssql_query("select * from news");
$check_notice2 = mssql_num_rows($check_notice);



function check_date_of_news(){
	$check_date_of_news = mssql_query("select notice_end_date from news");
	$check_date_of_news1 = mssql_num_rows($check_date_of_news);
	$date_to_delete = date("d/m/Y");


	for ($i=0; $i < $check_date_of_news1; $i++) { 	
	$check_date_of_news2 = mssql_fetch_row($check_date_of_news);

	if ($date_to_delete == $check_date_of_news2[$i]) {
		$delete_news = mssql_query("delete from news where notice_end_date = '$date_to_delete'");

	}

}

}
?>
<style>
	.table_news{
		color: #8f7a60;
		background: linear-gradient(#0000007F,black);
		border-style: groove;
		text-decoration: none;
		text-shadow: 0px 0px 2px rgba(255,255,100,1);
		box-shadow: 0px 0px 15px rgba(255,0,0);
		/*border-image: url("diamonds.png") 29 stretch;*/
		border-image-source: url(img/border.png);
		border-image-slice: 15;
    	border-image-width: 15px;
    	border-image-outset: 1;
    	border-image-repeat: stretch;
	}
	.table_news_auth{
		color: #8f7a60;
		background: linear-gradient(#0000007F,black);
		border-style: groove;
		text-decoration: none;	
		text-align: right;
		text-shadow: 0px 0px 2px rgba(255,255,100,1);
		box-shadow: 0px 0px 15px rgba(255,0,0);
		/*border-image: url("diamonds.png") 29 stretch;*/
		border-image-source: url(img/border.png);
		border-image-slice: 15;
    	border-image-width: 15px;
    	border-image-outset: 1;
    	border-image-repeat: stretch;
	}
	.table_content_1{
	width: 95%;
	height: 47px;
	background: -webkit-linear-gradient(left,black,transparent);
	background: -moz-linear-gradient(left,black,transparent);
	background:  linear-gradient(90deg, black, transparent); 
	border-style: groove;
	border-color:#8f7a60;
	border:double;
	box-shadow: 0px 0px 20px 10px #8f7a60;
}
.table_content_2{
	width:95%; 
	height:fit-content;
	background: -webkit-linear-gradient(top,black,transparent);
	background: -moz-linear-gradient(top,black,transparent);
	background:  linear-gradient(top, black, transparent); 
	border-style: groove;
	border-color:#8f7a60;
	border:double;
	box-shadow: 0px 0px 20px 10px #8f7a60;
}
.news_img{
	background-image: url(./img/notice_img.gif);
	background-repeat: no-repeat; 
	background-position-x: -0px;
	background-position-y: -3px;
	padding: 3px 13px;
}
.news_img:hover{
	background-image: url(./img/notice_img2.gif);
	background-repeat: no-repeat; 
	background-position-x: -0px;
	background-position-y: -3px;
	padding: 3px 13px;
}
</style>
<?php
for ($i=0; $i < $check_notice2 ; ++$i) { 
$check_notice1 = mssql_fetch_row($check_notice);
if ($check_notice1[8] == 1){

?>
<table  width="90%" height="100%">
	<tr>
		<td class="table_content_1" height="30">
		<span class="news_img"></span>
		<span>&nbsp;<?=$check_notice1[3]?></span>
		</td>
		<td class="table_content_2" height="30">
		<span>Fecha: <?=$check_notice1[5]?></span>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="table_content_1" height="100%">
		<span><?=$check_notice1[7]?></span>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="table_content_2" height="30">
		<span style="text-align: right;">Autor: <?=$check_notice1[4]?></span>
		</td>
	</tr>
</table>
<br>
<br>
<?php
}
}
?>

