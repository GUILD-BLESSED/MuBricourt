<?php
/******************
fusion news management
by the fusion team

version  3.6

fusionphp.com
send.php version: 3.6.0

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

// dont edit this ----------------
error_reporting(E_ALL ^ E_NOTICE);
require "./config.php";
require "./language.db";
include_once("./functions.php");
set_magic_quotes_runtime(0);
$VARS = parse_incoming();

if(!isset($VARS["mid"])){ $mid = "";}else{$mid = $VARS["mid"];}
if(!isset($VARS["id"])){ $id = "";}else{$id = $VARS["id"];}
if($mid == ""){
  $file = file($fpath."news/news.".$id.".php");
  list($news_short,$news_full,$news_writer,$news_subject,$news_email,$news_icon,$news_date,$news_comment_count) = explode("|<|", $file[1]);
  //use icon?
  if($news_icon == ""){
    $news_icon = "";
  }else{
    $news_icon = "<img src=\"$news_icon\">";
  }
  //replace user variables
  $tem = get_template('sendtofriend_temp.php', TRUE);
  $tem = "<script language=\"JavaScript\" src=\"./jsfunc.js\" type=\"text/javascript\"></script>".$tem;
  $tem = str_replace("{subject}", InsertSmillies(InsertBBCode($news_subject), $furl), $tem);
  $tem = str_replace("{user}", "<a href=\"mailto:$news_email\">$news_writer</a>", $tem);
  $tem = str_replace("{date}", date($datefor, $news_date), $tem);
  $tem = str_replace("{news}", InsertSmillies(InsertBBCode("$news_short"), $furl), $tem);
  $tem = str_replace("{icon}", $news_icon, $tem);
  $tem = str_replace("{nrc}", $news_comment_count, $tem);
  $tem = str_replace("{com}", "$pclink", $tem);
  if($news_full != ""){
    $tem = str_replace("{fullstory}",InsertSmillies(InsertBBCode($news_full), $furl), $tem);
  }else{
    $tem = str_replace("{fullstory}","", $tem);
  }
  $box = "<textarea name=\"m\" rows=\"\\2\" cols=\"\\1\" ONSELECT=\"javascript:storeCaret(this);\" ONCLICK=\"javascript:storeCaret(this);\" ONKEYUP=\"javascript:storeCaret(this);\" ONCHANGE=\"javascript:storeCaret(this);\"></textarea>";
  $tem = str_replace("|<|", "", $tem);
  $tem = str_replace("{comments}", buildcomments($VARS["id"]), $tem);
  $tem = str_replace("[form]", "<form action=\"$furl/send.php?mid=send&id=$id\" method=\"post\" name=\"newsposting\">", $tem);
  $tem = str_replace("[/form]", "</form>", $tem);
  $tem = str_replace("[buttons]", "<input type=\"submit\" value=\"Submit\"><input type=\"reset\" value=\"Reset\">", $tem);
  $tem = eregi_replace("\\[sendnamefld,([^\\[]*)\\]", "<input type=\"text\" size=\"\\1\" name=\"n\">", $tem);
  $tem = eregi_replace("\\[recnamefld,([^\\[]*)\\]", "<input type=\"text\" size=\"\\1\" name=\"fn\">", $tem);
  $tem = eregi_replace("\\[sendmailfld,([^\\[]*)\\]", "<input type=\"text\" size=\"\\1\" name=\"e\">", $tem);
  $tem = eregi_replace("\\[recmailfld,([^\\[]*)\\]", "<input type=\"text\" size=\"\\1\" name=\"fe\">", $tem);
  $tem = eregi_replace("\\[mesfld,([^\\[]*)\\,([^\\[]*)\\]",$box,$tem);

  echo $tem;
}

//send mail
if($mid == "send"){
  $n  = $VARS["n"];
  $fn = $VARS["fn"];
  $e  = $VARS["e"];
  $fe = $VARS["fe"];
  $m  = $VARS["m"];
  $msg = "$snd0 $fn,\n$snd1! $furl/fullnews.php?id=$id\n\n$m\n\n$snd2 $n";
  if ( @mail("$fe","$snd0,$fn $snd1:","$msg","$snd3 $e") )
    echo "$snd4 $fe, $snd2 $n. $snd5 <a href=\"$site\">$site</a> ";
  else
    show_error("The email could not be send due to an error");
}
?>
