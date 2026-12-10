<?php
require('resource/chat_config.php');
?>
<HTML>
  <HEAD>
    <LINK rel="stylesheet" type="text/css" href="tagboard.css">
  </HEAD>
  <BODY bgcolor="#ffffff">
    <FORM action="post.php" method="POST" target="tagboard" name="post" id="post">
      <TABLE cellpadding="0" cellspacing="2" width="1%" align="center">
        <TR>
          <TD align="center">
            <IFRAME src="chat_tag.php" width="100%" height="200" frameborder="0" scrolling="auto" name="tagboard"></IFRAME>
          </TD>
        </TR>
        <TR>
          <TD align="center">
            <INPUT type="text" name="nick" size=25 value="Nick" maxlength="$nicklength;">
          </TD>
        </TR>
        <TR>
          <TD align="center">
            <INPUT type="text" name="url" size="25" value="Tu@Email.com" maxlength="$urllength">
          </TD>
        </TR>
        <TR>
          <TD align="center">
            <INPUT type="text" name="message" size="25" value="Mensaje" maxlength="$messagelength">
          </TD>
        </TR>
        <TR>
          <TD align="center">
            <INPUT type="submit" value="Enviar" name="submit">

              <BR>[ <A href="emoticons.php">Mostrar Icons</A> ]

          </TD>
        </TR>
      </TABLE>
    </FORM>
  </BODY>
</HTML>