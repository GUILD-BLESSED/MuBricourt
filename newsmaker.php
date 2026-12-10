<?php 
switch($_REQUEST['news_page'])
	{
		case '':
			write_notice();
			break;
		case 'new_notice':
			new_notice();
			break;
		case 'delete':
			delete_notice();
			break;
		case 'update':
			update();
			break;
		case 'update_notice':
			update_notice();
			break;
	}

$userid = stripslashes($_REQUEST['userid']);
$pwd = stripslashes($_REQUEST['password']);
$title_news = stripslashes($_REQUEST['title_news']);
$author_news = stripslashes($_REQUEST['author_news']);
$init_date = stripslashes($_REQUEST['init_date']);
$end_date = stripslashes($_REQUEST['end_date']);
$notice = stripslashes($_REQUEST['notice']);
$notice_status = stripslashes($_REQUEST['notice_status']);

/*echo $userid.'<br>';
echo $pwd.'<br>';
echo $title_news.'<br>';
echo $author_news.'<br>';
echo $init_date.'<br>';
echo $end_date.'<br>';
echo $notice.'<br>';
echo $notice_status.'<br>';
*/

function write_notice()
{
}

function check_dates()
{
	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);

 	$todayd = date('d');
 	$todaym = date('m');
 	$todayy = date('Y');
 	$today = $todayd.'/'.$todaym.'/'.$todayy;
 	$check_date = mssql_query("select notice_end_date from news");
 	$expite_date = mssql_num_rows($check_date);
 	for ($i=0; $i < $expite_date ; $i++) { 
 		$expite_date = mssql_fetch_row($check_date);
 	if ($today == $expite_date[$i]) {
 		$delete_notice = mssql_query("delete news where notice_end_date='$expite_date[$i]'");
 	}
 	}
 	


}

function new_notice()
{
//echo 'New Notice';
	$userid = stripslashes($_REQUEST['userid']);
	$pwd = stripslashes($_REQUEST['password']);
	$title_news = stripslashes($_REQUEST['title_news']);
	$author_news = stripslashes($_REQUEST['author_news']);
	$init_date = stripslashes($_REQUEST['init_date']);
	$end_date = stripslashes($_REQUEST['end_date']);
	$notice = stripslashes($_REQUEST['notice']);
	$notice_status = stripslashes($_REQUEST['notice_status']);
	if ($notice_status == 'Active') {
		$notice_status = 1;
	}else{
		$notice_status = 0;
	}

	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);
$id = rand(10000000,99999999);

$check_notice = mssql_query("select notice_id from news where notice_id=$id");
$check_notice1 = mssql_num_rows($check_notice);
if ($check_notice1 == 1){
$check_notice1 += 1;
}else {
	
	$check_notice1 = $id;
}

$check_notice = "INSERT INTO News (
notice_id, notice_user, notice_pwd, notice_title,
notice_author, notice_start_date, notice_end_date,
notice_text, notice_active
) VALUES (
'$check_notice1','$userid','$pwd','$title_news',
'$author_news','$init_date','$end_date','$notice','$notice_status')";
$msresults= mssql_query($check_notice);
header('Location: ?news_page=');
}

function delete_notice()
{
	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);


	$id_notice = stripslashes($_REQUEST['id_noti']);
	$check_delete_notice = mssql_query("delete news where notice_id='$id_notice'");
	header('Location: ?news_page=');
}

function update_notice()
{
	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);



	$id_noti = stripslashes($_REQUEST['id_noti']);
	$notice_status = stripslashes($_REQUEST['notice_status']);
	$title_news = stripslashes($_REQUEST['title_news']);
	$notice = stripslashes($_REQUEST['notice']);
	$author_news = stripslashes($_REQUEST['author_news']);
	/*echo $notice_status.'<br>';
	echo $title_news.'<br>';
	echo $notice.'<br>';
	echo $author_news.'<br>';*/
	if ($notice_status == 'Active') {
		$notice_status = 1;
	}
	else{
		$notice_status = 0;
	}


	


 	$msquery1 = mssql_query("update news set notice_active = '$notice_status' where notice_id = '$id_noti'");	
 	$msquery2 = mssql_query("update news set notice_title = '$title_news' where notice_id = '$id_noti'");
 	$msquery3 = mssql_query("update news set notice_text = '$notice' where notice_id = '$id_noti'");
 	$msquery4 = mssql_query("update news set notice_author = '$author_news' where notice_id = '$id_noti'");
 	 
 	/*$ms_query = mssql_query($msquery1);
 	$ms_query = mssql_query($msquery2);
 	$ms_query = mssql_query($msquery3);
 	$ms_query = mssql_query($msquery4);*/
echo '<span style="box-shadow: 0px 0px 2px blue; display:block;text-align:center;">Update Sucess</span>';
echo '<a href="?news_page=" style="text-decoration:none;box-shadow: 0px 0px 2px blue; text-align:center;display:block;">Continue</a>';
exit();
 	//header('Location: ?news_page=');

 	
}

function update()
{

	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);

 	$id_notice = stripslashes($_REQUEST['id_noti']);
 	$check_notice = mssql_query("select * from news where notice_id='$id_notice'");
 	$update_notice = mssql_fetch_row($check_notice);
 	
 	?>
 	
<table  width="100%" height="100%">
	<form action="?news_page=update_notice" method="post">
	<tr>
		<td class="table_news" height="30">
		<span>Notice ID: <?=$update_notice[0]?></span>
		</td>
		<td class="table_news" height="30">
		<span>
			
				<input type="hidden" name="id_noti" value="<?=$update_notice[0];?>"/>
				<select name="notice_status">
					<option name="notice_status" value="Active">Active</option>
					<option name="notice_status" value="Inactive">Inactive</option>
				</select>
				
			
		</span>
		</td>
	</tr>
	<tr>
		<td class="table_news" height="30">
		<span>Titulo: <input type="text" name="title_news" placeholder="Title" value="<?=$update_notice[3]?>" maxlength="300" required/></span>
		</td>
		<td class="table_news" height="30">
		<span>Fecha: <?=$update_notice[5]?></span>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="table_news" height="100%">
		<span>

			<textarea name="notice" 
			rows="20" COLS="100" placeholder="<?=$update_notice[7]?>" 
			width="200" required><?=$update_notice[7]?></textarea>
			</span>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="table_news_auth" height="30">
		<span style="text-align: right;">Author: <input type="text" name="author_news" placeholder="Author " value="<?=$update_notice[4]?>" maxlength="30" required/></span>
		</td>
	</tr>
<input type="submit" value="Update"/>
</form>
</table>
<br>
<br>
 	<?php
 	

}

function show_notice()
{
	echo 'Notices Posts';
	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);

$check_notice = mssql_query("select * from news");
$check_notice2 = mssql_num_rows($check_notice);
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
</style>
<?php

for ($i=0; $i < $check_notice2 ; ++$i) { 
$check_notice1 = mssql_fetch_row($check_notice);
if ($check_notice1[8] >= 0){
if ($check_notice1[8] == 0) {
	$status = 'Inactive';
}else {
	$status = 'Active';
}
?>
<table  width="100%" height="100%">
	<tr>
		<td class="table_news" height="30">
		<span>Notice ID: <?=$check_notice1[0]?> - Status: <?=$status?></span>
		</td>
		<td class="table_news" height="30">
		<span>
			<form action="?news_page=delete" method="post">
				<input type="hidden" name="id_noti" value="<?=$check_notice1[0];?>"/>
				<input type="submit" value="Delete"/>
			</form>
		</span>
		<span>
			<form action="?news_page=update" method="post">
				<input type="hidden" name="id_noti" value="<?=$check_notice1[0];?>"/>
				<input type="submit" value="Update"/>
			</form>
		</span>
		</td>
	</tr>
	<tr>
		<td class="table_news" height="30">
		<span>Titulo: <?=$check_notice1[3]?></span>
		</td>
		<td class="table_news" height="30">
		<span>Fecha: <?=$check_notice1[5]?></span>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="table_news" height="100%">
		<span><?=$check_notice1[7]?></span>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="table_news_auth" height="30">
		<span style="text-align: right;">Author: <?=$check_notice1[4]?></span>
		</td>
	</tr>
</table>
<br>
<br>
<?php
}
}
}

function Connect_DB_News()
{
	$ip = 'localhost';
	$userdb = 'aravigel';
	$pwdb = 'rti6uewb';
	$db = 'MuOnline';
	$port = '44405';
	$connect_check[0] = mssql_connect("localhost","aravigel","rti6uewb");
 	$connect_check[1] = mssql_select_db("MuOnline",$connect_check[0]);
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>News Maker - By Angel Bricourt</title>
</head>
<body>
	<?=Connect_DB_News();?>
	<?=check_dates();?>
	<center>
		<form action="?news_page=new_notice" method="post">
			<input type="submit" name="submit" value="Post"/>
			<input type="reset" name="reset" value="Clear"/>
			<br>
			<br>
			<span>Notice Status</span>
			<select name="notice_status">
				<option name="notice_status" value="Active">Active</option>
				<option name="notice_status" value="Inactive">Inactive</option>
			</select>
			<br>
			<input type="text" name="userid" autofocus placeholder="VIP User ID or Admin ID" maxlength="12" required />
			<br>
			<input type="password" name="password" autofocus placeholder="Password" maxlength="12" required />
			<br>
			<input type="text" name="title_news" placeholder="News Title" maxlength="300" required/>
			<br>
			<input type="text" name="author_news" placeholder="Author Notice" maxlength="20" required/>
			<br>
			<span>Start Date Of Notice (e: dd/mm/yyyy)</span>
			<input type="text" name="init_date" maxlength="10" required/>
			<br>
			<span>End Date Of Notice (e: dd/mm/yyyy)</span>
			<input type="text" name="end_date" maxlength="10" required/>
			<br>
			<textarea name="notice" rows="20" COLS="100" placeholder="Notice" width="200" required></textarea>
			<br>
			<input type="submit" name="submit" value="Post"/>
			<input type="reset" name="reset" value="Clear"/>
		</form>
	</center>
	<hr>
	<?php
	show_notice();
	?>
</body>
</html>