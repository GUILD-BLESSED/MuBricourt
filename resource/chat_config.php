<?php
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

 $flatfile = "resource/chat_tag.dat";
 /* For the variables, 0 = off and 1 = on, unless otherwise specified. */

/******************************************************************************/

/* Universal Variables */

  /* 0 = Use Flat file;
  $usemysql = 0;

  /* Maximum length for each field */
  $nicklength    = 16;
  $urllength     = 128;
  $messagelength = 128;

  /* How many items to display in the tag board */
  $howmany = 25;

  /* Character(s) used to seperate the name and message */
  $spacer = "»";

  /* Enable timestamping */
  $timestamping = 0;

  /* Timestamp format (refer to http://www.php.net/manual/en/function.date.php) */
  $ts_format = "r";

  /* Enable emoticons */
  $emoticon = 1;

  /* Enable the keyword filter */
  $filter = 1;
  
  /* Words to filter, if the keyword filter is enabled */
  $keywords = array('concha','madre','mierda','puta','perra','pinga','pene','vagina','mare','cagada','Kchorr0','Tirso','K-chorr0','K-ch0rr0','KchorrO');

  /* Enable HTML stripping from the board (recommended) */
  $htmlfilter = 1;

  /* Enable flood protection (multiple posts) */
  $floodprotect = 0;

  /* Number of messages allowed in succession from the same IP (floodprotect must be enabled) */
  $floodtotal = 0;

  /* Enable the big word filter */
  $bigword = 1;

  /* Max length allowed when the big word filter is on */
  $maxword = 12;

  /* Enable email notification for each new post */
  $emailnotify = 0;

  /* Address, subject and body to send. */
  $emailaddy    = "your@email.com";
  $emailsubject = "You tag board has been violated!";
  $emailbody    = "Well, not really, but someone did tag it recently!";

/* End Universal Variables */

/******************************************************************************/

/* Custom error message for... */

  /* when HTML is diabled */
  $error_html = "HTML no permitido!";	

  /* the user's nick is too long */
  $error_length = "Tu nick, URL o Mensaje contienen muchos caracteres.";

  /* a word is longer than the maximum word length */
  $error_wordlen = "Tu no puedes escribir palabras tan largas, como maximo deben tener 12 caracteres.";

  /* the user posts a word that is in the "ban" list, use [KEYWORD] to have the violating keyword in the error message */
  $error_keyword = "La palabra \"[KEYWORD]\" no esta permitida.";

  /* when the user doesn't specify a nick */
  $error_nonick = "Debes especificar un nick.";

  /* when the user doesn't specify a message */
  $error_nomsg = "No has escrito ningun mensaje.";

  /* when the user tries flooding the board */
  $error_flood = "¿Que crees que es esto, un chat?  El Flood es malo.. no crees. Tienes que esperar 2 minutos para poder redactar un mensaje nuevo.";

  /* when the URL isn't formatted correctly */
  $error_badurl = "Esa URL no es valida.";

/* End custom error messages */

/******************************************************************************/

/* Flat File Only Variables */

  /* Path and file name of your flat file, must be chmod 666 */
  // $flatfile = "./tagboard.dat";

/* End Flat File Only Variables */

/******************************************************************************/
?>