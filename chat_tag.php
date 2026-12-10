<?

require('resource/chat_config.php');
require_once "resource/sql_inject.php"; 
include_once('resource/sql_check.php');
check_inject();
$bDestroy_session = TRUE; 
$url_redirect = 'index.php'; 
$sqlinject = new sql_inject('./log_file_sql.log',$bDestroy_session,$url_redirect)  ; 

echo "<!-- $scriptname v$version Start -->\n\n";
echo "<HTML>\n";
echo "  <HEAD>\n";
echo "    <LINK rel=\"stylesheet\" type=\"text/css\" href=\"tagboard.css\">\n";
echo "  </HEAD>\n";
echo "  <BODY topmargin=\"2\" leftmargin=\"2\" bottommargin=\"2\" rightmargin=\"2\">\n";

if ($usemysql == 1)
  {
    /* Load the tagboard, the X number of most recent posts */
    if ($order == "0")
      $SQL = "SELECT * FROM $tablname ORDER BY -id LIMIT $howmany";
    else
      $SQL = "SELECT * FROM $tablname ORDER BY id LIMIT $howmany";

    $results = mysql_db_query($database, "$SQL", $connection);
    if (!$results)
      return ("ERROR: " . mysql_error() . "\n$SQL\n");
	
    while ($row = mysql_fetch_array($results))
      { 
        $nick     = $row["nick"]; 
        $url      = $row["url"];
        $message  = $row["message"];
        $datetime = $row["datetime"];

if ((eregi("[^a-zA-Z0-9_]", $nick)) ||
(eregi("[^a-zA-Z0-9@._]", $url)) ||
(eregi("[^a-zA-Z0-9_]", $message)))
{
	echo("<center><font color=red><b>SQL Injection Detectado.</b></font></center>");
        exit();
	}

        /* Add Emoticons to the user's message */
        if ($emoticon == 1)
          emoticon($message);

        /* Some people don't have web sites, so we check to see if they put a URL in the database */
        if ($url=="" or $url=="http://") /* If they didn't then we just display the nick and the message */
          $nick = "<B>$nick";
        else /* If they did, then we link it!! */
          $nick = "<B><a href=\"$url\" target=\"_blank\">$nick</a>";
        
        if ($timestamping == 1)
          echo "    $nick ($datetime)$spacer</B> $message<BR>\n";
        else
          echo "    $nick$spacer</B> $message<BR>\n";
      }
				
      /* Like always, we close the connection to the database */
      mysql_close($connection);
  }
else
  {
    $i = 0;
    $file_lines = file($flatfile);

    foreach($file_lines as $line)
      {
        if ($i <= $howmany)
          {
            $delim    = strpos($line, "%%");
            $ts_delim = strpos($line, "@@");
            $ip_delim = strpos($line, "##");

            $nick = substr($line, 0, $delim);
            $message = substr($line, $delim + 2, $ts_delim - $delim - 2);
            $ts = substr($line, $ts_delim + 2, $ip_delim - $ts_delim - 2);
  
            if ($timestamping == 1)
              echo "    <B>$nick ($ts)$spacer</B> ";
            else 
              echo "    <B>$nick$spacer</B> ";

            if ($emoticon == 1)
              echo (emoticon($message)); 
            else
              echo "$message";

            echo "<BR>\n";

            $i++;
          }
      }
  }

echo "    <BR>\n";
echo "  </BODY>\n";
echo "</HTML>\n";
echo "\n<!-- $scriptname v$version End -->";

function emoticon($msg)
  {
    $msg = str_replace("o:-)", "<IMG src=\"./images/angel.gif\">", $msg);
    $msg = str_replace("o:)", "<IMG src=\"./images/angel.gif\">", $msg);
    $msg = str_replace("O:-)", "<IMG src=\"./images/angel.gif\">", $msg);
    $msg = str_replace("O:)", "<IMG src=\"./images/angel.gif\">", $msg);
    $msg = str_replace(":-)", "<IMG src=\"./images/smile.gif\">", $msg);
    $msg = str_replace(":)", "<IMG src=\"./images/smile.gif\">", $msg);
    $msg = str_replace(":-(", "<IMG src=\"./images/frown.gif\">", $msg);
    $msg = str_replace(":(", "<IMG src=\"./images/frown.gif\">", $msg);
    $msg = str_replace(":-\\", "<IMG src=\"./images/unsure.gif\">", $msg);
    $msg = str_replace(":\\", "<IMG src=\"./images/unsure.gif\">", $msg);
    $msg = str_replace(":-p", "<IMG src=\"./images/tongue.gif\">", $msg);
    $msg = str_replace(":p", "<IMG src=\"./images/tongue.gif\">", $msg);
    $msg = str_replace(":-P", "<IMG src=\"./images/tongue.gif\">", $msg);
    $msg = str_replace(":P", "<IMG src=\"./images/tongue.gif\">", $msg);
    $msg = str_replace(";-)", "<IMG src=\"./images/wink.gif\">", $msg);
    $msg = str_replace(";)", "<IMG src=\"./images/wink.gif\">", $msg);
    $msg = str_replace(":-*", "<IMG src=\"./images/kiss.gif\">", $msg);
    $msg = str_replace(":*", "<IMG src=\"./images/kiss.gif\">", $msg);
    $msg = str_replace(":-*", "<IMG src=\"./images/kiss.gif\">", $msg);
    $msg = str_replace(":*", "<IMG src=\"./images/kiss.gif\">", $msg);
    $msg = str_replace(":-!", "<IMG src=\"./images/foot.gif\">", $msg);
    $msg = str_replace(":!", "<IMG src=\"./images/foot.gif\">", $msg);
    $msg = str_replace(":'(", "<IMG src=\"./images/cry.gif\">", $msg);
    $msg = str_replace(">:-o", "<IMG src=\"./images/yell.gif\">", $msg);
    $msg = str_replace(">:o", "<IMG src=\"./images/yell.gif\">", $msg);
    $msg = str_replace(">:-O", "<IMG src=\"./images/yell.gif\">", $msg);
    $msg = str_replace(">:O", "<IMG src=\"./images/yell.gif\">", $msg);
    $msg = str_replace(":-o", "<IMG src=\"./images/surprise.gif\">", $msg);
    $msg = str_replace(":o", "<IMG src=\"./images/surprise.gif\">", $msg);
    $msg = str_replace(":-O", "<IMG src=\"./images/surprise.gif\">", $msg);
    $msg = str_replace(":O", "<IMG src=\"./images/surprise.gif\">", $msg);
    $msg = str_replace(":-$", "<IMG src=\"./images/money.gif\">", $msg);
    $msg = str_replace(":$", "<IMG src=\"./images/money.gif\">", $msg);
    $msg = str_replace(":-[", "<IMG src=\"./images/embarass.gif\">", $msg);
    $msg = str_replace(":[", "<IMG src=\"./images/embarass.gif\">", $msg);
    $msg = str_replace(":-X", "<IMG src=\"./images/lipssealed.gif\">", $msg);
    $msg = str_replace(":X", "<IMG src=\"./images/lipssealed.gif\">", $msg);
    $msg = str_replace(":-x", "<IMG src=\"./images/lipssealed.gif\">", $msg);
    $msg = str_replace(":x", "<IMG src=\"./images/lipssealed.gif\">", $msg);
    $msg = str_replace("8-)", "<IMG src=\"./images/shades.gif\">", $msg);
    $msg = str_replace("8)", "<IMG src=\"./images/shades.gif\">", $msg);
    $msg = str_replace(":-d", "<IMG src=\"./images/grin.gif\">", $msg);
    $msg = str_replace(":d", "<IMG src=\"./images/grin.gif\">", $msg);
    $msg = str_replace(":-D", "<IMG src=\"./images/grin.gif\">", $msg);
    $msg = str_replace(":D", "<IMG src=\"./images/grin.gif\">", $msg);
    
    return $msg;
  }

?>