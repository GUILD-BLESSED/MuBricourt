<!-- <?php
if(!isset($x)){$x=900;}
if(!isset($y)){$y=20;}
if(!isset($per)){$per=20;}
if(!isset($bg)){$bg="#FF0000";}
if(!isset($fg)){$fg="#0000FF";}
$rb=base_convert(substr($bg,1,2),16,10);
$gb=base_convert(substr($bg,3,2),16,10);
$bb=base_convert(substr($bg,5,2),16,10);
$rf=base_convert(substr($fg,1,2),16,10);
$gf=base_convert(substr($fg,3,2),16,10);
$bf=base_convert(substr($fg,5,2),16,10);
$xp=round(($per/100)*$x);
$IM=ImageCreate($x,$y);
$colbg=ImageColorAllocate($IM,$rb,$gb,$bb);
$colfg=ImageColorAllocate($IM,$rf,$gf,$bf);
//$f=ImageLoadFont("fonts/ARIAL.TTF");
$blanco=ImageColorAllocate($IM,255,255,255);
ImageFilledRectangle($IM,0,0,$x,$y,$colbg);
ImageFilledRectangle($IM,0,0,$xp,$y,$colfg);
ImageString($IM,0,5,5,"$per%",$blanco);
header("Content-Type: image/gif");
ImageGIF($IM);

?> -->
<!DOCTYPE html>
<head>
<title>Ejemplo de menú desplegable</title>
<script>
function irA(menu){
window.location.href=menu.options[menu.selectedIndex].value;
}
</script>
</head>
<body>
<form name="miFormulario">
	<select name="menu" size=4 onChange="irA(menu)">
		<option value="">Visitar</option>
		<option value="http://www.yahoo.es">Yahoo</option>
		<option value="http://www.google.es">Google</option>
		<option value="http://www.20minutos.es">20 minutos</option>
	</select>
</form>
</body>
</html>