<!DOCTYPE html>
<html>
<head>
  <title></title>
  <?php
  include '../config.php';
  
  $rand = rand(1,8);
  $rand1 = rand(1,n_de_sliders);
  $count = stripslashes($_REQUEST['slider']);
  if ($_REQUEST['slider'] == '' || $_REQUEST['slider'] > 0 ) {
    $count += 1;
  }
  if ($_REQUEST['slider'] == n_de_sliders) {
    $count = 1;
  }
switch ($rand) {
  case 1:
    # Izq<-Der
  $x1 = 500;
  $x2 = -500;
  $y1 = 0;
  $y2 = 0;
    break;
  case 2:
    # Izq->Der
  $x1 = -500;
  $x2 = 500;
  $y1 = 0;
  $y2 = 0;
    break;
  case 3:
    # Arr->Aba
  $x1 = 0;
  $x2 = 0;
  $y1 = 500;
  $y2 = -500;
    break;
  case 4:
    # Arr<-Aba
  $x1 = 0;
  $x2 = 0;
  $y1 = -500;
  $y2 = 500;
    break;
  case 5:
    # ArrDer<-Centro
  $x1 = 500;
  $x2 = -500;
  $y1 = -500;
  $y2 = 500;
    break;
  case 6:
    # AbaDer<-Centro
  $x1 = 500;
  $x2 = -500;
  $y1 = 500;
  $y2 = -500;
    break;
    case 7:
    # AbaIzq<-Centro
  $x1 = -500;
  $x2 = 500;
  $y1 = 500;
  $y2 = -500;
    break;
  case 8:
    # ArrIzq<-Centro
  $x1 = -500;
  $x2 = 500;
  $y1 = -500;
  $y2 = 500;
    break;
}
 slider($count);
  ?>
  <META HTTP-EQUIV="Refresh" CONTENT="5;URL=?slider=<?=$rand1;?>">
</head>
<body>
  <?php
  ?>
<style type="text/css">
  *{

  transition: 1s;
  }
 body{
  /*background-color: lightgrey;*/
  font-family: sans-serif;
  background-color: transparent;
   transition: 1s;
   cursor: url(../img/cursor/1.cur), auto;
}

.slider{
  width: 100%;
  height: 200px;
  object-fit: contain;
  object-position: center;
  opacity: 0%;
  animation-duration: 5.5s;
    animation-timing-function: cubic-bezier(0.44, 0.4, 1, 1);
    animation-delay: 0.01s;
    animation-iteration-count: infinite;
    animation-direction: alternate;
    animation-fill-mode: forwards;
    animation-play-state: running;
    animation-name: slider-page;
    transform: translateX(<?=$x1;?>px) translateY(<?=$y1;?>px);
  transition: 1s;
}
@keyframes slider-page{
  to{
    opacity: 100%;
    transform: translateX(<?=$x2;?>px) translateY(<?=$y2;?>px);
  }
}
.container{
  height: 100%;
  margin: auto;
}
.img{
  position: absolute;
  float: left;
  margin-top: -220px;
  margin-left: -20px;
}
.img_top{
  position: absolute;
  float: left;
  width: 445px;
  height: 230px;
}
</style>

  <?php
function slider($count){?>
  
  <div class="container">
      <!-- <marquee > --><img class="slider" src="../img/banner<?=$count;?>.png"/><!-- </marquee> -->
  </div>
  <div class="img">
      <!-- <marquee > --><img class="img_top" src="../img/trans_slider.png"/><!-- </marquee> -->
  </div>  
  <?php
}
  ?>

</body>
</html>