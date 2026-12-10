<head>
  <script src="js/jquery.min.js"></script>
</head>
<style type="text/css">
  .set-details {
    width: 49%;
    float: left;
    display: table;
    padding: 10px;
    background: rgba(0,0,0,0.4);
    margin: 2px;
    border: 1px dashed #fff;
    transition: background 0.5s ease-in-out;
}

.set-details ul {
    padding: 0;
    margin: 0;
}
.set-details li {
    display: inline-block;
    list-style: none;
    font-family: 'museo-500';
    color: #8e8e8e;
    font-size: 19px;
    vertical-align: middle;
    padding-right: 2%;
}
.set-details li:nth-child(2) {
    width: 56%;
    float: right;
}

.title img {
    width: 124px;
    height: 200px;
}
.set-details .title{
  position: relative;
}
.set-details:hover {
    background: #000;
}
.set-details .title p {
    font-size: 17px;
    color: #efeff1;
    margin: 0;
}
.set-details .button-view {
    position: absolute;
    bottom: 5px;
    right: 0;
}
.set-details .button-view a {
    /* background: #ededed; */
    border: 1px solid #db5822;
    border-radius: 25px;
    outline: none;
    padding: 5px 21px;
    font-size: 14px;
    text-decoration: none;
    color: #c0300a;
    font-family: 'museo-500';
    transition: background 0.5s ease-in-out;
    cursor: pointer;
}
.set-details .button-view a:hover {
    background: #db5822;
    color: #fff;
}

.design {
    width: 100%;
    float: left;
    /* padding: 3%; */
    /* margin: 0 0 0 3%; */
    /* background: url(../img/home/bg.jpg) no-repeat; */
    /* background-size: cover; */
    /* box-shadow: 0 0 10px #000; */
    text-align: center;
}
.design .title p {
    margin: 0 auto;
    color: #fff;
    font-size: 25px;
    font-family: 'museo-500';
    text-align: center !important;
    padding: 10px;
    background: rgba(0,0,0,0.4);
    border-bottom: 1px solid #4d120a;
}
.set-info {
    max-width: 300px;
    margin: 0 auto;
    background: rgba(0,0,0,0.4);
    border: 1px dashed #fff;
    padding: 0 5px 15px;
}
.set-info p {
    font-size: 17px;
    font-family: 'museo-500';
    color: #fff;
}
.set-opt p {
    margin: 0;
    font-size: 17px;
    font-family: 'museo-500';
    color: #fff;
}
.donation-view img.vote_goal {
    width: 100%;
}

.hide {
    display: none
}
.show {
    display: block
}
</style>
<script type="text/javascript">
$(document).ready(function(){
 /* $("#hegbutton").click(function(){
      $(".donation-view").hide();
  });*/

  
  $("#hegbutton").mouseleave(function(){
      $(".hegaton").hide();
  });

  $("#hegbutton").mouseover(function(){
      $(".hegaton").show();
  });
});

/*$(document).ready(function(){
  $(".tablinks").click(function(){
      $(".hegaton").hide();
  });

  $(".tablinks").click(function(){
      $(".donation-view").show();
  });

  $(".back").click(function(){
      $(".donation-view").show();
  });

  $(".back").click(function(){
      $(".hegaton").hide();
  });


});*/
</script>
              <div class="set-details">
                <div class="title">
                  <ul>
                    <li>
                      <img src="img/Tier8/BK_BE.jpg" alt="">
                    </li>
                    <li>
                      <p>
                        Bk Blue Eye Set
                      </p>
                      <div class="button-view">
                        <a href="javascript:void(0)" id="hegbutton">VIEW</a>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>


              <div class="hegaton design" style="display:none;">
            <div class="button-back">
              <a href="javascript:void(0)" class="back"><img src="" alt="">Back</a>
            </div>
            <div class="title">
              <p>
                BK Blue Eye Set
              </p>
            </div>
            <div class="image-holder">
              <img src="img/Tier8/BK_BE.jpg">
            </div>
            <div class="set-info">
              <p>Price: 50 EURO</p>
              <p>
              BK Blue Eye Set Full Options+15
              </p>
              <div class="set-opt">
                <p>Including:</p>
                <p>1x Blue Eye Set</p>  
                </p>
              </div>
            <div class="paypal">
<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
<input type="hidden" name="cmd" value="_s-xclick">
<input type="hidden" name="hosted_button_id" value="26UHS5VW8SDKA">
<table>
<tr><td><input type="hidden" name="on0" value="Enter Account Name :">Enter Account Name :</td></tr><tr><td><input type="text" name="os0" maxlength="200"></td></tr>
</table>
<input type="image" src="img/home/pay.gif" border="0" name="submit" alt="PayPal ? The safer, easier way to pay online!">
<img alt="" border="0" src="https://www.paypalobjects.com/en_AU/i/scr/pixel.gif" width="1" height="1">
</form>

            </div>
            </div>
<!--            <div class="link-method">
              <a href="javascript:void(0)">Donate by Other Method</a>
            </div> -->
          </div>