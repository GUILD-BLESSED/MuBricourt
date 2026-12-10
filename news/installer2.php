<?php

/******************
fusion news
by the fusion team

version 3.6

fusionphp.net

     Copyright © 2003 FusionPHP.net

     This program is free software; you can redistribute it and/or
     modify it under the terms of the GNU General Public License as
     published by the Free Software Foundation; either version 2 of
     the License, or (at your option) any later version.

     This program is distributed in the hope that it will be useful,
     but WITHOUT ANY WARRANTY; without even the implied warranty of
     MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
     GNU General Public License for more details.

     You should have received a copy of the GNU General Public License
     along with this program; if not, write to the Free Software
     Foundation, Inc., 59 Temple Place, Suite 330, Boston,
     MA 02111-1307 USA

     ALSO

     You cannot sell part, or the whole, of it's code.
     You cannot claim part or the whole of it's code to be yours.
     The copyright notice in the admin panel must stay instact.
     Further more Fusion News starting from 3.6 is now released
     under de GNU GPL license, please read the license.txt file
     included in the zip root. You MUST agree do this license and
     the GNU GPL license to use this script in any way.

******************/

//DEBUGMODE
      error_reporting(E_ALL ^ E_NOTICE);

      global $HTTP_GET_VARS, $HTTP_SERVER_VARS;
      //variables
      if(!isset($HTTP_GET_VARS["id"])){ $id = "";}else{$id = $HTTP_GET_VARS["id"];}

      function randstr($length = 32) {
            $str = "";
            mt_srand((double)microtime()*10000);
            for($i=0;$i<$length;$i++) {
                  $x = mt_rand(1,3);
                  $str .= (($x == 1) ? chr(mt_rand(48,57)) : (($x == 2) ? chr(mt_rand(65,90)) : chr(mt_rand(97,122))));
            }
            
            return $str;
      }

      function geturl(){
            global $HTTP_SERVER_VARS;
            $this_url = "";
            if( isset($HTTP_SERVER_VARS['HTTP_REFERER']) )
                  $this_url = str_replace( "/installer.php", "", $HTTP_SERVER_VARS['HTTP_REFERER']);
            if ( ! $this_url && isset($HTTP_SERVER_VARS['SCRIPT_NAME']) ){
                  $this_url = substr( $HTTP_SERVER_VARS['SCRIPT_NAME'],0, -14 );
                  if ($this_url == ''){
                        $this_url == '/';
                  }
            return this_url;
            }
      }

      function getpath(){
            $path = dirname(__FILE__);
            //if ( substr($path, 0, 1) <> "/" )
            //$path = substr($path, 2, strlen($path));
            return str_replace("\\", "/", $path)."/";
      }

$serverurl = $HTTP_SERVER_VARS['SERVER_NAME'];
$fullurl = geturl();
$path = getpath();
$file = "./installer.php";
function valid_email($email) {
 // Returns true if email address has a valid form.
 $pattern = "^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+(ad|ae|aero|af|ag|ai|al|am|an|ao|aq|ar|arpa|as|at|au|aw|az|ba|bb|bd|be|bf|bg|bh|bi|biz|bj|bm|bn|bo|br|bs|bt|bv|bw|by|bz|ca|cc|cd|cf|cg|ch|ci|ck|cl|cm|cn|co|com|coop|cr|cs|cu|cv|cx|cy|cz|de|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|er|es|et|eu|fi|fj|fk|fm|fo|fr|ga|gb|gd|ge|gf|gh|gi|gl|gm|gn|gov|gp|gq|gr|gs|gt|gu|gw|gy|hk|hm|hn|hr|ht|hu|id|ie|il|in|info|int|io|iq|ir|is|it|jm|jo|jp|ke|kg|kh|ki|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|lu|lv|ly|ma|mc|md|mg|mh|mil|mk|ml|mm|mn|mo|mp|mq|mr|ms|mt|mu|museum|mv|mw|mx|my|mz|na|name|nc|ne|net|nf|ng|ni|nl|no|np|nr|nt|nu|nz|om|org|pa|pe|pf|pg|ph|pk|pl|pm|pn|pr|pro|ps|pt|pw|py|qa|re|ro|ru|rw|sa|sb|sc|sd|se|sg|sh|si|sj|sk|sl|sm|sn|so|sr|st|su|sv|sy|sz|tc|td|tf|tg|th|tj|tk|tm|tn|to|tp|tr|tt|tv|tw|tz|ua|ug|uk|um|us|uy|uz|va|vc|ve|vg|vi|vn|vu|wf|ws|ye|yt|yu|za|zm|zw)|(([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5])\.){3}([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5]))$";
 if(eregi($pattern, $email)) return true;
 else  return false;
}

//start
if($id == ""){ /*id Step 1*/
    $title = "fusion install";
    $datum = date("l dS of F Y h:i:s A",time());
    //$p = $HTTP_SERVER_VARS["SCRIPT_FILENAME"];
    if(!is_writeable($path))
      @chmod("$path", 0777);
    if(is_writeable($path)){
      $chmodcheck = "<font face=\"Verdana\" size=\"1\">This folder ('$path') seems to have the right chmod settings (<font color=\"#0095ff\">777</font>)!</font>";
    }else{
      $chmodcheck = "<font face=\"Verdana\" size=\"1\">Please chmod '$path' to <font color=\"#0095ff\">777</font>!</font>";
    }
    $content = <<<html
<center>
  <font face="Verdana" size="2">
    <b>REQUIRES PHP4+, IE4+ or NS4+ or Mozilla</b>
  </font>
</center>
<font face="Verdana" size="1">
Greetings,<br>
  <br>
Thank you for choosing Fusion News v<b>3.6</b>, one of the
leading newsmanagement scripts.<br>
Our only goal is to have happy users, so if you encounter any problems with this script, from installing to uninstalling it, you can always receive help from the Fusion team and some devoted Fusion script users.<br>
  <br>
Some links:
  <ul>
    <li>The Fusion News FAQ: <a href="http://faq.fusionphp.net">FusionPHP FAQ</a></li>
    <li>The Fusion News Manual: <a href="http://manual.fusionphp.net">FusionPHP Manual</a></li>
    <li>Our helpdesk forum: <a href="http://forums.fusionphp.net">FusionPHP forum</a></li>
    <li>Support e-mail: <a href="mailto:support@fusionphp.net">support@fusionphp.net</a></li>
  </ul>
</font>
<font face="Verdana" size="2">
  <b>How to install</b>
</font><font face="Verdana" size="1">
<p>Before you continue you need to make sure all files/folders are in the same folder as this installer file. After you did that you can continue since the installer will try to CHMOD the files for you. If this fails you will need to do this manually.<br /><br />The following list will guide you:
<center>
<br />$chmodcheck
  <table cellspacing="0" cellpadding="0" width="175" bgcolor="gainsboro">
    <tr>
	  <td style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default">
		<table cellspacing="1" cellpadding="2" width="552">
		  <tr>
			<td bgcolor="whitesmoke" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" align="center" width="511">
			  <b>CHMOD</b>
			</td>
			<td bgcolor="whitesmoke" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" align="left" width="30">
			  <b>TO</b>
			</td>
		  </tr>
		  <tr>
			<td valign="center" align="middle" bgcolor="#ffffff" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" width="511">
			  <font face="Verdana" size="1">
				the folder in which these files are and <b>all subfolders</b></font>
			</td>
			<td align="left" bgcolor="#ffffff" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" width="30">
			  <font face="Verdana" size="1">
				<b>777</b>
			  </font>
			</td>
		  </tr>
		  <tr>
			<td valign="center" align="middle" bgcolor="#ffffff" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" width="511">
			  <font size="1" face="Verdana">
				index.php, comments.php, functions.php, send.php</font>
			</td>
			<td align="left" bgcolor="#ffffff" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" width="30">
			  <font size="1" face="Verdana">
				<b>755</b>
			  </font>
			</td>
		  </tr>
		  <tr>
			<td valign="center" align="middle" bgcolor="#ffffff" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" width="511">
			  <font size="1" face="Verdana">
badwords.txt, config.php, jsfunc.js, language.db, users.php,  news.php, banned.php,  flood.php, headlines.php
</font>
<p>also<br /><br />
<b>
				<font face="Verdana" size="1">
=> all files in all subfolders to 666 <=
				</font>
				</b>
			</td>
			<td align="left" bgcolor="#ffffff" style="color: #000000; font-style: normal; font-variant: normal; font-weight: none; font-size: 8pt; font-family: verdana; text-decoration: none; cursor: default" width="30">
			  <b>
			  <font size="1" face="Verdana">
666
			  </font>
			  </b>
			</td>
		  </tr>
		</table>
	  </td>
	</tr>
  </table>
</center>
<p>Let's try to CHMOD:&nbsp;
<form method="POST" action="$file?id=step2">
  <input class="mainoption" type="submit" value="Try to CHMOD automaticly >"></p>
</form>
html;
}elseif($id == "step2"){ /*id Step 2*/

  $allclear = true;
  $filescleared = true;
  $maplist = array($path, $path.'smillies', $path.'img', $path.'plugins', $path.'news', $path.'templates', $path.'uploads');
  $filelistwrite = array('config.php','users.php','banned.php','news.php','smillies.db',
                    'flood.php','headlines.php','banned.php','badwords.txt','news/toc.php','news/news.1.php','jsfunc.js','language.db');
  $filelistexec = array('templates/arch_fullnews_temp.php','templates/arch_news_temp.php','templates/com_footer.php',
                    'templates/com_fulltemp.php','templates/com_header.php','templates/com_temp.php',
                    'templates/footer.php','templates/fullnews_temp.php','templates/header.php',
                    'templates/headline_temp.php','templates/news_temp.php','templates/sendtofriend_temp.php',
                    'templates/news_a_day_temp.php',);
  $debug = "Summary of the tests made using the information you entered in the previous form.<br>
            <b>NOTE</b>: If some files are not chmodded properly, do so through FTP and refresh this page.<br>
            <br><b>Files access:</b><br>Files are being checked on accessibility and on existence.<br><br>
            <table><tr><td width=20></td><td colspan=2><font size=1>All files located in: $path</font><br><br></td></tr>";
  sort($maplist);
  $debug .= "<tr><td width=20></td><td colspan=\"2\"><b>All folders need to be CHMODDED to 0777</b></td></tr>";
  foreach($maplist as $val){
    $debug .= "<tr><td width=20></td><td><font size=1>Can write to folder '$val':</font></td>";
    if(!is_writeable($val))
    @chmod("$val", 0777);
    if(@is_writable($val))
    {
      $debug .= "<td><font size=1 color='#339900'>yes</font></td></tr>";
    }else{
      $debug .= "<td><font size=1 color='#FF0000'>no</font></td></tr>";
      $allclear = false;
      $filescleared = false;
    }
  }
  $debug .= "<tr><td width=20></td><td>&nbsp;</td><td></td></tr>";
  sort($filelistwrite);
  $debug .= "<tr><td width=20></td><td colspan=\"2\"><b>All these datafiles need to be CHMODDED to 0666</b></td></tr>";
  foreach($filelistwrite as $val){
     $debug .= "<tr><td width=20></td><td><font size=1>Can write to '$path$val':</font></td>";
     if(!@is_writable($path.$val))
     @chmod("$path$val", 0666);
     if(@is_writable($path.$val))
     {
       $debug .= "<td><font size=1 color='#339900'>yes</font></td></tr>";
     }else{
       if(file_exists($path.$val))
         $debug .= "<td><font size=1 color='#FF0000'>no</font></td></tr>";
       else
         $debug .= "<td><font size=1 color='#FF0000'>not uploaded</font></td></tr>";
       $allclear = false;
       $filescleared = false;
     }
  }
  $debug .= "<tr><td width=20></td><td>&nbsp;</td><td></td></tr>";
  sort($filelistexec);
  $debug .= "<tr><td width=20></td><td colspan=\"2\"><b>All these templatefiles need to be CHMODDED to 0777</b></td></tr>";
  foreach($filelistexec as $val){
     $debug .= "<tr><td width=20></td><td><font size=1>Can execute/write to '$path$val':</font></td>";
     if(!@is_writable($path.$val))
     @chmod("$path$val", 0777);
     if(@is_writable($path.$val))
     {
       $debug .= "<td><font size=1 color='#339900'>yes</font></td></tr>";
     }else{
       if(file_exists($path.$val))
         $debug .= "<td><font size=1 color='#FF0000'>no</font></td></tr>";
       else
         $debug .= "<td><font size=1 color='#FF0000'>not uploaded</font></td></tr>";
       $allclear = false;
       $filescleared = false;
     }
  }
  $debug .= "<tr><td width=20></td><td colspan=2> <br></td></tr>";
  $debug .= "<tr><td width=20></td><td colspan=\"2\"><b>All these scriptfiles need to be CHMODDED to 0755</b></td></tr>";
  $filelistread = array('plugins/check_chmod.php','comments.php','functions.php','index.php',
                        'archive.php','send.php','fullnews.php', 'upload.php', 'search.php');
  sort($filelistread);
  foreach($filelistread as $val){
     $debug .= "<tr><td width=20></td><td><font size=1>Can execute '$val':</font></td>";
     if(@is_readable($path.$val))
     @chmod("$path$val", 0755);
     if(@is_readable($path.$val))
     {
       $debug .= "<td><font size=1 color='#339900'>yes</font></td></tr>";
     }else{
       if(file_exists($path.$val))
         $debug .= "<td><font size=1 color='#FF0000'>no</font></td></tr>";
       else
         $debug .= "<td><font size=1 color='#FF0000'>not uploaded</font></td></tr>";
       $allclear = false;
       $filescleared = false;
     }
  }
  $debug .= "</table>";
  
  if($allclear == false){
    $title = "setup interupted";
    $content = "$debug<br><br><b>setup failed<br>Errors recieved during installation:</b><br><br><font color='#FF0000'>";
    if($filescleared == false)
    $content .= "Invalid pathname, files missing or not properly CHMODed. Upload missing filesize or CHMOD filesize through FTP.</font>";
  }else{

$title = "Files installed";
$content = <<<html
$debug<br><b>Files installed and accesslevels succesfully set.</b><br>
<form action="$file?id=step3" method="POST">
  <input class="mainoption" type=submit value="Create config/login file >">
</form>
html;
}
}elseif($id == "step3"){ /*id Step 3*/
  $title = "Set settings (<b>*</b> mandatory)";
  $datum = date("l dS of F Y h:i:s A",time());
  $content = <<<html
<form action="$file?id=step4" method="post">
  <table width="594" cellspacing="0" border="1" style="border-collapse: collapse" bordercolor="#dcdcdc" cellpadding="0">
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  url to your site:*</font>
	  </td>
	  <td width="330" valign="top" colspan="2"><input class="post" type="text" name="site1" value="http://$serverurl" size="65" style="font-size: 8pt"></td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  url to the fusion folder:*</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="furl1" value="$fullurl" size="65" style="font-size: 8pt">(<b>make sure the url to your fusion news folder is correct</b>)</font></td>
	</tr>
    <tr>
	  <td width="173" valign="top">
	  <font face="Verdana" size="1">path to the fusion folder:*</font></td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="fpat" value="$path" size="65" style="font-size: 8pt">(trailing slash required in path <b>only</b>)</font></td>
	</tr>
    <tr>
	  <td width="173" colspan="3" valign="top">
		<font face="Verdana" size="1">
		  <br>
		  <b>admin info</b><br>
		  <br>
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  login:*</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="username" size="24" style="font-size: 8pt">
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="500" valign="top" colspan="3">
		<b>
		<font face="Verdana" size="1">
		  DON'T LOSE YOUR PASSWORD, IMPOSSIBLE TO RETRIEVE IT
		</font>
		</b>
	  </td>
	</tr>
    <tr>
	  <font face="Verdana" size="1">
		<td width="173" valign="top">
		  <font face="Verdana" size="1">
			password:*</font>
		</td>
		<td width="330" valign="top" colspan="2">
		  <font face="Verdana" size="1">
			<input class="post" type="password" name="password" size="24" style="font-size: 8pt">
		  </font>
		</td>
	  </font>
    </tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  confirm password:*</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="password" name="password2" size="24" style="font-size: 8pt">
		</font>
	  </td>
    </tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  nickname:*</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="nickname" size="31" style="font-size: 8pt">
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  email:*</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="email" size="31" style="font-size: 8pt">
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  &nbsp;
		</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="checkbox" name="showemail" style="font-size: 8pt" value="ON">
		  Hide email?</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
		  <b>Current Server Time</b>:</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
			$datum
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
			time offset:
		</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="offset" size="4" style="font-size: 8pt">
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		<font face="Verdana" size="1">
			icon url:
		</font>
	  </td>
	  <td width="330" valign="top" colspan="2">
		<font face="Verdana" size="1">
		  <input class="post" type="text" name="icon" size="31" style="font-size: 8pt">
		</font>
	  </td>
	</tr>
    <tr>
	  <td width="173" valign="top">
		&nbsp;</td>
	  <td width="330" valign="top" colspan="2">
		&nbsp;</td>
	</tr>
    <tr>
	  <td width="500" valign="top" colspan="3">
		<font face="Verdana" size="1">Now you get the option to choose in which kinda way your login info is
        stored while being logged in into the control panel.<br>Some servers have
        problems saving session info, some have problems saving cookies.
        Normally both ways work.<br>
        If you're not familliar with the differences between cookies and
        sessions, it's recomended to use sessions.</font></td>
	</tr>
    <tr>
	  <td width="173" valign="top" rowspan="2">
		<b>
		<font face="Verdana" size="1">login options</font></b></td>
	  <td width="45">
		<font face="Verdana" size="1">
        <input type="radio" class="radio" value="" checked name="login"> sessions </font></td>
	  <td width="285" valign="top">
		<font face="Verdana" size="1">
        (recommended, stores login info on the server, "more secure" and only allows you to stay logged in aslong as the browser window is open)</font></td>
	</tr>
    <tr>
	  <td width="45">
		<font face="Verdana" size="1">
        <input type="radio" class="radio" name="login" value="checked"> cookies </font></td>
	  <td width="285" valign="top">
		<font face="Verdana" size="1">
        (stores login info on the users pc, makes it possible to stay logged for any given time)</font></td>
	</tr>
    <tr>
	  <td width="173" colspan="3" valign="top">
		<font face="Verdana" size="1">
			<input class="mainoption" type="submit" value="save settings >" style="font-size: 8pt">
		</font>
	  </td>
	</tr>
  </table>
</form>
html;
}elseif($id == "step4"){ /*id Step 4*/
  $site1     = $HTTP_POST_VARS["site1"];
  $furl1     = $HTTP_POST_VARS["furl1"];
  $fpat      = $HTTP_POST_VARS["fpat"];
  $username  = $HTTP_POST_VARS["username"];
  $password  = $HTTP_POST_VARS["password"];
  $password2 = $HTTP_POST_VARS["password2"];
  $nickname  = $HTTP_POST_VARS["nickname"];
  $email     = $HTTP_POST_VARS["email"];
  $offset    = $HTTP_POST_VARS["offset"];
  $icon      = $HTTP_POST_VARS["icon"];
  $cookies   = $HTTP_POST_VARS["login"];

  if( !$offset || $offset == "")
    $offset = '0';
    
  $title = "Save settings";

  $allclear = true;
  $debuginfo = "<br><b>User info:</b><br>Checking if given info is valid.<br><br><table>";
  $debuginfo .= "<tr><td width=20></td><td>Valid url to your site:</td>";
  if($site1 != ""){
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Valid url to your newsmap:</td>";
  if($furl1 != ""){
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Valid username:</td>";
  if($username != ""){
    $username = preg_replace("|<|", "|>|", $username);
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Valid password:</td>";
  if($password != ""){
    $password = preg_replace("|<|", "|>|", $password);
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Valid confirmed password:</td>";
  if($password2 != ""){
    $password2 = preg_replace("|<|", "|>|", $password2);
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Passwords compare:</td>";
  if($password2 == $password && $password != ""){
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Valid nickname:</td>";
  if($nickname != ""){
    $nickname = preg_replace("|<|", "|>|", $nickname);
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "<tr><td width=20></td><td>Valid email:</td>";
  if($email != ""){
    if(valid_email($email)){
    $debuginfo .= "<td><font color='#339900'>yes</font></td></tr>";
    }else{
      $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
      $allclear = false;
    }
  }else{
    $debuginfo .= "<td><font color='#FF0000'>no</font></td></tr>";
    $allclear = false;
  }
  $debuginfo .= "</table><br><b>NOTE:</b> if you used the following combination of chars, |<|, in any of the fields, they were converted to |>|.<br>";
  if($allclear == false){
    $title = "setup interupted";
    $content = "$debuginfo<br><br><b>setup failed<br>Errors recieved during installation:</b><br><br><font color='#FF0000'>";
    $content .= "Required fields left blank or wrongly filled out. <a href=\"javascript:history.back()\">go back</a></font>";
  }else{
//what to write
$save       = "<?php\n";
$save      .= "\$fusion_id = \"".randstr()."\";\n";
$save      .= "\$cookies = \"$cookies\";\n";
$save      .= "\$site = \"$site1\";\n";
$save      .= "\$furl= \"$furl1\";\n";
$save      .= "\$hurl = \"$site1\";\n";
$save      .= "\$fpath = \"$fpat\";\n";
$save      .= "\$datefor = \"m-d-Y H:i\";\n";
$save      .= "\$numofposts = \"10\";\n";
$save      .= "\$numofh = \"2\";\n";
$save      .= "\$bb = \"checked\";\n";
$save      .= "\$ht = \"\";\n";
$save      .= "\$first = \"no\";\n";
$save      .= "\$post_per_day = \"\";\n";
$save      .= "\$wfpost = \"checked\";\n";
$save      .= "\$wfcom = \"checked\";\n";
$save      .= "\$skin = \"chill\";\n";
$save      .= "\$cbwordwrap = \"\";\n";
$save      .= "\$wwwidth = \"80\";\n";
$save      .= "\$smilies = \"checked\";\n";
$save      .= "\$stfpop = \"\";\n";
$save      .= "\$comallowbr = \"checked\";\n";
$save      .= "\$stfwidth = \"\";\n";
$save      .= "\$stfheight = \"\";\n";
$save      .= "\$fslink = \"full story\";\n";
$save      .= "\$stflink = \"send to friend\";\n";
$save      .= "\$pclink = \"comments\";\n";
$save      .= "\$fsnw = \"\";\n";
$save      .= "\$cbflood = \"\";\n";
$save      .= "\$floodtime = \"30\";\n";
$save      .= "\$comlength = \"300\";\n";
$save      .= "\$fullnewsw = \"\";\n";
$save      .= "\$fullnewsh = \"\";\n";
$save      .= "\$fullnewss = \"\";\n";
$save      .= "\$stfresize = \"\";\n";
$save      .= "\$stfscrolls = \"\";\n";
$save      .= "\$fullnewsz = \"\";\n";
$save      .= "\$htc = \"\";\n";
$save      .= "\$smilcom = \"checked\";\n";
$save      .= "\$bbc= \"\";\n";
$save      .= "\$compop= \"\";\n";
$save      .= "\$comscrolls= \"\";\n";
$save      .= "\$comresize= \"\";\n";
$save      .= "\$comheight= \"\";\n";
$save      .= "\$comwidth= \"\";\n";
$save      .= "\$uploads_active= \"checked\";\n";
$save      .= "\$uploads_size= \"1048576\";\n";
$save      .= "\$uploads_ext= \"gif&#124;jpg&#124;jpeg&#124;png\";\n";
$save      .= "\$enable_rss = \"checked\";\n";
$save      .= "\$link_headline_fullstory = \"\";\n";
$save      .= "\$flip_news = \"\";\n";
$save      .= "?>";

$config = $fpat."config.php";
$configfile = fopen($config,"w");
fputs($configfile,$save);
fclose($configfile);

//what to write
$users = $fpat."users.php";
$fp=fopen($users,"w");
$password = md5($password);
if (isset($HTTP_POST_VARS["showemail"])){$showemail = "checked";}else{$showemail = "";}
fwrite($fp,"<?php die('No permission'); ?>\n$username|<|$nickname|<|$showemail=$email|<|$icon|<|$offset|<|$password|<|3|<|\n");
fclose($fp);

  $title = "Setup complete";
  $content = "$debuginfo<br><b>Files installed and accesslevels succesfully set</b>.<br>You can now login as an administrator. Login <a href=\"$furl1/index.php\">here</a> to customize your Fusion News manager, many options can be set to your liking.<br><br><b>DON'T FORGET TO DELETE THIS INSTALLER.PHP FILE.</b>";
  }
}
?>
<html>

<head>
<title>fusion - <?php echo $title;?></title>
<style>
<!--
body {
	scrollbar-face-color: #DEE3E7;
	scrollbar-highlight-color: #FFFFFF;
	scrollbar-shadow-color: #DEE3E7;
	scrollbar-3dlight-color: #D1D7DC;
	scrollbar-arrow-color:  #006699;
	scrollbar-track-color: #EFEFEF;
	scrollbar-darkshadow-color: #98AAB1;
}

/* The text input fields background colour */
input.post, textarea.post, select {
	background-color : #f5f5f5;
	border-style: solid;border-width: 1;
}

input { text-indent : 2px; }

/* The buttons used for bbCode styling in message post */
input.button {
	background-color : #EFEFEF;
	color : #000000;
	font-size: 8px; font-family: Verdana, Arial, Helvetica, sans-serif;
}

/* The main submit button option */
input.mainoption {
	background-color : #DEE7EF;
	border-style: solid;border-width: 1;
}
INPUT.radio {
	background-color: #EFEFEF;
	border: 1px solid #000000;
	font-family: Verdana, Tahoma, sans-serif;
}
/* None-bold submit button */
input.liteoption {
	background-color : #FAFAFA;
	font-weight : normal;
}
body, td, input, textarea, select { color: black; font: 8pt verdana; font-weight: none; text-decoration: none }
-->
</style>
</head>

<body bgcolor="#FFFFFF" text="#000000" link="#0095ff" vlink="#0095ff" alink="#0095ff" style="font-size: 8pt; font-family: Verdana">
<center>
<img border="0" src="basic/logo.png">
<p><font face="Verdana" size="1">Welcome to Fusion News v<b>3.6</b>.<br>We use up-to-date
programs, and coding procedures.<br>If you have any questions please <a href="mailto:support@fusionphp.net">Contact
us</a></font><font face="Verdana" size="1"><br>
</font>
<p>We recommend these 2 links for help on using Fusion News:<br>
<b>
<a href="http://faq.fusionphp.net">
faq.fusionphp.net</a>
<a href="http://manual.fusionphp.net">
manual.fusionphp.net</a></b>
</p>
<table width="596" border="0" cellspacing="1" cellpadding="2" bgcolor="#DCDCDC">
 <tr>
  <td align=left bgcolor="f5f5f5" colspan="2" width="586">
   <font color="black" face="Verdana" size="1"><?php echo $title;?></font>
  </td>
 </tr>
 <tr>
  <td bgcolor="white" colspan="2" width="586"><font face="Verdana" size="1"><?php echo $content;?></font>
  </td>
 </tr>
</center>
</table>
<center>
<font face="Verdana" size="1">
<br>
powered by <a href="http://www.fusionphp.net">FusionPHP</a><br>
</font>
</center>
</body>
</html>
