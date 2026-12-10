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
        \"><strong>Error: No tiene 
        permitido accesar al archivo directamente.</strong></span>");
    }
$core['web_on_off'] = "1";
$core['webtitle'] = "MuBricourt";
$core['admin'] = "Angel Bricourt";

//$core['connection_type'] = "ODBC";
$core['connection_type'] = "MSSQL";
//$core['connection_type'] = "MYSQL";

$core['db_host'] = "127.0.0.1";
       
$core['db_name'] = "MuOnline";    
     
$core['db_user']= "Aravigel";

$core['db_password'] = "rti6uewb";

define(Admin, 'Angel Bricourt');

define('n_de_sliders', 7);

define(num_daopay, 68274);
define('bsd_to_usd', 14.56);
define('bsd_to_eur', 18.43);
define('usd_to_eur', 0.89);
define('eur_to_usd', 1.20);

$money = array(
            'bsd_to_usd' => 14.56 ,
            'bsd_to_eur' => 18.43 ,
            'usd_to_eur' => 0.89 ,
            'eur_to_usd' => 1.20
             );

define(vip1_90, 30);
define(vip1_180, 50);
define(vip1_365, 90);
define(vip1_inf, 120);

define(vip2_90, 40);
define(vip2_180, 70);
define(vip2_365, 130);
define(vip2_inf, 220);

define(vip3_90, 60);
define(vip3_180, 110);
define(vip3_365, 200);
define(vip3_inf, 250);

define(obj0, '1f1000'); // Soul +30
define(obj1, '1e1000'); // Bless +30
define(obj2, '2000000000'); // Zen
define(obj3, '2a0096'); // Harmony
define(obj4, '1f004b'); // Guardian
define(obj5, '100000'); // Life
define(obj6, '0f0000'); // Chaos
define(obj7, '5000'); // Resets
define(obj8, '500'); // MResets




define("MSSQL_Security_Log", true);
define('MU_COINS_TABLE','memb_credits');

define('MU_COINS_COLUMN','credits');

define('MU_COINS_USERID_COLUMN','memb___id');

define('MU_SCOINS_TABLE','memb_scredits');

define('MU_SCOINS_COLUMN','scredits');

define('MU_SCOINS_USERID_COLUMN','memb___sid');

?>