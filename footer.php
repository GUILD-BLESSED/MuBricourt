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
function footer()
{
          $ip = '127.0.0.1';
          $port[1] = 55900;
          $port[2] = 55901;
    if ($fp=@fsockopen($ip,$port[1],$ERROR_NO,$ERROR_STR,(float)0.5)) 
    { 
    $status[1] = 1;//'<font color="#00ff00"><b>Online</b></font>';
    fclose($fp); 
    }
else 
    { 
    $status[1] = 0;//'<font color="#e4151d"><b>Offline</b></font>';
    } 
	
if ($fp=@fsockopen($ip,$port[2],$ERROR_NO,$ERROR_STR,(float)0.5)) 
    { 
    $status[2] = 1;//'<font color="#00ff00"><b>Online</b></font>';
    fclose($fp); 
    }
else 
    { 
    $status[2] = 0;//'<font color="#e4151d"><b>Offline</b></font>';
    } 

	?>

</td>
					</tr>
				</table>
				<?php 
		if (!isset($_SESSION['usuario'])) {
		
		
		?>
			<table class="table_menu_izq" >
				<tr>
					<td>
						<div class="menu_izq_1">
		MENU
		<?php 
if ($_REQUEST['page'] != 'login') {

?>
		<form action="?user_cp=check_user" method="post">
			<table class="input_login" >
				<tr>
					<th style="font-family: Secret Service Typewriter"><?= user;?>:</th>
					<td><input type="text" id="userid" name="userid" maxlength="12" class="input_login" /><br></td>
				</tr>
				<tr>
					<th style="font-family: Secret Service Typewriter"><?= pwd;?>:</th>
					<td><input type="password" id="pwd" name="pwd" maxlength="12" class="input_login"  /><br></td>
				</tr>
				<tr>
					<td colspan="2"><input type="submit" value="<?= login;?>" class="input_login"/></td>
				</tr>
			</table>

		</form>
		<?php
}
		?>


		<ul>
			<li><a href="?page=home" direct="0"><?= home;?></a></li>
			<li><a href="?page=register" direct="0"><?= reg;?></a></li>
			<li><a href="?page=downloads" direct="0"><?= download;?></a></li>
			<li><a href="?page=webshop" direct="0"><?= webshop;?></a></li>
			<li><a href="?page=contact" direct="0"><?= contact;?></a></li>
			<li><a href="?page=forum" direct="0"><?= forum;?></a></li>
			<li><a href="?page=login" direct="0"><?= login;?></a></li>
			<li><a href="?page=terms" direct="0"><?= terms;?></a></li>
		</ul>


	</div>



					</td>
				</tr>
			</table>
			<?php
		} ?>
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td class="table_status_izq_1">
						<div style="text-align: center; margin-top: -45px;"><?= status;?></div></td>
				</tr>
				<tr>
					<td class="table_status_izq_2" c>
						<table cellspacing="0" cellpadding="0"  class="table_rank">
							<tr>
								<?
								if ($status[1] == 1) {
									?>
									<td colspan="3" title="On-Line">
									<?
								}elseif ($status[1] == 0) {
									?>
									<td colspan="3" title="Off-Line">
									<?
								}
								 ?>
								
									
									<span>
			<?php echo $status[1] > 0 ? 
			'<span style="text-shadow: 0px 0px 2px green; color: black;" >'.server.' 1</span>' 
		  : '<span style="text-shadow: 0px 0px 2px red; color: black;" >'.server.' 1</span>' ?>
			</span>
								</td>
								
							</tr>
							<tr>
								<?
								if ($status[2] == 1) {
									?>
									<td colspan="3" title="On-Line">
									<?
								}elseif ($status[2] == 0) {
									?>
									<td colspan="3" title="Off-Line">
									<?
								}
								 ?>
								
									
									<span>
			<?php echo $status[2] > 0 ? 
			'<span style="text-shadow: 0px 0px 2px green; color: black;" >'.server.' 2</span>' 
		  : '<span style="text-shadow: 0px 0px 2px red; color: black;" >'.server.' 2</span>' ?>
			</span><br>

								</td>
							</tr>
							<tr>
								<td>
									<span>Drop</span>
								</td>
								<td colspan="3">
									<span style="color: #8faa60;">100%</span><br>
								</td>
							</tr>
							<tr>
								<td>
									<span>Exp</span>
								</td>
								<td colspan="3">
									<span style="color: #8faa60;">100%</span><br>
								</td>
							</tr>
							<tr>
								<td>
									<span><?= users;?>:</span>
								</td>
								<td colspan="3">
									<span style="color: #8faa60;">
										<?php	
			$memb_guid = "SELECT memb_guid from MEMB_INFO";
			$ms_check_connect_users = mssql_query($memb_guid);
    		$totalusers = mssql_fetch_row($ms_check_connect_users);
    		echo $totalusers[0];
			?></span>
								</td>
							</tr>
							<tr>
								<td >
									<span><?= usersonline;?>:</span>
								</td>
								<td colspan="3">

									<span style="color: #8faa60;">
			<?php	
			$memb___id = "SELECT count(memb___id) from MEMB_STAT where ConnectStat = '1'";
			$ms_check_connect_users_on = mssql_query($memb___id);
    		$totaluserson = mssql_fetch_row($ms_check_connect_users_on);
    		/*echo $totaluserson[0];*/
    		$percent = ($totaluserson[0] * 100 / 2000);
    		
			?>
			<!-- / 2000 --></span>

			<meter min="0" max="2000" title="<?=$totaluserson[0];?> / 2000 = <?=round($percent);?>%" value="<?=$totaluserson[0];?>" low="0" high="1500" optimum="800"></meter>

								</td>
							</tr>
							<tr>
								<td>
									<span><?= guilds;?></span>
								</td>
								<td colspan="3">
									<span style="color: #8faa60;">
			<?php	
			$g_name = "SELECT count(g_name) from guild";
			$ms_check_guilds = mssql_query($g_name);
    		$total_guilds = mssql_fetch_row($ms_check_guilds);
    		echo $total_guilds[0];
			?>
			</span>
								</td>
							</tr>
							<tr>
								<td colspan="3" align="center">
									<span><div class="table_rank" >Ranking TOP 5</div></span>
								</td>
							</tr>
							<tr>
								<td colspan="9">
	<?php
		$charecter_rank = "Select  top 5 Name, clevel, Class, ResetCount , MasterResetCount from Character where CtlCode < 1 order by MasterResetCount desc, ResetCount desc, clevel desc";
		$ms_check_rank_resets = mssql_query($charecter_rank);
		$rank_resets0 = mssql_num_rows($ms_check_rank_resets);
		?>
		<table width="100%"> <!-- class="table_rank">-->
			<tr>
				<td><?= character;?></td>
				<td>Resets</td>
				<td>Master Reset</td>
			</tr>
		</table>
		<?php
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
			/*echo '<td style="text-shadow: 0px 0px 2px '.$color_text.';">''</td>';*/
			echo '</tr>';
		}
		?>

								</td>
							</tr>
							<tr>
								<td colspan="3" align="center">
									<span><div class="table_rank">TOP 5 <?= guilds;?></div></span>
								</td>
							</tr>
							<tr>
								<td colspan="3">
									<?php
		$guild_rank = "Select top 5 G_Name, G_Mark ,G_Score from Guild order by G_Score desc";
		$ms_check_guild_rank = mssql_query($guild_rank);
		$rank_guild0 = mssql_num_rows($ms_check_guild_rank);
		?>
								<table class="table_rank">
									<tr>
										<td><?= logo;?></td>
										<td><?= name;?></td>
										<td><?= score;?></td>
									</tr>
								<?php	for($i=0;$i<5;$i++){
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
								</td>
							</tr>
							<tr >
								<td  colspan="3">
									<div class="table_rank"><?= events;?>:</div>
								</td>
							</tr>
							<tr class="table_rank">
								<td>	
									<div ><?= event;?></div>
								</td>
								<td colspan="3">
									<div><?= interval;?></div>
								</td>
							</tr>
							<tr class="table_rank">
				<td>Blood Castle</td>
				<td colspan="3" title="
1:30 AM
2:30 AM
3:30 AM
...
12:30 PM
1:30 PM
2:30 PM
...
				">1 Hr</td>
			</tr>
			<tr class="table_rank">
				<td>Chaos Castle</td>
				<td colspan="3" title="
1:10 AM
2:10 AM
3:10 AM
...
12:10 PM
1:10 PM
2:10 PM
...
				">1 Hr</td>
			</tr>
			<tr class="table_rank">
				<td>Devil Square</td>
				<td colspan="3" title="
1:50 AM
2:50 AM
3:50 AM
...
12:50 PM
1:50 PM
2:50 PM
...
				">1 Hr</td>
			</tr>
			<tr class="table_rank">
				<td>Illusion Temple</td>
				<td colspan="3" title="
1:20 AM
2:20 AM
3:20 AM
...
12:20 PM
1:20 PM
2:20 PM
...
				">1 Hr</td>
			</tr>
			<tr class="table_rank">
				<td>Arena</td>
				<td colspan="3">
				<span style="color: rgba(255,100,100,255);text-shadow: 0px 0px 3px rgba(255,100,100,255);" title="
1:10 AM
2:10 AM
3:10 AM
...
12:10 PM
1:10 PM
2:10 PM
...
				">SURVIVOR 1 Hr</span><br>
				<span style="color: rgba(255,100,255,255);text-shadow: 0px 0px 3px rgba(255,100,255,255);">MGxMG: 17:00 Hrs</span><br>
				<span style="color: rgba(100,100,255,255);text-shadow: 0px 0px 3px rgba(100,100,255,255);">DWxDW: 17:20 Hrs</span><br>
				<span style="color: rgba(255,0,0,255);text-shadow: 0px 0px 3px rgba(255,0,0,255);">DKxDK: 17:40 Hrs</span><br>
				<span style="color: rgba(255,255,0,255);text-shadow: 0px 0px 3px rgba(255,255,0,255);">DLxDL: 18:20 Hrs</span><br>
				<span style="color: rgba(255,255,150,255);text-shadow: 0px 0px 3px rgba(255,255,150,255);">ELFxELF: 18:40 Hrs</span><br>
				<span style="color: rgba(255,0,255,255);text-shadow: 0px 0px 3px rgba(255,0,255,255);">SUMxSUM: 19:00 Hrs</span><br></td>
			</tr>
			<tr class="table_rank">
				<td>Invasion</td>
				<td colspan="3">5 Min</td>
			</tr>
			<tr class="table_rank">
				<td>Castle Deep</td>
				<td colspan="3">
					4:00 Hrs<br>
					12:00 Hrs<br>
					20:00 Hrs<br>
				</td>
			</tr>
			<tr class="table_rank">
				<td colspan="3">Castle Siege</td>
			</tr>
			<tr class="table_rank"><td colspan="3">Dom. 00:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Lun. 23:59 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Mar. 00:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Mie. 00:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Jue. 12:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Jue. 19:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Vie. 20:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Vie. 22:00 Hrs</td></tr>
			<tr class="table_rank"><td colspan="3">Sab. 00:00 Hrs</td></tr>

			
			

						</table>
						
					</td>
				</tr>
				<tr>
					<td class="table_status_izq_3"></td>
				</tr>
			</table>
			</td>
		</tr>
	</table>
	<table class="table_footer">
		<tr>
			<td style="text-align: center;">
				
				<hr width="90%">
				<table align="CENTER" width="100%" style="text-align: center;">
					<tr>
						<td><a href="?page=home" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= home;?></a></td>
						<td><a href="?page=news" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= news;?></a></td>
						<td><a href="?user_cp=chat" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= chat;?></a></td>
					</tr>
					<tr>
						<?php 
						if ($_REQUEST['page']) { ?>
						<td><a href="?page=ranking" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; ">RANKING</a></td>
						<?php
						}
						?>
						<?php 
						if ($_REQUEST['user_cp']) { ?>
						<td><a href="?user_cp=ranking" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; ">RANKING</a></td>
						<?php
						}
						?>
						<td><a href="?page=register" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= reg;?></a></td>
						<td><a href="?page=login" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= login;?></a></td>
					</tr>
					<tr>
						<td><a href="?page=forum" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= forum;?></a></td>
						<td><a href="?page=contact" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= contact;?></a></td>
						<td><a href="?page=terms" direct="1" style="
						text-decoration: none;
						border-style: groove;
						border-color:#8f7a60;
						color:#8f7a60;
						border:double;
						box-shadow: 0px 0px 5px #8f7a60; "><?= terms;?></a></td>
					</tr>
				</table>
				
				<br><br>
				<span class="Copyright"><?= copyright1;?> <span class="admin"><?= admin1;?></span> & <span class="admin"><?= admin2;?></span></span>
				<!-- <span class="admin">Angel Bricourt</span> -->
				<style type="text/css">
					.Copyright_copy{
						font-family: "Copperplate Gothic";
					}
				</style>
				<br>
				<span class="Copyright">MuBricourt <?=date('Y')?>, <span class="Copyright_copy">&copy;</span> Copyright 1997-<?=date('Y')?>, <?= copyright2;?>.</span>
				<br><br>
				<span class="Copyright"><?= admin3;?>:</span><span class="admin"> <?= admin1;?></span>
			</td>
		</tr>
		
	</table>
	<table width="100%" style="margin: auto; float: right;">
		<tr>
			<td >
				<form action="<?=$pagina;?>" method="post">
					<input type="hidden" value="esp" name="lang">
					<input class="langesp" type="submit" value="Espa&ntilde;ol">
				</form>
				<form action="<?=$pagina;?>" method="post">
					<input type="hidden" value="eng" name="lang">
					<input class="langeng" type="submit" value="English">
				</form>
				
			</td>
		</tr>
	</table>
	

</body>
</html>
<?php
}
?>