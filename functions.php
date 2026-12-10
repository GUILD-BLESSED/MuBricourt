<?php
$ip = 'localhost';
$userdb = 'aravigel';
$pwdb = 'rti6uewb';
$db = 'MuOnline';
$port = '44405';
$pattern = "^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+(ad|ae|aero|af|ag|ai|al|am|an|ao|aq|ar|arpa|as|at|au|aw|az|ba|bb|bd|be|bf|bg|bh|bi|biz|bj|bm|bn|bo|br|bs|bt|bv|bw|by|bz|ca|cc|cd|cf|cg|ch|ci|ck|cl|cm|cn|co|com|coop|cr|cs|cu|cv|cx|cy|cz|de|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|er|es|et|eu|fi|fj|fk|fm|fo|fr|ga|gb|gd|ge|gf|gh|gi|gl|gm|gn|gov|gp|gq|gr|gs|gt|gu|gw|gy|hk|hm|hn|hr|ht|hu|id|ie|il|in|info|int|io|iq|ir|is|it|jm|jo|jp|ke|kg|kh|ki|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|lu|lv|ly|ma|mc|md|mg|mh|mil|mk|ml|mm|mn|mo|mp|mq|mr|ms|mt|mu|museum|mv|mw|mx|my|mz|na|name|nc|ne|net|nf|ng|ni|nl|no|np|nr|nt|nu|nz|om|org|pa|pe|pf|pg|ph|pk|pl|pm|pn|pr|pro|ps|pt|pw|py|qa|re|ro|ru|rw|sa|sb|sc|sd|se|sg|sh|si|sj|sk|sl|sm|sn|so|sr|st|su|sv|sy|sz|tc|td|tf|tg|th|tj|tk|tm|tn|to|tp|tr|tt|tv|tw|tz|ua|ug|uk|um|us|uy|uz|va|vc|ve|vg|vi|vn|vu|wf|ws|ye|yt|yu|za|zm|zw)|(([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5])\.){3}([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5]))$";
$Page_Request = strtolower(basename($_SERVER['REQUEST_URI']));
$Page_Request2 = strtolower(basename($_SERVER['REQUEST_URI']));
$Page_Request2 = substr($Page_Request2, 0,17);
$Page_File = strtolower(basename(__FILE__));
if ($_SESSION['usuario'] == '' && $Page_Request2 == 'index.php?user_cp') {
    header('Location: ?page=login');
}
if ((eregi($pattern, $_REQUEST['usuario']))) {
    die("<center><font color=red><b>SQL Injection Detectado.</b></font><br>Por favor utiliza letras(a-Z) y numeros(0-9) solamente.</center>");
}
    if ($Page_Request == $Page_File)
    {
    exit("

        <title>FUERA DE AQUI INTRUSO</title>
        <span style=\"
        border:1px dashed #c00; 
        color:#c00; 
        padding:6px; 
        background-color:#ffebe8;
        \"><strong>Error: Acceso Prohibido.</strong></span>");
    }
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

function Check_Connect_GameServer($ip,$port)
{

    if ($fp=@fsockopen($ip,$port,$ERROR_NO,$ERROR_STR,(float)0.5)) 
    { 
    fclose($fp); 
    return true;
    }
else 
    { 
    return false;
    } 
    /*if(!@fsockopen($ip,$port,$err,$err_str,0.1))
    {
        echo 'UnConnect';
        return false;
    }
    else
    {
        echo 'Connect';
        return true;
    }*/
}

function Check_Connect_User($memb_guid)
{
	
    return $totalusers;
}


function country($i)
{
$country = array(
        1 => "Afghanistan",
        2 => "Albania",
        3 => "Algeria",
        4 => "Andorra",
        5 => "Angola",
        6 => "Anguilla",
        7 => "Antarctica",
        8 => "Antigua and Barbuda",
        9 => "Argentina",
        10 => "Armenia",
        11 => "Aruba",
        12 => "Australia",
        13 => "Austria",
        14 => "Azerbaijan",
        15 => "Bahamas",
        16 => "Bahrain",
        17 => "Bangladesh",
        18 => "Barbados",
        19 => "Belgium",
        20 => "Belize",
        21 => "Belarus",
        22 => "Benin",
        23 => "Bermuda",
        24 => "Bhutan",
        25 => "Bolivia",
        26 => "Bosnia and Herzegovina",
        27 => "Botswana",
        28 => "Brazil",
        29 => "Brunei",
        30 => "Bulgaria",
        31 => "Burkina Faso",
        32 => "Burundi",
        33 => "Cambodia",
        34 => "Cameroon",
        35 => "Canada",
        36 => "Cape Verde",
        37 => "Cayman Islands",
        38 => "Central African Republic",
        39 => "Chile",
        40 => "People's Rep. of China",
        41 => "Christmas Island",
        42 => "Colombia",
        43 => "Comoros",
        44 => "Congo",
        45 => "Democratic Republic of the Congo",
        46 => "Cook Islands",
        47 => "Costa Rica",
        48 => "Cote D'Ivoire",
        49 => "Croatia",
        50 => "Cuba",
        51 => "Cyprus",
        52 => "Czech Republic",
        53 => "Denmark",
        54 => "Djibouti",
        55 => "Dominica",
        56 => "Dominican Republic",
        57 => "Ecuador",
        58 => "Egypt",
        59 => "El Salvador",
        60 => "Equatorial Guinea",
        61 => "Eritrea",
        62 => "Estonia",
        63 => "Ethiopia",
        64 => "Falkland Islands",
        65 => "Fiji",
        66 => "Finland",
        67 => "France",
        68 => "French Guiana",
        69 => "French Polynesia",
        70 => "Gabon",
        71 => "Gambia",
        72 => "Germany",
        73 => "Georgia",
        74 => "S. Georgia and the S. Sandwich Is.",
        75 => "Ghana",
        76 => "Greece",
        77 => "Greenland",
        78 => "Grenada",
        79 => "Guadeloupe",
        80 => "Guam",
        81 => "Guatemala",
        82 => "Guinea",
        83 => "Guinea-Bissau",
        84 => "Guyana",
        85 => "Haiti",
        86 => "Honduras",
        87 => "Hong Kong",
        88 => "Hungary",
        89 => "Iceland",
        90 => "India",
        91 => "Indonesia",
        92 => "Iran",
        93 => "Iraq",
        94 => "Ireland",
        95 => "Israel",
        96 => "Italy",
        97 => "Jamaica",
        98 => "Japan",
        99 => "Jordan",
        100 => "Kazakhstan",
        101 => "Kenya",
        102 => "Kiribati",
        103 => "Kitts and Nevis",
        104 => "North Korea",
        105 => "South Korea",
        106 => "Kyrgyzstan",
        107 => "Kuwait",
        108 => "Laos",
        109 => "Latvia",
        110 => "Lebanon",
        111 => "Lesotho",
        112 => "Liberia",
        113 => "Libya",
        114 => "Liechtenstein",
        115 => "Lithuania",
        116 => "Luxembourg",
        117 => "Macau",
        118 => "Macedonia",
        119 => "Madagascar",
        120 => "Malaysia",
        121 => "Maldives",
        122 => "Mali",
        123 => "Marshall Islands",
        124 => "Malta",
        125 => "Northern Mariana Islands",
        126 => "Malawi",
        127 => "Martinique",
        128 => "Mauritania",
        129 => "Mauritius",
        130 => "Mayotte",
        131 => "Mexico",
        132 => "Micronesia",
        133 => "Moldova",
        134 => "Mongolia",
        135 => "Montserrat",
        136 => "Morocco",
        137 => "Mozambique",
        138 => "Myanmar",
        139 => "Namibia",
        140 => "Nauru",
        141 => "Nepal",
        142 => "Netherlands",
        143 => "Netherlands Antilles",
        144 => "New Caledonia",
        145 => "New Zealand",
        146 => "Nicaragua",
        147 => "Niger",
        148 => "Nigeria",
        149 => "Niue",
        150 => "Norway",
        151 => "Oman",
        152 => "Pakistan",
        153 => "Palau",
        154 => "Panama",
        155 => "Papua New Guinea",
        156 => "Paraguay",
        157 => "Peru",
        158 => "Philippines",
        159 => "Pitcairn Island",
        160 => "Poland",
        161 => "Portugal",
        162 => "Puerto Rico",
        163 => "Qatar",
        164 => "Reunion",
        165 => "Romania",
        166 => "Russia",
        167 => "Rwanda",
        168 => "Saint Lucia",
        169 => "Saint Vincent and the Grenadines",
        170 => "Samoa-American",
        171 => "Samoa-Western",
        172 => "San Marino",
        173 => "Sao Tome and Principe",
        174 => "Saudi Arabia",
        175 => "Senegal",
        176 => "Seychelles",
        177 => "Sierra Leone",
        178 => "Singapore",
        179 => "Slovakia",
        180 => "Slovenia",
        181 => "Solomon Islands",
        182 => "Somalia",
        183 => "South Africa",
        184 => "Spain",
        185 => "Sri Lanka",
        186 => "Sudan",
        187 => "Suriname",
        188 => "Swaziland",
        189 => "Sweden",
        190 => "Switzerland",
        191 => "Syria",
        192 => "Taiwan",
        193 => "Tajikistan",
        194 => "Tanzania",
        195 => "Thailand",
        196 => "Togo",
        197 => "Tonga",
        198 => "Trinidad and Tobago",
        199 => "Tunisia",
        200 => "Turkey",
        201 => "Turkmenistan",
        202 => "Tuvalu",
        203 => "Uganda",
        204 => "Ukraine",
        205 => "United Arab Emirates",
        206 => "United Kingdom",
        207 => "USA",
        208 => "Uruguay",
        209 => "Uzbekistan",
        210 => "Vanuatu",
        211 => "Vatican City",
        212 => "Venezuela",
        213 => "Virgin Islands",
        214 => "Vietnam",
        215 => "Western Sahara",
        216 => "Yemen",
        217 => "Yugoslavia",
        218 => "Zambia",
        219 => "Zimbabwe",
        220 => "APO",
        221 => "FPO",
        222 => "Other",
        223 => "Bouvet Island",
        224 => "British Indian Ocean Territory",
        225 => "Chad",
        226 => "Cocos(Keeling) Islands",
        227 => "East Timor",
        228 => "Faroe Islands",
        229 => "French Southern Territories",
        230 => "Gibraltar",
        231 => "Heard and McDonald Islands",
        232 => "Monaco",
        233 => "Norfolk Island",
        234 => "Saint Helena",
        235 => "Saint Pierre and Miquelon",
        236 => "Svalbard and Jan Mayen Islands",
        237 => "Tokelau",
        238 => "Turks and Caicos Islands",
        239 => "United States Minor Outlying Islands",
        240 => "Wallis and Futuna",
        241 => "British Virgin Islands");
return $country[$i];
}





function home_form()
{
    require_once( "config.php" );
    require_once( "functions.php" );


    

    news_page();
/*
    for ($i=0; $i < 20 ; $i++) { 
                                
                            ?>
                            <table class="table_content_1">
                                    <td>
                                        <span class="news_img"></span>
                                        <span>&nbsp;<?=$core['webtitle'];?></span>
                                        <span> - </span>
                                        <span>Author: <?=$core['admin'];?></span>
                                        <span> - </span>
                                        <span><?=$datecomp;?></span>
                                    </td>
                                </tr>
                            </table>
                            <table class="table_content_2">
                                    <td>
                                        <span>
                                            <?=$core['webtitle'];?><br>
                                            <?=$core['admin'];?><br>
                                            <?=$datecomp;?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                            <br>
                            
<?php

    
                                }*/
}

function ranking_form()
{
    
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);
?>
<?php 
if ($_SESSION['usuario'] == '') {
    header('Location: ?page=login');
}


if ($_REQUEST['user_cp']){
  ?>
  <style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>

  <span><a href="?user_cp=ranking&ranking=all"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a>
    </span>
    <span><a href="?user_cp=ranking&ranking=guilds" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a>
        </span>
    </td>
    
    <?php
}
if ($_REQUEST['user_cp'] && $_REQUEST['ranking'] != 'guilds') {
    ?>
    <tr>
        <td>
            <span><a href="?user_cp=ranking&ranking=0" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking&ranking=1" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking&ranking=2" class="class_rank">GRAND MASTER</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking&ranking=16" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking&ranking=17" class="class_rank">BLADE KNIGHT</a></span>
            <span><a href="?user_cp=ranking&ranking=18" class="class_rank">BLADE MASTER</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking&ranking=32" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking&ranking=33" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking&ranking=34" class="class_rank">HIGH ELF</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking&ranking=64" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking&ranking=66" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking&ranking=48" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking&ranking=50" class="class_rank">DUEL MASTER</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking&ranking=80" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking&ranking=81" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking&ranking=82" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
  <?php
}

if ($_REQUEST['user_cp'] && $_REQUEST['ranking'] != '') {
    $ranking = stripslashes($_REQUEST['ranking']);
    if ($ranking == 'all') {
    $rank_top_check = Query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 order by MasterResetCount desc, ResetCount desc, clevel desc");
    $rank_top_num = NumRow($rank_top_check);
    }
    if ($ranking == 'guilds') { 
    $rank_top_check = Query("Select G_Name, G_Mark ,G_Score, G_Master, G_Rival, G_Union, MemberCount from Guild order by G_Score desc");
    
    $rank_top_num = NumRow($rank_top_check);
    }
    if ($ranking != 'guilds' && $ranking != 'all') {
    $rank_top_check = Query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = '$ranking' order by MasterResetCount desc, ResetCount desc, clevel desc");
    $rank_top_num = NumRow($rank_top_check);
    }

    ?>
    <tr>
        <td>
        <?php
        if ($ranking != 'guilds'){
        ?>
        <table align="center" width="70%" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
font-size: 12px;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">


        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Nombre</span>
        </td>
        <td>
            <span>Nivel</span>
        </td>
        <td>
            <span>Clase</span>
        </td>
        <td>
            <span>Resets</span>
        </td>
        <td>
            <span>Master Resets</span>
        </td>
        <td>
            <span>Ubicacion</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>
    <?php

for ($i=0; $i < 50  ; $i++) { 
$rank_top = Fetch($rank_top_check); 


                if ($i == 0) {
                    $color_text = 0;
                }else{
                    $color_text = ($i*5.1);
                    $color_text = round($color_text);
                }
                $color_text = 'rgba(255,'.$color_text.',0,1)';



    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
<style type="text/css">
    .tabla_ranking{
     text-align: center;
    box-shadow: 0px 0px 2px rgba(255,100,0,1);
    text-shadow: 0px 0px 2px rgba(255,100,0,1);
    border-style: groove;
    border: double;
    background: -webkit-linear-gradient(top,black,transparent);
    height: 40px;
    background: -moz-linear-gradient(top,black,transparent);   
    transition: 0.5s all;
    }
    .tabla_ranking:hover{
    transform: scale3d(1.5,1.5,1.5);
    }
</style>
    <tr class="tabla_ranking">
        <td
        style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$i + 1?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$rank_top[0]?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$rank_top[1]?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
<?
if ($rank_top[2] == '') {
    $rank_top[2] = 999;
}
?>
            <span><?=$Class_Char[$rank_top[2]]?>
            <?
if ($rank_top[2] <= 83) {?>
    <img width="32px" height="32px" style="background-color: #fff" src="class/<?=$rank_top[2]?>.gif">
    <?
}
?>
 <?
if ($rank_top[2] == 999) {?>
    <img width="32px" height="32px" src="class/<?=$rank_top[2]?>.gif">
    <?
}
?>
            
        </span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$rank_top[3]?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$rank_top[4]?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$rank_top[6]?></span>
        </td>
        <td style="text-align: center;
box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
text-shadow: 0px 0px 2px <?=$color_text;?>;
">
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
    ?>
    <tr>
        <td>
            
        </td>
    </tr>
    </table>
    <?php
}
if ($ranking == 'guilds') {
   ?>
<table align="center" width="50%"  style="
        text-align: center;
        box-shadow: 0px 0px 2px rgba(255,100,0,1);
        text-shadow: 0px 0px 2px rgba(255,100,0,1);
        border-style: groove;
        border: double;
        background: -webkit-linear-gradient(top,black,transparent);
        background: -moz-linear-gradient(top,black,transparent);
        font-size: 10px;
        text-align: center;
">

            <tr>
                <td>N°</td>
                <td>Logo</td>
                <td>Nombre</td>
                 <td>Puntos</td>
                 <td>Guild Master</td>
                 <td>Assistant Master</td>
                 <td>Battle Master</td>
                 <td>Rival</td>
                 <td>Alianza</td>
                 <td>Miembros</td>
            </tr>
                 <?php   for($i=0;$i<20;$i++){
                    $rank_guild0 = Fetch($rank_top_check);
           /* switch ($i) {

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
*/             
                if ($i == 0) {
                    $color_text = 0;
                }else{
                    $color_text = ($i*5.1);
                    $color_text = round($color_text);
                }
                $color_text = 'rgba(255,'.$color_text.',0,1)';
                
                ?>
               <style type="text/css">
    .tabla_ranking{
     text-align: center;
    box-shadow: 0px 0px 2px rgba(255,100,0,1);
    text-shadow: 0px 0px 2px rgba(255,100,0,1);
    border-style: groove;
    border: double;
    background: -webkit-linear-gradient(top,black,transparent);
    height: 40px;
    background: -moz-linear-gradient(top,black,transparent);   
    transition: 0.5s all;
    }
    .tabla_ranking:hover{
    transform: scale3d(1.5,1.5,1.5);
    }
</style>
    <tr class="tabla_ranking">
                    <td  style="
                    text-align: center;
                    width: 5px;
                    color: #fff; 
                    text-shadow: 0px 0px 2px <?=$color_text;?>;
                    box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;"><?=$i + 1;?></td>
                    <td  style="
                    font-size: 5px;
                    text-align: center;
                    width: 10px; 
                    text-shadow: 0px 0px 2px <?=$color_text;?>;
                    box-shadow: inset 0px 0px 2px 3px <?=$color_text;?>;
                    background-color: #fff;
                    ">
<?php
            /*$rank_guild0 = mssql_fetch_row($ms_check_guild_rank);*/
            $m = bin2hex($rank_guild0[1]);

            
            /*$m = str_replace('a', 'A', $m);*/

            /*echo $m.'<br>';*/
            $num = 0;
        for ($x=0; $x < 64; $x++) { 
            if (
                $x == 8 || 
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
                    $color = "ffffff00";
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
            echo '<span style="
            padding:2px; 
            background-color: #'.$color.';
            text-align: center;
            "></span>';
            $num++;

        }


        if ($rank_guild0[4] == 0) {
            $rank_guild0[4] = 'Sin Rival';
        }else{
            $rank_top_rival_check = Query("Select G_Name, G_Rival, MemberCount from Guild where Number = '$rank_guild0[4]'");
            $rank_top_rival = Fetch($rank_top_rival_check);
            $rank_guild0[4] = $rank_top_rival[0];
    
        }
        if ($rank_guild0[5] == 0) {
           $rank_guild0[5] = 'Sin Alianza';
        }else{
            $rank_top_union_check = Query("Select G_Name, G_Union, MemberCount from Guild where Number = '$rank_guild0[5]'");
            $rank_top_union = Fetch($rank_top_union_check);
            $rank_guild0[5] = $rank_top_union[0];
        }
        if ($rank_guild0[6] == 0) {
           $rank_guild0[6] = 'Sin Miembros';
        }

            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_guild0[0].'</td>';
            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_guild0[2].'</td>';
            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_guild0[3].'</td>';

            $rank_top2_check = Query("Select Name, G_Name, G_Status from GuildMember where G_Name = '$rank_guild0[0]' and G_Status = '64'");
            $rank_top3_check = Query("Select Name, G_Name, G_Status from GuildMember where G_Name = '$rank_guild0[0]' and G_Status = '32'");
            $rank_top2 = Fetch($rank_top2_check);
            $rank_top3 = Fetch($rank_top3_check);
            if ($rank_top2[0] == '') {
                $rank_top2[0] = 'Sin Assistant Master';
            }
            if ($rank_top3[0] == '') {
                $rank_top3[0] = 'Sin Battle Master';
            }
            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_top2[0].'</td>';
            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_top3[0].'</td>';

            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_guild0[4].'</td>';
            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_guild0[5].'</td>';
            echo '<td style="text-align: center;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';box-shadow: inset 0px 0px 2px 3px '.$color_text.';">'.$rank_guild0[6].'</td>';

            echo '</tr>';
        }
        ?>
    </td>
</tr>
</table>
   <?php
}
    ?>

        </td>
    </tr>


    <?php
    

}
t_center2();
}



/*
if ($_REQUEST['page']) {

?>
<table width="70%" align="left">
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table width="70%" align="left">
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<?php 
if ($_REQUEST['page']) {

?>
<table width="70%" align="left">
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php 
if ($_REQUEST['user_cp']) {

?>
<table width="70%" align="left">
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="left" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
*/

function ranking_form_dw()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 0 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_sm()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 1 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_gm()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 2 or class = 3 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}


function ranking_form_dk()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 16 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_bk()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 17 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_bm()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 18 or class = 19 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_fe()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 32 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_me()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 33 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_he()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 34 or class = 35 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_mg()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 48 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_dm()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 49 or class = 50 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_dl()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 64 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_le()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 65 or class = 66 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_su()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 80 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_bs()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 81 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}

function ranking_form_ds()
{
?>


<?php
$rank_top_check = mssql_query("Select 
    Name, 
    clevel, 
    Class, 
    ResetCount , 
    MasterResetCount ,
    MapNumber,
    MapPosX,
    MapPosY from Character where CtlCode < 1 and class = 82 or class = 83 order by MasterResetCount desc, ResetCount, clevel desc");
$rank_top_num = mssql_num_rows($rank_top_check);



//echo $rank_top[0];
?>
<?php
if ($_REQUEST['page']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?page=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?page=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?page=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?page=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?page=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?page=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?page=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?page=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?page=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?page=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?page=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?page=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?page=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?page=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?page=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<?php
if ($_REQUEST['user_cp']) {
?>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<style>
    .class_rank{
    text-decoration: none;
    color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
    .class_rank:hover{
    text-decoration: none;
    color: #ffaa60;  
    border-style: groove;
    border-color:#ffaa60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                 }
</style>
<table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_dw" class="class_rank">DARK WIZARD</a></span>
            <span><a href="?user_cp=ranking_sm" class="class_rank">SOUL MASTER</a></span>
            <span><a href="?user_cp=ranking_gm" class="class_rank">GRAND MASTER</a></span>
            <span><a href="?user_cp=ranking_dk" class="class_rank">DARK KNIGHT</a></span>
            <span><a href="?user_cp=ranking_bk" class="class_rank">BLADE KNIGHT</a></span>
        </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_bm" class="class_rank">BLADE MASTER</a></span>
            <span><a href="?user_cp=ranking_fe" class="class_rank">FAIRY ELF</a></span>
            <span><a href="?user_cp=ranking_me" class="class_rank">MUSE ELF</a></span>
            <span><a href="?user_cp=ranking_he" class="class_rank">HIGH ELF</a></span>
            <span><a href="?user_cp=ranking_dl" class="class_rank">DARK LORD</a></span>
            <span><a href="?user_cp=ranking_le" class="class_rank">LORD EMPEROR</a></span>
            </td>
    </tr>
    <tr>
        <td>
            <span><a href="?user_cp=ranking_mg" class="class_rank">MAGIC GLADIATOR</a></span>
            <span><a href="?user_cp=ranking_dm" class="class_rank">DUEL MASTER</a></span>
            <span><a href="?user_cp=ranking_su" class="class_rank">SUMMONER</a></span>
            <span><a href="?user_cp=ranking_bs" class="class_rank">BLOODY SUMMONER</a></span>
            <span><a href="?user_cp=ranking_ds" class="class_rank">DIMENSION MASTER</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span>N°</span>
        </td>
        <td>
            <span>Name</span>
        </td>
        <td>
            <span>Level</span>
        </td>
        <td>
            <span>Class</span>
        </td>
        <td>
            <span>ResetCount</span>
        </td>
        <td>
            <span>Master ResetCount</span>
        </td>
        <td>
            <span>Location</span>
        </td>
        <td>
            <span>X</span>
        </td>
        <td>
            <span>Y</span>
        </td>
    </tr>

<?php
for ($i=0; $i < $rank_top_num  ; $i++) { 
$rank_top = mssql_fetch_row($rank_top_check); 

    $Class_Char = array(
    0 => 'Dark Wizard',
    1 => 'Soul Master',
    2 => 'Grand Master',
    3 => 'Grand Master',
    16 => 'Dark Knight',
    17 => 'Blade Knight',
    18 => 'Blade Master',
    19 => 'Blade Master',
    32 => 'Fairy Elf',
    33 => 'Muse Elf',
    34 => 'High Elf',
    35 => 'High Elf',
    48 => 'Magic Gladiator',
    49 => 'Duel Master',
    50 => 'Duel Master',
    64 => 'Dark Lord',
    65 => 'Lord Emperor',
    66 => 'Lord Emperor',
    80 => 'Summoner',
    81 => 'Bloody Summoner',
    82 => 'Dimension Master',
    83 => 'Dimension Master',
    96 => 'Rage Fighter',
    97 => 'Rage Fighter',
    98 => 'Fist Master',
    99 => '-----------'
);

  $MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    5 => 'Exile',
    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    30 => 'Kalima 6',
    31 => 'Loren Deep',
    32 => 'Lands Of Trials',
    33 => 'Devil Square',
    34 => 'Aida',
    35 => 'CryWolf',
    37 => 'Kalima 7',
    38 => 'Kanturu',
    39 => 'Kanturu Ruins',
    40 => 'Kanturu Tower',
    41 => 'Silent',
    42 => 'Balgass Barrack',
    43 => 'Balgass Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    57 => 'Swamp Of Calmness',
    58 => 'Raklion',
    59 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
?>
    <tr style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
        <td>
            <span><?=$i + 1;?></span>
        </td>
        <td>
            <span><?=$rank_top[0]?></span>
        </td>
        <td>
            <span><?=$rank_top[1]?></span>
        </td>
        <td>
            <span><?=$Class_Char[$rank_top[2]]?></span>
        </td>
        <td>
            <span><?=$rank_top[3]?></span>
        </td>
        <td>
            <span><?=$rank_top[4]?></span>
        </td>
        <td>
            <span><?=$MapNumber[$rank_top[5]]?></span>
        </td>
        <td>
            <span><?=$rank_top[6]?></span>
        </td>
        <td>
            <span><?=$rank_top[7]?></span>
        </td>
    </tr>
    <?php
}
?>


</table>
<?php
}







function ranking_guild_form()
{
    $guild_rank = "Select G_Name, G_Mark ,G_Score, G_Master, G_Rival, G_Union, MemberCount from Guild order by G_Score desc";
        $ms_check_guild_rank = mssql_query($guild_rank);
        $rank_guild0 = mssql_num_rows($ms_check_guild_rank);
        ?>  
        <?php
if ($_REQUEST['page']) {
        ?>
        <table>
    <tr>
        <td>
            <span><a href="?page=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?page=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
 <?php
if ($_REQUEST['user_cp']) {
        ?>
        <table>
    <tr>
        <td>
            <span><a href="?user_cp=ranking"
                style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " 
                >CHARACTERS</a></span>
        </td>
        <td>
            <span><a href="?user_cp=ranking_guild" style="
                text-decoration: none;
                color: #8f7a60;  
    border-style: groove;
    border-color:#8f7a60;
    border:double;
    box-shadow: 0px 0px 5px #8f7a60;
                " >GUILDS</a></span>
        </td>
    </tr>
</table>
<?php
}
?>
<br><br>      
        <table align="center" style="
        text-align: center;
        box-shadow: 0px 0px 2px rgba(255,100,0,1);
        text-shadow: 0px 0px 2px rgba(255,100,0,1);
        border-style: groove;
        border: double;
        background: -webkit-linear-gradient(top,black,transparent);
        background: -moz-linear-gradient(top,black,transparent);
        width: 90%;
">

            <tr>
                <td>N°</td>
                <td>Logo</td>
                <td>Name</td>
                 <td>Score</td>
                 <td>Guild Master</td>
                 <td>Rival</td>
                 <td>Union</td>
                 <td>Members</td>
            </tr>
                 <?php   for($i=0;$i<5;$i++){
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
                ?>
               <tr>
                    <td  style="text-align-last: justify;outline-style: double;width: 5px; text-shadow: 0px 0px 2px '.$color_text.';"><?=$i + 1;?></td>
                    <td  style="font-size: 5px;text-align-last: justify;outline-style: double;width: 10px; text-shadow: 0px 0px 2px '.$color_text.';">
<?php
            /*$rank_guild0 = mssql_fetch_row($ms_check_guild_rank);*/
            $m = bin2hex($rank_guild0[1]);

            
            /*$m = str_replace('a', 'A', $m);*/

            /*echo $m.'<br>';*/
            $num = 0;
        for ($x=0; $x < 65; $x++) { 
            if ($x == 8 || $x == 16 || $x == 24 || $x == 32 || $x == 40 || $x == 48 || $x == 56 || $x == 64) {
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


        if ($rank_guild0[4] == 0) {
            $rank_guild0[4] = 'WithOut Rival';
        }
        if ($rank_guild0[5] == 0) {
           $rank_guild0[5] = 'WithOut Union';
        }
        if ($rank_guild0[6] == 0) {
           $rank_guild0[6] = 'WithOut Members';
        }

            echo '<td style="text-align-last: justify;outline-style: double;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[0].'</td>';
            echo '<td style="text-align-last: justify;outline-style: double;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[2].'</td>';
            echo '<td style="text-align-last: justify;outline-style: double;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[3].'</td>';
            echo '<td style="text-align-last: justify;outline-style: double;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[4].'</td>';
            echo '<td style="text-align-last: justify;outline-style: double;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[5].'</td>';
            echo '<td style="text-align-last: justify;outline-style: double;width: 100px; text-shadow: 0px 0px 2px '.$color_text.';">'.$rank_guild0[6].'</td>';

            echo '</tr>';
        }
        ?>
    </td>
</tr>
</table>


<?php
}


function reset_char(){
    
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $check_select_char = mssql_query("select accountid, name, clevel , MapNumber,MapPosX,MapPosY,ResetCount from Character where accountid = '$usuario' and clevel > '380'");
    $select_char = mssql_num_rows($check_select_char);
    ?>
    
    <table cellpadding="0" cellspacing="0" align="left" style="
        box-shadow: 0px 0px 3px red;
         text-shadow: 0px 0px 3px red;
         background: linear-gradient(transparent,black,gray);
         border-style: groove;
         border: double;
         width: 70%;
         color: #8f7a60;
         font-family: 'Secret Service Typewriter';
         text-align: center;
    ">
        <form action="?user_cp=resetcharacter" method="post">
        <tr>
            <td colspan="2">
           <span><?= select_char;?></span>
            </td>
        </tr>
        <tr>
            <td>

                <select name="character_reset" style="
         box-shadow: 0px 0px 3px red;
         text-shadow: 0px 0px 3px red;
         background: linear-gradient(transparent,black,gray);
         border-style: groove;
         border: double;
         width: 100%;
         color: #8f7a60;
         font-family: 'Secret Service Typewriter';
         ">
    <?php
    for ($i=0; $i < $select_char ; $i++) {
        $select_char = mssql_fetch_row($check_select_char);
        ?>
        
        <option value="<?=$select_char[1];?>" ><?=$select_char[1]?></option>

  <?php  } ?>              
                </select>
            </td>
            <td rowspan="7">
                <input type="submit" value="<?= reset_char;?>"/> 
            </td>
        </tr>
    </form>
    </table>
<?php
}

function reset_character(){
    $usuario = base64_decode($_SESSION['usuario']);
    $character_reset = stripslashes($_REQUEST['character_reset']);

    $check_select_char = mssql_query("select 
        accountid, name, clevel , 
        MapNumber,MapPosX,MapPosY,
        ResetCount, class,leveluppoint from Character where accountid = '$usuario' and Name = '$character_reset' and clevel > '380'");
    $select_char1 = mssql_num_rows($check_select_char);
    $select_char2 = mssql_fetch_row($check_select_char);

    $reset =  $select_char2[6] + 1;
    $points = $select_char2[8] + 300;
    
    if ($select_char1 == 1) {
        if ($select_char2[7] < 80) {
           $query = "update Character set experience = '0',leveluppoint = '$points', MapNumber = '0', MapPosX = '135', MapPosY = '128', ResetCount = '$reset', clevel = '1' where accountid = '$usuario' and Name = '$character_reset' and clevel > '380'";
           $query = mssql_query($query);
           echo 'Operacion:<br>';
           echo 'Exitosa- Total Resets '.$reset;
           
        }
        if ($select_char2[7] > 79) {
           $query = "update Character set experience = '0', leveluppoint = '$points', MapNumber = '52', MapPosX = '43', MapPosY = '223', ResetCount = '$reset', clevel = '1' where accountid = '$usuario' and Name = '$character_reset' and clevel > '380'";
           $query = mssql_query($query);
           echo 'Operacion:<br>';
           echo 'Exitosa- Total Resets '.$reset;
        }
        
        
    }
    ?>
    <a href="?user_cp=reset" style="
    text-decoration:none;
    border-style: groove;
    border: double;
    color: #8f7a60;
    box-shadow: 0px 0px 3px red;
    text-shadow: 0px 0px 3px red;
    background: linear-gradient(transparent,black,gray);
    width: 100%;
    ">Continue</a>
    <?php
    //header('Location: ?user_cp=reset');


}

function mreset_char(){
    
  $usuario = base64_decode($_SESSION['usuario']);
  top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $check_select_char = mssql_query("select accountid, name, clevel , MapNumber,MapPosX,MapPosY,ResetCount,MasterResetCount from Character where accountid = '$usuario' and clevel > '380' and ResetCount > '299'");
    $select_char = mssql_num_rows($check_select_char);
    ?>
    
    <table cellpadding="0" cellspacing="0" align="left" style="
        box-shadow: 0px 0px 3px red;
         text-shadow: 0px 0px 3px red;
         background: linear-gradient(transparent,black,gray);
         border-style: groove;
         border: double;
         width: 70%;
         color: #8f7a60;
         font-family: 'Secret Service Typewriter';
         text-align: center;
    ">
        <form action="?user_cp=mresetcharacter" method="post">
        <tr>
            <td colspan="2">
           <span><?= select_char;?></span>
            </td>
        </tr>
        <tr>
            <td>
                <select name="character_reset" style="
         box-shadow: 0px 0px 3px red;
         text-shadow: 0px 0px 3px red;
         background: linear-gradient(transparent,black,gray);
         border-style: groove;
         border: double;
         width: 100%;
         color: #8f7a60;
         font-family: 'Secret Service Typewriter';
         ">
    <?php
    for ($i=0; $i < $select_char ; $i++) {
        $select_char = mssql_fetch_row($check_select_char);
        ?>
        
        <option value="<?=$select_char[1];?>" ><?=$select_char[1]?></option>

  <?php  } ?>              
                </select>
            </td>
            <td rowspan="7">
                <input type="submit" value="<?= mreset_char;?>"/> 
            </td>
        </tr>
    </form>
    </table>
<?php
}

function mreset_character(){
    $usuario = base64_decode($_SESSION['usuario']);
    $character_reset = stripslashes($_REQUEST['character_reset']);

    $check_select_char = mssql_query("select 
        accountid, name, clevel, 
        MapNumber, MapPosX, MapPosY, 
        ResetCount, class, MasterResetCount ,
        leveluppoint from Character where accountid = '$usuario' and Name = '$character_reset' and clevel > '380' and ResetCount > '299'");
    $select_char1 = mssql_num_rows($check_select_char);
    $select_char2 = mssql_fetch_row($check_select_char);

    $reset =  $select_char2[6] - 300;
    $points = $select_char2[9] + 1000;
    $g_reset = $select_char2[8] + 1;

    
    if ($select_char1 == 1) {
        if ($select_char2[7] < 80) {
           $query = "update Character set experience = '0', leveluppoint = '$points', MapNumber = '0', MapPosX = '135', MapPosY = '128', ResetCount = '$reset', clevel = '1', MasterResetCount = '$g_reset' where accountid = '$usuario' and Name = '$character_reset' and clevel > '380' and ResetCount > '299'";
           $query = mssql_query($query);
           echo 'Operacion:<br>';
           echo 'Exitosa - Total Master Resets '.$g_reset;
           
        }
        if ($select_char2[7] > 79) {
           $query = "update Character set experience = '0', leveluppoint = '$points', MapNumber = '52', MapPosX = '43', MapPosY = '223', ResetCount = '$reset', clevel = '1', MasterResetCount = '$g_reset' where accountid = '$usuario' and Name = '$character_reset' and clevel > '380' and ResetCount > '299'";
           $query = mssql_query($query);
           echo 'Operacion:<br>';
           echo 'Exitosa - Total Master Resets '.$g_reset;
        }
        
        
    }
    ?>
    <a href="?user_cp=mreset" style="
    text-decoration:none;
    border-style: groove;
    border: double;
    color: #8f7a60;
    box-shadow: 0px 0px 3px red;
    text-shadow: 0px 0px 3px red;
    background: linear-gradient(transparent,black,gray);
    width: 100%;
    ">Continue</a>
    <?php
    //header('Location: ?user_cp=reset');

  
}

function add_points(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $check_select_char = mssql_query("select accountid, name, leveluppoint from Character where accountid = '$usuario' and leveluppoint > '0'");
    $check_select_char1 = mssql_num_rows($check_select_char);
    $char_selected = stripslashes($_REQUEST['character']);
    $point_to_add = stripslashes($_REQUEST['point_to_add']);
    $hab = stripslashes($_REQUEST['hab']);
    ?>
<table align="left" width="70%">
    <tr>
        <td>
            <?php 
            if ($char_selected == '') {
                ?>

            <form action="?user_cp=add_points" method="post">
                <select name="character">
                    <?php
                    for ($i=0; $i < $check_select_char1; $i++) { 
                       $check_select_char2 = mssql_fetch_row($check_select_char); 
                       ?>
                       <option><?=$check_select_char2[1]?></option>
                       <?php
                    }
                    ?>
                </select>
                <input type="submit" value="<?= continue_string;?>">
            </form>
            <?php
            }
            if ($char_selected != '' && $point_to_add == '') {
                $check_select_char = mssql_query("select accountid, name, leveluppoint, class,Strength,Dexterity,Vitality,Energy,Leadership from Character where accountid = '$usuario' and leveluppoint > '0' and Name = '$char_selected'");
                $check_select_char2 = mssql_fetch_row($check_select_char); 
                ?>
                <form action="?user_cp=add_points" method="post">

                    <span><?=$check_select_char2[1]?> - <?= left_point;?>: <?=$check_select_char2[2]?></span>
                    <br>
                    <input type="number" name="point_to_add" placeholder="<?= left_point;?>: <?=$check_select_char2[2]?>" />
                    <input type="hidden" name="character" value="<?=$char_selected?>">
                    <br>
                    <?php
                    ?>
                    <select name="hab">
                        <option>Strength</option>
                        <option>Dexterity</option>
                        <option>Vitality</option>
                        <option>Energy</option>
                        <?php
                        if ($check_select_char2[3] > 63 && $check_select_char2[3] < 67) {
                        ?>
                        <option>Command</option>
                        <?php
                        }
                        ?>
                    </select>
                    <input type="submit" value="Agregar Puntos">
                    <br>
                    <span>Strenght: <?=$check_select_char2[4];?></span><br>
                    <span>Agility: <?=$check_select_char2[5];?></span><br>
                    <span>Vitality: <?=$check_select_char2[6];?></span><br>
                    <span>Energy: <?=$check_select_char2[7];?></span><br>
                    <?php
                        if ($check_select_char2[3] > 63 && $check_select_char2[3] < 67) {
                        ?>
                        <span>Command: <?=$check_select_char2[8];?></span><br>
                        <?php
                        }
                        ?>
                    
                </form>
                <?php
            }
            if ($point_to_add != '') {
            $check_select_char = mssql_query("
                select accountid, name, leveluppoint 
                from Character where accountid = '$usuario' and 
                leveluppoint > '0' and Name = '$char_selected'");
            $check_select_char2 = mssql_fetch_row($check_select_char); 
            if ($point_to_add > $check_select_char2[2]) {
                echo 'Error. Points Left: '.$check_select_char2[2].' Return and Fix';
            }else{
            $check_select_char = mssql_query("
                select accountid, name, leveluppoint 
                from Character where accountid = '$usuario' and 
                leveluppoint > '0' and Name = '$char_selected'");
            $check_select_char2 = mssql_fetch_row($check_select_char); 
            $point_to_left = $check_select_char2[2] - $point_to_add;
            switch ($hab) {
                case 'Strength':
                    $Strength = mssql_query("select Strength from Character where accountid = '$usuario' and Name = '$char_selected'");
                    $Strength = mssql_fetch_row($Strength);
                    $Strength[0] = $Strength[0] + $point_to_add;
                    $check_add_points_to_character = mssql_query(
                        "update Character set 
                        leveluppoint = '$point_to_left',
                        Strength = '$Strength[0]' where 
                        accountid = '$usuario' and Name = '$char_selected'");
                    break;
                
                case 'Dexterity':
                    $Dexterity = mssql_query("select Dexterity from Character where accountid = '$usuario' and Name = '$char_selected'");
                    $Dexterity = mssql_fetch_row($Dexterity);
                    $Dexterity[0] = $Dexterity[0] + $point_to_add;
                    $check_add_points_to_character = mssql_query("update Character set leveluppoint = '$point_to_left',Dexterity = '$Dexterity[0]' where accountid = '$usuario' and Name = '$char_selected'");
                    break;
                case 'Vitality':
                    $Vitality = mssql_query("select Vitality from Character where accountid = '$usuario' and Name = '$char_selected'");
                    $Vitality = mssql_fetch_row($Vitality);
                    $Vitality[0] = $Vitality[0] + $point_to_add;
                    $check_add_points_to_character = mssql_query("update Character set leveluppoint = '$point_to_left',Vitality = '$Vitality[0]' where accountid = '$usuario' and Name = '$char_selected'");
                    break;
                case 'Energy':
                    $Energy = mssql_query("select Energy from Character where accountid = '$usuario' and Name = '$char_selected'");
                    $Energy = mssql_fetch_row($Energy);
                    $Energy[0] = $Energy[0] + $point_to_add;
                    $check_add_points_to_character = mssql_query("update Character set leveluppoint = '$point_to_left',Energy = '$Energy[0]' where accountid = '$usuario' and Name = '$char_selected'");
                    break;
                case 'Command':
                    $Leadership = mssql_query("select Leadership from Character where accountid = '$usuario' and Name = '$char_selected'");
                    $Leadership = mssql_fetch_row($Leadership);
                    $Leadership[0] = $Leadership[0] + $point_to_add;
                    $check_add_points_to_character = mssql_query("update Character set leveluppoint = '$point_to_left',Leadership = '$Leadership[0]' where accountid = '$usuario' and Name = '$char_selected'");
                    break;

           
            }
            ?>
            <form action="?user_cp=user" method="post">
            <input type="submit" value="Continue">
            <?php

            $char_selected = '';
            $point_to_add = '';
            $hab = ''; 
            ?>
            </form>
            <?php 

            

            }

            $char_selected = '';
            $point_to_add = '';
            $hab = ''; 
                 
            }
            ?>
        </td>
    </tr>
    <?php
    for ($i=0; $i < $check_select_char1 ; $i++) { 
        ?>

        <?php
    }

    ?>
</table>
    <?php
}

function vault(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $borrar_baul = stripslashes($_REQUEST['borrar']);
    if ($borrar_baul == 'borrar') {
        $delete1 = "ffffffffffffffffffffffffffffffff";
        for ($i=0; $i < 120; $i++) { 
           $delete .= $delete1;
        }
       $borrar_baul = Query("update warehouse set items = 0x".$delete." where AccountID = '$usuario'");
       $borrar_baul = NULL;
    }
    $check_select_char = mssql_query("select accountid, items, money from warehouse where accountid = '$usuario'");
    $select_char1 = mssql_num_rows($check_select_char);
    if ($select_char1 == 1) {
    
    $select_char2 = mssql_fetch_row($check_select_char); 
    $select_char2[1] = bin2hex($select_char2[1]);
    ?>
<style>
    .table_warehouse_top{
        width: 304px;
        height: 57px;
        background-image: url(img/warehouse_top.gif);
    }
    .table_warehouse_left{
        width: 24px;
        height: 480px;
        background-image: url(img/warehouse_left.gif);
    }
    .table_warehouse_bg{
        width: 256px;
        height: 480px;
        background-image: url(img/warehouse_bg.gif);

    }
    .table_warehouse_right{
        width: 24px;
        height: 480px;
        background-image: url(img/warehouse_right.gif);
    }
    .table_warehouse_bottom{
        width: 304px;
        height: 115px;
        background-image: url(img/warehouse_bottom.gif);
    }
</style>
<table width="60%" style="float: left;"><tr><td>
    <table align="center" cellspacing="0" cellpadding="0">
        <tr>
            <td colspan="3" class="table_warehouse_top">
            </td>
        </tr>
        <tr>
            <td class="table_warehouse_left">
            </td>
            <td class="table_warehouse_bg">
            <?=ware();?>
            </td>
            <td class="table_warehouse_right">
            </td>
        </tr>
        <tr>
            <td colspan="3" class="table_warehouse_bottom">
                <?
                $check_money_ware = Query("select money from warehouse where AccountID = '$usuario'");
                $money_ware = Fetch($check_money_ware);
                ?>
                <table style="
                margin-top: -40px;
                margin-left: 76px;
                color: #f00;
                font-family: Copperplate Gothic;">
                    <tr>
                        <td title="Zen en Baul">
                            <b><?=$money_ware[0];?></b>    
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
   </td></tr>
<tr>
    <td>
        <script>

    </script>
    <FORM action="?user_cp=vault" method="post">
        <input type="hidden" name="borrar" value="borrar">
        <input type="submit" value="BORRAR BAUL">
    </FORM>
    </td>
</tr>
</table>
    <?php



    }
}

 
    function ware(){?>


    <table cellspacing="0px" cellpadding="0px" valign=top style="
      float: left; 
      height: 100%;
      width:100%;">
     <tr valign="top"><td valign="top"> 
        
 
      <?
    for ($i=0; $i < 120; $i++) {
    if ($i != 0) {
        $i2++;
     } 
    $usuario = base64_decode($_SESSION['usuario']);
    //$check_select_char = mssql_query("select accountid, items, money from warehouse where accountid = '$usuario'");
    $prefix = Query("select substring(Items,  ($i * 16 + 1) ,1) from warehouse where AccountID='$usuario'");
    $prefix2 = Query("select substring(Items,  ($i * 16 + 10) ,1) from warehouse where AccountID='$usuario'");
    $prefix3 = Query("select substring(Items,  ($i * 16 + 3) ,1) from warehouse where AccountID='$usuario'");
    $prefix4 = Query("select substring(Items,  ($i * 16 + 2) ,1) from warehouse where AccountID='$usuario'");
    $prefix = Fetch($prefix);
    $prefix = bin2hex($prefix[0]);
    $prefix2 = Fetch($prefix2);
    $prefix2 = bin2hex($prefix2[0]);
    $prefix3 = Fetch($prefix3);
    $prefix3 = bin2hex($prefix3[0]);
    $prefix4 = Fetch($prefix4);
    $prefix4 = bin2hex($prefix4[0]);
    $check_select_char = Query("select substring(Items,  ($i * 16 + 1) ,3) from warehouse where AccountID='$usuario'");
    $select_char2 = bin2hex(Fetch($check_select_char)); 

    /*if ($prefix == 'ff') {
        $prefix = 'ff';
    }*/
    //$select_char2[0] = $select_char2[0]);
    //echo $prefix;
    //echo $prefix2[0];
    //$vault = substr($select_char2[0], 0,4);
    //$vault = $select_char2[0];
    //echo $vault;
    //if ($vault != 'ff') {
    /*if (
        $i == 8 || 
        $i == 16 || 
        $i == 24 ||
        $i == 32 ||
        $i == 40 ||
        $i == 48 ||
        $i == 56 ||
        $i == 64 ||
        $i == 72 ||
        $i == 80 ||
        $i == 88 ||
        $i == 96 ||
        $i == 104 ||
        $i == 112 ||
        $i == 120){
        echo '';
    }*/

    
    
    //if ($prefix != ff) {
        if ($i2 == 8) {
            $i2 = 0;
            $i3++;
        }
        if ($i2 < 8) {
            $align = 32*$i2;
            $valign = 32*$i3;

        }
      $prefix = hexdec($prefix);
      $prefix2 = hexdec($prefix2[0]);
      $item_db = Query("select item_x,item_y from webshop_items where item_index = '$prefix' and item_type = '$prefix2'");
      $item = Fetch($item_db);
      $item_x = $item[0]*32;
      $item_y = $item[1]*32;
      $tipo_item = dechex($prefix2);
      $index_item = dechex($prefix);
      $name_item1 = Query("select item_name from webshop_items where item_type = '$prefix2' and item_index = '$prefix'");
      $name_item = Fetch($name_item1);
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-1";}

      if ($prefix4 == '10' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-2";}
      if ($prefix4 == '18' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-3";}
      if ($prefix4 == '20' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-4";}
      if ($prefix4 == '28' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-5";}
      if ($prefix4 == '30' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-6";}
      if ($prefix4 == '38' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-7";}
      if ($prefix4 == '40' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-8";}
      if ($prefix4 == '48' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-9";}
      if ($prefix4 == '50' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-10";}
      if ($prefix4 == '58' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-11";}
      if ($prefix4 == '60' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-12";}
      if ($prefix4 == '68' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-13";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '7') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '23') {$prefix = "$prefix-1";}
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '24') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '14') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '31') {$prefix = "$prefix-1";}

      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-2";}
      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-2";}
      
      echo '
      <table cellspacing="0px" cellpadding="0px" style="
      float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;

      ">
      <style type="text/css">
      :root{
            --bar-color:#ccc;
            /*--fill-size:-100;*/
            --fill-size:0;
        }
        .img_inv{
      border-radius:5px;
      transition: 0.5s all;
        }
        
        .img_inv:hover{
      border-radius: 5px;
    transform: rotate3d(0, 1, 0, 180deg);
    animation-duration: 0.5s;
    animation-timing-function: cubic-bezier(0.44, 0.4, 1, 1);
    animation-delay: 0.5s;
    animation-iteration-count: infinite;
    animation-direction: alternate;
    animation-fill-mode: forwards;
    animation-play-state: running;
    animation-name: fill-bar;
        }
        @keyframes fill-bar {
            to{
                /*transform: translateX(var(--fill-size));*/
                /*transform: translate3d(0px, var(--fill-size), 10px);*/
                transform: rotate3d(0, var(--fill-size), 0, 180deg);

            }
        }
      </style>
      
      
      <tr valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      <td valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      
      <img class="img_inv" title="'.$name_item[0].'" style="
      background-color: #000000a0;
      box-shadow: 0px 0px 2px #d4a262;
      border-radius:5px;"
      width="'.$item_x.'" height="'.$item_y.'" src="items2/'.$prefix2.'/'.$prefix.'.gif">
      </td>
      </tr>
      </table>
      ';
      if (
    $tipo_item == 'd' && $index_item == '20' ||
    $tipo_item == 'd' && $index_item == '21' ||
    $tipo_item == 'd' && $index_item == '22' ||
    $tipo_item == 'd' && $index_item == '23' ||
    $tipo_item == 'd' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '15' ||
    $tipo_item == 'e' && $index_item == '00' ||
    $tipo_item == 'e' && $index_item == '01' ||
    $tipo_item == 'e' && $index_item == '02' ||
    $tipo_item == 'e' && $index_item == '03' ||
    $tipo_item == 'e' && $index_item == '04' ||
    $tipo_item == 'e' && $index_item == '05' ||
    $tipo_item == 'e' && $index_item == '06' ||
    $tipo_item == 'e' && $index_item == '08' ||
    $tipo_item == 'e' && $index_item == '23' ||
    $tipo_item == 'e' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '25' ||
    $tipo_item == 'e' && $index_item == '26' ||
    $tipo_item == 'e' && $index_item == '27' ||
    $tipo_item == 'e' && $index_item == '28' ||
    $tipo_item == 'e' && $index_item == '58' ||
    $tipo_item == 'e' && $index_item == '59' ||
    $tipo_item == 'e' && $index_item == '5a' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '00' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '08'  
    ) {
        $prefix3 = hexdec($prefix3);

          echo '<span style="
          float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      font-size: 12px;
      color: #ffffffaf;
      text-shadow:0px 0px 2px purple;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;"><b>+'.$prefix3.'</b></span>';
      }

        
    //}
    // 
    //}
    }?>
    
    </td>
</tr>
       </table>
       <?
}

function inventory(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $borrar_inv = stripslashes($_REQUEST['borrar']);
    $character = stripslashes($_REQUEST['character']);
    if ($borrar_inv == 'borrar') {
        $delete1 = "ffffffffffffffffffffffffffffffff";
        for ($i=0; $i < 108; $i++) { 
           $delete .= $delete1;
        }
       $borrar_baul = Query("update character set inventory = 0x".$delete." where AccountID = '$usuario' and name = '$character'");
       $borrar_baul = NULL;
    }
    $check_select_char = mssql_query("select accountid, items, money from warehouse where accountid = '$usuario'");
    $select_char1 = mssql_num_rows($check_select_char);
    if ($select_char1 == 1) {
    
    $select_char2 = mssql_fetch_row($check_select_char); 
    $select_char2[1] = bin2hex($select_char2[1]);
    ?>
<style>
    .table_inventory_top{
        width: 304px;
        height: 57px;
        background-image: url(img/warehouse_top.gif);
    }
    .table_inventory_left{
        width: 24px;
        height: 424px;
        background-image: url(img/warehouse_left.gif);
    }
    .table_inventory_left2{
        width: 24px;
        height: 257px;
        background-image: url(img/warehouse_left.gif);
    }
    .table_inventory_left3{
        width: 24px;
        height: 130px;
        background-image: url(img/warehouse_left.gif);
    }
    .table_inventory_bg{
        width: 256px;
        height: 424px;
        background-image: url(img/Equip_back.png);
        background-repeat: no-repeat;
        background-color: #000; 

    }
    .table_inventory_bg2{
        width: 256px;
        height: 257px;
        background-image: url(img/inventory_back.png);
        background-repeat: no-repeat;
        background-color: #000; 

    }
    .table_inventory_bg3{
        width: 256px;
        height: 130px;
        background-image: url(img/personal_shop_back.png);
        background-repeat: no-repeat;
        background-color: #000; 

    }
    .table_inventory_right{
        width: 24px;
        height: 424px;
        background-image: url(img/warehouse_right.gif);
    }
    .table_inventory_right2{
        width: 24px;
        height: 257px;
        background-image: url(img/warehouse_right.gif);
    }
    .table_inventory_right3{
        width: 24px;
        height: 130px;
        background-image: url(img/warehouse_right.gif);
    }
    .table_inventory_bottom{
        width: 304px;
        height: 115px;
        background-image: url(img/warehouse_bottom.gif);
    }
    .table_inventory_bottom2{
        width: 304px;
        height: 115px;
        background-image: url(img/inventory_bottom.gif);
    }
</style>

<table width="60%" style="float: left;">
    <?

    $character = stripslashes($_REQUEST['character']);
    /*echo "$character";*/
    if ($character == '' || $character == NULL) {
     
    $select_char1 = Query("select Name from character where AccountID = '$usuario'");
    $select_char2 = NumRow($select_char1);
    
    ?>
    <tr>
        <td>
            <form action="?user_cp=inventory" method="post">
            <select name="character">
                <? 
                for ($i=0; $i < $select_char2; $i++) { 
                    $select_char = Fetch($select_char1);
                    ?>
                    <option><?=$select_char[0];?></option>
                    <?
                }
                ?>
                
            </select>
            <input type="submit" value="CONTINUAR">
            </form>
        </td>
    </tr>
    <?
    }else{
    ?>
    <tr><td>
        <?
        
       
        ?>
    <table align="center" cellspacing="0" cellpadding="0">
        <tr>
            <td colspan="3" class="table_inventory_top">
                <center>Equipamiento</center>
            </td>
        </tr>
        <tr>
            <td class="table_inventory_left">
            </td>
            <td class="table_inventory_bg">
            <?=equip($character);?>
            </td>
            <td class="table_inventory_right">
            </td>
        </tr>
        <tr>
            <td colspan="3" class="table_inventory_bottom2">
                <?
                $check_money_ware = Query("select money from Character where AccountID = '$usuario' and Name = '$character'");
                $money_ware = Fetch($check_money_ware);
                ?>
                <table style="
                margin-top: -40px;
                margin-left: 76px;
                color: #f00;
                font-family: Copperplate Gothic;">
                    <tr>
                        <td>
                            <!-- <b><?=$money_ware[0];?></b>  -->   
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
   </td></tr>
   <tr>
       <td>
           <table align="center" cellspacing="0" cellpadding="0">
        <tr>
            <td colspan="3" class="table_inventory_top">
                <center>Inventario</center>
            </td>
        </tr>
        <tr>
            <td class="table_inventory_left2">
            </td>
            <td class="table_inventory_bg2">
            <?=inventory_view($character);?>
            </td>
            <td class="table_inventory_right2">
            </td>
        </tr>
        <tr>
            <td colspan="3" class="table_inventory_bottom">
                <?
                $check_money_ware = Query("select money from Character where AccountID = '$usuario' and Name = '$character'");
                $money_ware = Fetch($check_money_ware);
                ?>
                <table style="
                margin-top: -40px;
                margin-left: 76px;
                color: #f00;
                font-family: Copperplate Gothic;">
                    <tr>
                        <td title="Zen">
                            <b><?=$money_ware[0];?></b>    
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
       </td>
   </tr>
   <tr>
       <td>
           <table align="center" cellspacing="0" cellpadding="0">
        <tr>
            <td colspan="3" class="table_inventory_top">
                <center>Tienda Personal</center>
            </td>
        </tr>
        <tr>
            <td class="table_inventory_left3">
            </td>
            <td class="table_inventory_bg3">
            <?=personal_shop_view($character);?>
            </td>
            <td class="table_inventory_right3">
            </td>
        </tr>
        <tr>
            <td colspan="3" class="table_inventory_bottom2">
                <?
                $check_money_ware = Query("select money from warehouse where AccountID = '$usuario'");
                $money_ware = Fetch($check_money_ware);
                ?>
                <table style="
                margin-top: -40px;
                margin-left: 76px;
                color: #f00;
                font-family: Copperplate Gothic;">
                    <tr>
                        <td>
                            <!-- <b><?=$money_ware[0];?></b>  -->   
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
       </td>
   </tr>
   <?
} if ($character != '') {
   

   ?>
<tr>
    <td>
        <script>

    </script>
    <FORM action="?user_cp=inventory" method="post">
        <input type="hidden" name="borrar" value="borrar">
        <input type="hidden" name="character" value="<?=$character;?>">
        <input type="submit" value="BORRAR TODO">
    </FORM>
    </td>
</tr>
<?
}
?>
</table>
    <?php



    }
}

function equip($character){?>


    <table cellspacing="0px" cellpadding="0px" valign=top style="
      float: left;
      height: 100%;
      width:100%;">
     <tr valign="top"><td valign="top"> 
        
 
      <?
    for ($i=0; $i < 12; $i++) {
    if ($i != 0) {
        $i2++;
     } 
    $usuario = base64_decode($_SESSION['usuario']);
    //$check_select_char = mssql_query("select accountid, items, money from character where accountid = '$usuario'");
    $prefix = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from character where AccountID='$usuario' and Name = '$character'");
    $prefix2 = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from character where AccountID='$usuario' and Name = '$character'");
    $prefix3 = Query("select substring(Inventory,  ($i * 16 + 3) ,1) from character where AccountID='$usuario' and Name = '$character'");
    $prefix4 = Query("select substring(Inventory,  ($i * 16 + 2) ,1) from character where AccountID='$usuario' and Name = '$character'");
    $prefix = Fetch($prefix);
    $prefix = bin2hex($prefix[0]);
    $prefix2 = Fetch($prefix2);
    $prefix2 = bin2hex($prefix2[0]);
    $prefix3 = Fetch($prefix3);
    $prefix3 = bin2hex($prefix3[0]);
    $prefix4 = Fetch($prefix4);
    $prefix4 = bin2hex($prefix4[0]);
    $check_select_char = Query("select substring(Inventory,  ($i * 16 + 1) ,3) from character where AccountID='$usuario' and Name = '$character'");
    $select_char2 = bin2hex(Fetch($check_select_char)); 

    /*if ($prefix == 'ff') {
        $prefix = 'ff';
    }*/
    //$select_char2[0] = $select_char2[0]);
    //echo $prefix;
    //echo $prefix2[0];
    //$vault = substr($select_char2[0], 0,4);
    //$vault = $select_char2[0];
    //echo $vault;
    //if ($vault != 'ff') {
    /*if (
        $i == 8 || 
        $i == 16 || 
        $i == 24 ||
        $i == 32 ||
        $i == 40 ||
        $i == 48 ||
        $i == 56 ||
        $i == 64 ||
        $i == 72 ||
        $i == 80 ||
        $i == 88 ||
        $i == 96 ||
        $i == 104 ||
        $i == 112 ||
        $i == 120){
        echo '';
    }*/

    
    
    //if ($prefix != ff) {
        if ($i2 == 8) {
            $i2 = 0;
            $i3++;
        }
        if ($i2 < 8) {
            $align = 32*$i2;
            $valign = 32*$i3;

        }
      $prefix = hexdec($prefix);
      $prefix2 = hexdec($prefix2[0]);
      $item_db = Query("select item_x,item_y from webshop_items where item_index = '$prefix' and item_type = '$prefix2'");
      $item = Fetch($item_db);
      $item_x = $item[0]*32;
      $item_y = $item[1]*32;
      $tipo_item = dechex($prefix2);
      $index_item = dechex($prefix);
      $name_item1 = Query("select item_name from webshop_items where item_type = '$prefix2' and item_index = '$prefix'");
      $name_item = Fetch($name_item1);
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-1";}

      if ($prefix4 == '10' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-2";}
      if ($prefix4 == '18' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-3";}
      if ($prefix4 == '20' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-4";}
      if ($prefix4 == '28' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-5";}
      if ($prefix4 == '30' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-6";}
      if ($prefix4 == '38' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-7";}
      if ($prefix4 == '40' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-8";}
      if ($prefix4 == '48' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-9";}
      if ($prefix4 == '50' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-10";}
      if ($prefix4 == '58' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-11";}
      if ($prefix4 == '60' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-12";}
      if ($prefix4 == '68' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-13";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '7') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '23') {$prefix = "$prefix-1";}
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '24') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '14') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '31') {$prefix = "$prefix-1";}

      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-2";}
      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-2";}
      /*if ($i == 0) {
            $align = 32;
            $valign = 160;
        }*/

        if ($i == 0 && $item_y == 64) {
            $valign = 192;
        }
        if ($i == 0 && $item_y == 96) {
            $valign = 176;
        }
        if ($i == 0 && $item_y == 128) {
            $valign = 160;
        }
        if ($i == 0 && $item_y == 32) {
            $valign = 196;
        }
        if ($i == 0 && $item_x <= 32) {
            $align = 32;
        }
        if ($i == 0 && $item_x == 64) {
            $align = 16;
        }
        
            
        

       /* if ($i == 1) {
            $align = 192;
            $valign = 160;
        }*/

        if ($i == 1 && $item_y == 64) {
            $valign = 192;
        }
        if ($i == 1 && $item_y == 96) {
            $valign = 176;
        }
        if ($i == 1 && $item_y == 128) {
            $valign = 160;
        }
        if ($i == 1 && $item_y == 32) {
            $valign = 196;
        }
        if ($i == 1 && $item_x <= 32) {
            $align = 192;
        }
        if ($i == 1 && $item_x == 64) {
            $align = 176;
        }


        if ($i == 2) {
            $align = 96;
            $valign = 96;
        }
        if ($i == 3) {
            $align = 96;
            $valign = 176;
        }
        if ($i == 4) {
            $align = 96;
            $valign = 328;
        }
        if ($i == 5) {
            $align = 16;
            $valign = 328;
        }
        if ($i == 6) {
            $align = 176;
            $valign = 328;
        }
        if ($i == 7 && $item_x == 160 && $item_y == 64) {
            $align = 112;
            $valign = 24;
        }
        if ($i == 7 && $item_x == 160 && $item_y == 96) {
            $align = 112;
            $valign = 8;
        }
        if ($i == 7 && $item_x == 96 && $item_y == 96) {
            $align = 144;
            $valign = 8;
        }
        if ($i == 7 && $item_x == 128 && $item_y == 96) {
            $align = 144;
            $valign = 8;
        }
        if ($i == 7 && $item_x == 128 && $item_y == 64) {
            $align = 124;
            $valign = 24;
        }
        if ($i == 7 && $item_x == 128 && $item_y == 96) {
            $align = 128;
            $valign = 8;
        }
        if ($i == 7 && $item_x == 64 && $item_y == 96) {
            $align = 152;
            $valign = 16;
        }
        if ($i == 7 && $item_x == 96 && $item_y == 64) {
            $align = 144;
            $valign = 24;
        }

        if ($i == 8 && $item_x == 64 && $item_y == 64) {
            $align = 16;
            $valign = 16;
        }
        if ($i == 8 && $item_x <= 32 && $item_y <= 32) {
            $align = 32;
            $valign = 32;
        }
        if ($i == 9) {
            $align = 48;
            $valign = 128;
        }
        if ($i == 10) {
            $align = 72;
            $valign = 284;
        }
        if ($i == 11) {
            $align = 158;
            $valign = 284;
        }
        if ($item_x == 0) {
            $item_x = 1;
        } 
        if ($item_y == 0) {
            $item_y = 1;
        }
     
      echo '
      <table cellspacing="0px" cellpadding="0px" style="
      float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;

      ">
      
      
      <tr valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      <td valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      <style type="text/css">
      :root{
            --bar-color:#ccc;
            /*--fill-size:-100;*/
            --fill-size:0;
        }
        .img_inv{
      border-radius:5px;
      transition: 0.5s all;
        }
        
        .img_inv:hover{
      border-radius: 5px;
    transform: rotate3d(0, 1, 0, 180deg);
    animation-duration: 0.5s;
    animation-timing-function: cubic-bezier(0.44, 0.4, 1, 1);
    animation-delay: 0.5s;
    animation-iteration-count: infinite;
    animation-direction: alternate;
    animation-fill-mode: forwards;
    animation-play-state: running;
    animation-name: fill-bar;
        }
        @keyframes fill-bar {
            to{
                /*transform: translateX(var(--fill-size));*/
                /*transform: translate3d(0px, var(--fill-size), 10px);*/
                transform: rotate3d(0, var(--fill-size), 0, 180deg);

            }
        }
      </style>
      <img title="'.$name_item[0].'" class="img_inv" 
      width="'.$item_x.'" height="'.$item_y.'" src="items2/'.$prefix2.'/'.$prefix.'.gif">
      </td>
      </tr>
      </table>
      ';
      if (
    $tipo_item == 'd' && $index_item == '20' ||
    $tipo_item == 'd' && $index_item == '21' ||
    $tipo_item == 'd' && $index_item == '22' ||
    $tipo_item == 'd' && $index_item == '23' ||
    $tipo_item == 'd' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '15' ||
    $tipo_item == 'e' && $index_item == '00' ||
    $tipo_item == 'e' && $index_item == '01' ||
    $tipo_item == 'e' && $index_item == '02' ||
    $tipo_item == 'e' && $index_item == '03' ||
    $tipo_item == 'e' && $index_item == '04' ||
    $tipo_item == 'e' && $index_item == '05' ||
    $tipo_item == 'e' && $index_item == '06' ||
    $tipo_item == 'e' && $index_item == '08' ||
    $tipo_item == 'e' && $index_item == '23' ||
    $tipo_item == 'e' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '25' ||
    $tipo_item == 'e' && $index_item == '26' ||
    $tipo_item == 'e' && $index_item == '27' ||
    $tipo_item == 'e' && $index_item == '28' ||
    $tipo_item == 'e' && $index_item == '58' ||
    $tipo_item == 'e' && $index_item == '59' ||
    $tipo_item == 'e' && $index_item == '5a' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '00' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '08'  
    ) {
        $prefix3 = hexdec($prefix3);

          echo '<span style="
          float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      font-size: 12px;
      color: #ffffffaf;
      text-shadow:0px 0px 2px purple;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;"><b>+'.$prefix3.'</b></span>';
      }

        
    //}
    // 
    //}
    }?>
    
    </td>
</tr>
       </table>
       <?
}

function inventory_view($character){?>


    <table cellspacing="0px" cellpadding="0px" valign=top style="
      float: left; 
      height: 100%;
      width:100%;">
     <tr valign="top"><td valign="top"> 
        
 
      <?
    for ($i=12; $i < 76; $i++) {
    
    if ($i != 12) {
        $i2++;
     } 
    $usuario = base64_decode($_SESSION['usuario']);
    //$check_select_char = mssql_query("select accountid, items, money from warehouse where accountid = '$usuario'");
    $prefix = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix2 = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix3 = Query("select substring(Inventory,  ($i * 16 + 3) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix4 = Query("select substring(Inventory,  ($i * 16 + 2) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix = Fetch($prefix);
    $prefix = bin2hex($prefix[0]);
    $prefix2 = Fetch($prefix2);
    $prefix2 = bin2hex($prefix2[0]);
    $prefix3 = Fetch($prefix3);
    $prefix3 = bin2hex($prefix3[0]);
    $prefix4 = Fetch($prefix4);
    $prefix4 = bin2hex($prefix4[0]);
    $check_select_char = Query("select substring(Inventory,  ($i * 16 + 1) ,3) from Character where AccountID='$usuario' and Name = '$character'");
    $select_char2 = bin2hex(Fetch($check_select_char)); 

    /*if ($prefix == 'ff') {
        $prefix = 'ff';
    }*/
    //$select_char2[0] = $select_char2[0]);
    //echo $prefix;
    //echo $prefix2[0];
    //$vault = substr($select_char2[0], 0,4);
    //$vault = $select_char2[0];
    //echo $vault;
    //if ($vault != 'ff') {
    /*if (
        $i == 8 || 
        $i == 16 || 
        $i == 24 ||
        $i == 32 ||
        $i == 40 ||
        $i == 48 ||
        $i == 56 ||
        $i == 64 ||
        $i == 72 ||
        $i == 80 ||
        $i == 88 ||
        $i == 96 ||
        $i == 104 ||
        $i == 112 ||
        $i == 120){
        echo '';
    }*/

    
    
    //if ($prefix != ff) {
        if ($i2 == 8) {
            $i2 = 0;
            $i3++;
        }
        if ($i2 < 8) {
            $align = 32*$i2;
            $valign = 32*$i3;

        }
      $prefix = hexdec($prefix);
      $prefix2 = hexdec($prefix2[0]);
      $item_db = Query("select item_x,item_y from webshop_items where item_index = '$prefix' and item_type = '$prefix2'");
      $item = Fetch($item_db);
      $item_x = $item[0]*32;
      $item_y = $item[1]*32;
      $tipo_item = dechex($prefix2);
      $index_item = dechex($prefix);
      $name_item1 = Query("select item_name from webshop_items where item_type = '$prefix2' and item_index = '$prefix'");
      $name_item = Fetch($name_item1);
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-1";}

      if ($prefix4 == '10' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-2";}
      if ($prefix4 == '18' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-3";}
      if ($prefix4 == '20' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-4";}
      if ($prefix4 == '28' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-5";}
      if ($prefix4 == '30' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-6";}
      if ($prefix4 == '38' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-7";}
      if ($prefix4 == '40' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-8";}
      if ($prefix4 == '48' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-9";}
      if ($prefix4 == '50' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-10";}
      if ($prefix4 == '58' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-11";}
      if ($prefix4 == '60' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-12";}
      if ($prefix4 == '68' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-13";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '7') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '23') {$prefix = "$prefix-1";}
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '24') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '14') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '31') {$prefix = "$prefix-1";}

      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-2";}
      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-2";}
      
      echo '
      <table cellspacing="0px" cellpadding="0px" style="
      float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;

      ">
      
      
      <tr valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      <td title="'.$name_item[0].'" valign=top style="

      
      float:left;
      width:fit-content;
      height:fit-content;
      padding:0px;
      margin:0px;">
      
      <img class="img_inv"  style="
      background-color: #000000a0;
      box-shadow: 0px 0px 2px #d4a262;
      border-radius:5px;"
      width="'.$item_x.'" height="'.$item_y.'" src="items2/'.$prefix2.'/'.$prefix.'.gif">
      </td>
      </tr>
      </table>
      ';
      if (
    $tipo_item == 'd' && $index_item == '20' ||
    $tipo_item == 'd' && $index_item == '21' ||
    $tipo_item == 'd' && $index_item == '22' ||
    $tipo_item == 'd' && $index_item == '23' ||
    $tipo_item == 'd' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '15' ||
    $tipo_item == 'e' && $index_item == '00' ||
    $tipo_item == 'e' && $index_item == '01' ||
    $tipo_item == 'e' && $index_item == '02' ||
    $tipo_item == 'e' && $index_item == '03' ||
    $tipo_item == 'e' && $index_item == '04' ||
    $tipo_item == 'e' && $index_item == '05' ||
    $tipo_item == 'e' && $index_item == '06' ||
    $tipo_item == 'e' && $index_item == '08' ||
    $tipo_item == 'e' && $index_item == '23' ||
    $tipo_item == 'e' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '25' ||
    $tipo_item == 'e' && $index_item == '26' ||
    $tipo_item == 'e' && $index_item == '27' ||
    $tipo_item == 'e' && $index_item == '28' ||
    $tipo_item == 'e' && $index_item == '58' ||
    $tipo_item == 'e' && $index_item == '59' ||
    $tipo_item == 'e' && $index_item == '5a' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '00' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '08'  
    ) {
        $prefix3 = hexdec($prefix3);

          echo '<span style="
          float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      font-size: 12px;
      color: #ffffffaf;
      text-shadow:0px 0px 2px purple;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;"><b>+'.$prefix3.'</b></span>';
      }

        
    //}
    // 
    //}
    }?>
    
    </td>
</tr>
       </table>

       <?
}
function personal_shop_view($character){?>


    <table cellspacing="0px" cellpadding="0px" valign=top style="
      float: left; 
      height: 100%;
      width:100%;">
     <tr valign="top"><td valign="top"> 
        
 
      <?
    for ($i=76; $i < 108; $i++) {
    
    if ($i != 76) {
        $i2++;
     } 
    $usuario = base64_decode($_SESSION['usuario']);
    //$check_select_char = mssql_query("select accountid, items, money from warehouse where accountid = '$usuario'");
    $prefix = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix2 = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix3 = Query("select substring(Inventory,  ($i * 16 + 3) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix4 = Query("select substring(Inventory,  ($i * 16 + 2) ,1) from Character where AccountID='$usuario' and Name = '$character'");
    $prefix = Fetch($prefix);
    $prefix = bin2hex($prefix[0]);
    $prefix2 = Fetch($prefix2);
    $prefix2 = bin2hex($prefix2[0]);
    $prefix3 = Fetch($prefix3);
    $prefix3 = bin2hex($prefix3[0]);
    $prefix4 = Fetch($prefix4);
    $prefix4 = bin2hex($prefix4[0]);
    $check_select_char = Query("select substring(Inventory,  ($i * 16 + 1) ,3) from Character where AccountID='$usuario' and Name = '$character'");
    $select_char2 = bin2hex(Fetch($check_select_char)); 

    /*if ($prefix == 'ff') {
        $prefix = 'ff';
    }*/
    //$select_char2[0] = $select_char2[0]);
    //echo $prefix;
    //echo $prefix2[0];
    //$vault = substr($select_char2[0], 0,4);
    //$vault = $select_char2[0];
    //echo $vault;
    //if ($vault != 'ff') {
    /*if (
        $i == 8 || 
        $i == 16 || 
        $i == 24 ||
        $i == 32 ||
        $i == 40 ||
        $i == 48 ||
        $i == 56 ||
        $i == 64 ||
        $i == 72 ||
        $i == 80 ||
        $i == 88 ||
        $i == 96 ||
        $i == 104 ||
        $i == 112 ||
        $i == 120){
        echo '';
    }*/

    
    
    //if ($prefix != ff) {
        if ($i2 == 8) {
            $i2 = 0;
            $i3++;
        }
        if ($i2 < 8) {
            $align = 32*$i2;
            $valign = 32*$i3;

        }
      $prefix = hexdec($prefix);
      $prefix2 = hexdec($prefix2[0]);
      $item_db = Query("select item_x,item_y from webshop_items where item_index = '$prefix' and item_type = '$prefix2'");
      $item = Fetch($item_db);
      $item_x = $item[0]*32;
      $item_y = $item[1]*32;
      $tipo_item = dechex($prefix2);
      $index_item = dechex($prefix);
      $name_item1 = Query("select item_name from webshop_items where item_type = '$prefix2' and item_index = '$prefix'");
      $name_item = Fetch($name_item1);
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-1";}

      if ($prefix4 == '10' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-2";}
      if ($prefix4 == '18' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-3";}
      if ($prefix4 == '20' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-4";}
      if ($prefix4 == '28' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-5";}
      if ($prefix4 == '30' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-6";}
      if ($prefix4 == '38' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-7";}
      if ($prefix4 == '40' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-8";}
      if ($prefix4 == '48' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-9";}
      if ($prefix4 == '50' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-10";}
      if ($prefix4 == '58' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-11";}
      if ($prefix4 == '60' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-12";}
      if ($prefix4 == '68' && $prefix2 == '14' && $prefix == '11') {$prefix = "$prefix-13";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '7') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '23') {$prefix = "$prefix-1";}
      if ($prefix4 == '8' && $prefix2 == '14' && $prefix == '24') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '14') {$prefix = "$prefix-1";}

      if ($prefix4 == '8' && $prefix2 == '13' && $prefix == '31') {$prefix = "$prefix-1";}

      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '31') {$prefix = "$prefix-2";}
      if ($prefix4 == '08' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-1";}
      if ($prefix4 == '10' && $prefix2 == '12' && $prefix == '30') {$prefix = "$prefix-2";}

      echo '
      <table cellspacing="0px" cellpadding="0px" style="
      float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;

      ">
      
      
      <tr valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      <td title="'.$name_item[0].'" valign=top style="float:left;width:fit-content;height:fit-content;padding:0px;margin:0px;">
      
      <img class="img_inv" style="
      background-color: #000000a0;
      box-shadow: 0px 0px 2px #d4a262;
      border-radius:5px;"
      width="'.$item_x.'" height="'.$item_y.'" src="items2/'.$prefix2.'/'.$prefix.'.gif">
      </td>
      </tr>
      </table>
      ';
      if (
    $tipo_item == 'd' && $index_item == '20' ||
    $tipo_item == 'd' && $index_item == '21' ||
    $tipo_item == 'd' && $index_item == '22' ||
    $tipo_item == 'd' && $index_item == '23' ||
    $tipo_item == 'd' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '15' ||
    $tipo_item == 'e' && $index_item == '00' ||
    $tipo_item == 'e' && $index_item == '01' ||
    $tipo_item == 'e' && $index_item == '02' ||
    $tipo_item == 'e' && $index_item == '03' ||
    $tipo_item == 'e' && $index_item == '04' ||
    $tipo_item == 'e' && $index_item == '05' ||
    $tipo_item == 'e' && $index_item == '06' ||
    $tipo_item == 'e' && $index_item == '08' ||
    $tipo_item == 'e' && $index_item == '23' ||
    $tipo_item == 'e' && $index_item == '24' ||
    $tipo_item == 'e' && $index_item == '25' ||
    $tipo_item == 'e' && $index_item == '26' ||
    $tipo_item == 'e' && $index_item == '27' ||
    $tipo_item == 'e' && $index_item == '28' ||
    $tipo_item == 'e' && $index_item == '58' ||
    $tipo_item == 'e' && $index_item == '59' ||
    $tipo_item == 'e' && $index_item == '5a' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '00' ||
    $tipo_item == 'e' && $index_item == '07' && $prefix4 == '08'  
    ) {
        $prefix3 = hexdec($prefix3);

          echo '<span style="
          float:left;
      width:fit-content;
      height:fit-content;
      position:absolute;
      font-size: 12px;
      color: #ffffffaf;
      text-shadow:0px 0px 2px purple;
      margin-left:'.$align.'px;
      margin-top:'.$valign.'px;"><b>+'.$prefix3.'</b></span>';
      }

        
    //}
    // 
    //}
    }?>
    
    </td>
</tr>
       </table>
       
       <?
}


function status(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);


    $characters = mssql_query("select 
        accountid, 
        name, clevel, class,
        Strength,Dexterity,Vitality,energy,Leadership,
        ResetCount,MasterResetCount ,leveluppoint,pklevel,
        MapNumber,MapPosX,MapPosY 
        from character where accountid = '$usuario'");
    $characters1 = mssql_num_rows($characters);
    //$characters0 = mssql_fetch_row($characters);
      
      ?>
      <style>
        .table_status_main{
        
      text-decoration:none;
    border-style: groove;
    border: double;
    color: #8f7a60;
    box-shadow: 0px 0px 3px red;
    text-shadow: 0px 0px 3px red;
    background: linear-gradient(transparent,black,gray);
    width: 65%;
}
      </style>
      <table align="center" cellspacing="0" cellpadding="0" width="100%">
        <?php
        for ($i=0; $i < $characters1 ; $i++) { 
         $characters0 = mssql_fetch_row($characters);
        ?>
          <tr>
            <?php
            $Class_Char = array(
                0 => 'Dark Wizard',
                    1 => 'Soul Master',
                        2 => 'Grand Master',
                            3 => 'Grand Master',
                16 => 'Dark Knight',
                    17 => 'Blade Knight',
                        18 => 'Blade Master',
                            19 => 'Blade Master',
                32 => 'Fairy Elf',
                    33 => 'Muse Elf',
                        34 => 'High Elf',
                            35 => 'High Elf',
                48 => 'Magic Gladiator',
                    49 => 'Duel Master',
                        50 => 'Duel Master',
                64 => 'Dark Lord',
                    65 => 'Lord Emperor',
                        66 => 'Lord Emperor',
                80 => 'Summoner',
                    81 => 'Bloody Summoner',
                        82 => 'Dimension Master',
                              83 => 'Dimension Master',
                96 => 'Rage Fighter',
                    97 => 'Rage Fighter',
                        98 => 'Fist Master',
                99 => '-----------'
);  
?>
                <style>
                    /*.table_img_char{*/
                   /* background-image: url(class/<?=$Class_Char[$characters0[3]];?>.gif);*/
                    /*background-size: 164px 164px;
                    width: 100%;
                    height: 164px; 
                    background-position: center;
                    background-repeat: no-repeat;
                    }*/
                </style>
              <td class="table_status_main" colspan="2">
               <div ><img src="class/<?=$characters0[3];?>.gif" style="
                    background-size: 164px 164px;
                    width: 164px;
                    height: 164px; 
                    background-position: center;
                    background-repeat: no-repeat;
                    margin-left: 33.3%;
                    background-color: #e5e7e4 ;
               "></div>   
              </td>
          </tr>
          <tr>
              <td class="table_status_main">
               <span><?= name;?>: <?=$characters0[1]?></span>   
              </td>
              <td class="table_status_main">
               <span><?= lvl;?>: <?=$characters0[2]?></span>   
              </td>
          </tr>
          <tr>
            <?php

            if ($characters0[3] >= 0 && $characters0[3] < 100){
                $characters0[3] = $Class_Char[$characters0[3]];}
             
            ?>
              <td class="table_status_main" >
                  <span><?= class_string;?>: <?=$characters0[3]?></span>
              </td>
              <td class="table_status_main" >
                  <span><?= strenght;?>: <?=$characters0[4]?></span>
              </td>
          </tr>
          <tr>
              <td class="table_status_main" >
                  <span>Resets: <?=$characters0[9]?></span>
              </td>
              <td class="table_status_main" >
                  <span><?= agility;?>: <?=$characters0[5]?></span>
              </td>
          </tr>
          <tr>
              <td class="table_status_main" >
                  <span>Master Resets : <?=$characters0[10]?> </span>
              </td>
              <td class="table_status_main" >
                  <span><?= vitality;?>: <?=$characters0[6]?></span>
              </td>
          </tr>
          <tr>
              <td class="table_status_main" >
                  <span><?= points_abi;?>: <?=$characters0[11]?></span>
              </td>
              <td class="table_status_main" >
                  <span><?= energy;?>: <?=$characters0[7]?></span>
              </td>
          </tr>
          <?php
          if ($characters0[3] == 'Dark Lord' ||  $characters0[3] == 'Lord Emperor') {
          
          ?>
          <tr>
            <td class="table_status_main" colspan="2">
                  <span><?= command;?>: <?=$characters0[8]?></span>
              </td>
              
              
          </tr>
          <?php
          }
          if ($_SESSION['lang'] == 'esp') {
             $pk_level = array(
            0 => 'Heroe Nv 3',
            1 => 'Heroe Nv 2',
            2 => 'Heroe Nv 1',
            3 => 'Ciudadano',
            4 => 'Asesino Nv 1',
            5 => 'Asesino Nv 2',
            6 => 'Asesino Nv 3',
            7 => 'Psicopata'
             ); 
          }
          if ($_SESSION['lang'] == 'eng') {
             $pk_level = array(
            0 => 'Hero Lv 3',
            1 => 'Hero Lv 2',
            2 => 'Hero Lv 1',
            3 => 'Commoner',
            4 => 'Person Killer Lv 1',
            5 => 'Person Killer Lv 2',
            6 => 'Person Killer Lv 3',
            7 => 'Phonoman'
             ); 
          }
          
          $characters0[12] = $pk_level[$characters0[12]];
          ?>
          <tr>
              <td class="table_status_main" colspan="2">
                  <span><?= pk_lv;?>: <?=$characters0[12]?></span>
              </td>
              <?php
              if ($characters0[9] == 1) {
                 
              ?>
              <td class="table_status_main">
                  <span><?= marry_name;?>: <?=$characters0[10]?></span>
              </td>
              <?php
          }
          ?>
          </tr>
          <tr>
              <?php
$MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',

    6 => 'Arena',
    7 => 'Atlans',
    8 => 'Tarkan',
    9 => 'Devil Square',
    10 => 'Icarus',
    11 => 'Blood Castle 1',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    18 => 'Blood Castle 1',
    19 => 'Blood Castle 2',
    20 => 'Blood Castle 3',
    21 => 'Blood Castle 4',
    22 => 'Blood Castle 5',
    23 => 'Blood Castle 6',
    24 => 'Kalima 1',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    29 => 'Kalima 6',
    30 => 'Valley Of Loren',
    31 => 'Lands Of Trials',
    32 => 'Devil Square',
    33 => 'Aida',
    34 => 'CryWolf',
    36 => 'Kalima 7',
    37 => 'Kanturu',
    38 => 'Kanturu Ruins',
    39 => 'Kanturu Tower',

    41 => 'Barrack',
    42 => 'Refuge',
    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',
    51 => 'Elbeland',
    52 => 'Blood Castle 8',
    53 => 'Blood Castle 8',
    54 => 'Chaos Castle 7',
    56 => 'Swamp Of Calmness',
    57 => 'Raklion',
    58 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
$characters0map[13] = $MapNumber[$characters0[13]];
              ?>
              <td class="table_status_main" colspan="2" >
                  <span><?= map;?>: <?=$characters0map[13]?></span>
              </td>
          </tr>
          <tr>
              <td class="table_status_main">
                  <span>X <?= map;?>: <?=$characters0[14]?></span>
              </td>
              <td class="table_status_main">
                  <span>Y <?= map;?>: <?=$characters0[15]?></span>
              </td>
          </tr>
          <?php
           /* $characters0[16] -= 2;
            $characters0[17] += 6;*/
                ?>
      <style>

                .table_map{
                    /*background-image: url(maps/<?=$characters0[15];?>.jpg);*/
                    background-size: 256px 256px;
                    width: 256px;
                    height: 256px;
                }
            </style>
          <tr >
            <?php
            
            ?>
              <td colspan="2" width="256" height="256" >
                 <!--<img src="maps/0.jpg">-->
                 <center>
                 <div class="table_map">
                    <img src="maps/<?=$characters0[13];?>.png">
                </div>
                 <div 
                 style="
                 position: relative;
                    float: left;
                    margin-left: <?=$characters0[14]+113;?>px;
                    margin-top: -<?=$characters0[15];?>px;
                    background: transparent;
                    width: 8px;
                    height: 8px;
                    background-image: url(maps/arrow.png);
                    color: #ccc;
                    text-shadow: 0px 0px 2px gold;

                 "><?=$characters0[1]?></div>
                 </center>
              </td>
          </tr>
      <?php } ?>
      </table>
      <?php 
   // echo $characters0[0].'<br>'; 
t_center2();
}

function delete_char(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $select_account_type = mssql_query("select accountlevel from memb_info where accountlevel > '0' and memb___id = '$usuario'");
    $account_type = mssql_num_rows($select_account_type);
    if ($account_type == 0) {
        ?>
<table width="60%" align="left" cellspacing="0" cellpadding="0">
    <tr>
        <td>
            <span><?= note_del;?></span><br>
        </td>
    </tr>
</table>
        <?php
    }else{
    $select_char = mssql_query("select Name from character where accountid = '$usuario'");     
    $select_char1 = mssql_num_rows($select_char);     




    ?>

<table width="60%" align="left" cellspacing="0" cellpadding="0">
    <tr>
        <td><form action="?user_cp=delete_char2" method="post">
            <span><?= select_char;?>:</span><br>
            <select name="personaje">
                <?php 
                for ($i=0; $i < $select_char1; $i++) { 
            $select_char2 = mssql_fetch_row($select_char);     
                    ?>
                    <option name="personaje"><?=$select_char2[0]?></option>
                    <?php
                }
                ?>
            </select>
            <input type="submit" value="<?= continue_string;?>"/>
        </form></td>
    </tr>
</table>
    <?php
    }
   
    
?>
<?php
}

function delete_char2(){
    $personaje = stripslashes($_REQUEST['personaje']);
    $delete_char = mssql_query("select * from character where name = '$personaje'");
    $delete_char1 = mssql_num_rows($delete_char);
    if ($delete_char1 == 1) {
        $borrar = mssql_query("delete from character where name = '$personaje'");
        ?>
        <table width="60%" align="left">
            <tr>
                <td>
            <?php
        echo "Hecho<br>".character." $personaje ".delete_string.";?>";
        ?>
        
        <form action="?user_cp=user" method="post">
            <input type="submit" value="<?= continue_string;?>">
        </form>
                </td>
            </tr>
        </table>
        <?php
    }else{
        ?>
        <table width="60%" align="left">
            <tr>
                <td>
        <?php
        echo 'Error';
        ?>
        <form action="?user_cp=user" method="post">
            <input type="submit" value="<?= continue_string;?>">
        </form>
                </td>
            </tr>
        </table>
        <?php
    }
}

function chg_class(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $select_account_type = mssql_query("select accountlevel from memb_info where accountlevel > '0' and memb___id = '$usuario'");
    $account_type = mssql_num_rows($select_account_type);
    if ($account_type == 0) {
        ?>
<table width="60%" align="left" cellspacing="0" cellpadding="0">
    <tr>
        <td>
            <span><?= note_del;?></span><br>
        </td>
    </tr>
</table>
        <?php
    }else{
    $select_char = mssql_query("select Name,Class from character where accountid = '$usuario'");     
    $select_char1 = mssql_num_rows($select_char);     




    ?>

<table width="60%" align="left" cellspacing="0" cellpadding="0">
    <tr>
        <td><form action="?user_cp=chg_class2" method="post">
            <span><?= select_char;?>:</span><br>
                <?php 
                $character = array(
                0 => 'Dark Wizard',
                    1 => 'Soul Master',
                        2 => 'Grand Master',
                            3 => 'Grand Master',
                16 => 'Dark Knight',
                    17 => 'Blade Knight',
                        18 => 'Blade Master',
                            19 => 'Blade Master',
                32 => 'Fairy Elf',
                    33 => 'Muse Elf',
                        34 => 'High Elf',
                            35 => 'High Elf',
                48 => 'Magic Gladiator',
                    49 => 'Duel Master',
                        50 => 'Duel Master',
                64 => 'Dark Lord',
                    65 => 'Lord Emperor',
                        66 => 'Lord Emperor',
                80 => 'Summoner',
                    81 => 'Bloody Summoner',
                        82 => 'Dimension Master',
                              83 => 'Dimension Master',
                96 => 'Rage Fighter',
                    97 => 'Rage Fighter',
                        98 => 'Fist Master',
                99 => '-----------'
);  
                for ($i=0; $i < $select_char1; $i++) { 
                $select_char2 = mssql_fetch_row($select_char);     
                    ?>
                    <input type="radio" name="personaje" value="<?=$select_char2[0]?>"><?=$select_char2[0]?> - <?=$character[$select_char2[1]]?><br>
                    <input type="hidden" name="clase" value="<?=$select_char2[1]?>">
                    <?php
                }
                ?>
            <input type="submit" value="<?= continue_string;?>"/>
        </form></td>
    </tr>
</table>
    <?php
    }
   
    
?>
<?php

}

function chg_class2(){
    $usuario = base64_decode($_SESSION['usuario']);
    $personaje = stripslashes($_REQUEST['personaje']);
    $clase = stripslashes($_REQUEST['clase']);
    $select_char = mssql_query("select Name, Class from character where accountid = '$usuario' and name = '$personaje'");
    $select_char1 = mssql_num_rows($select_char);
    $select_account_type = mssql_query("select accountlevel from memb_info where accountlevel > '0' and memb___id = '$usuario'");
    $account_type = mssql_num_rows($select_account_type);
    if ($select_char1 > 0 && $account_type > 0) {
        $character = array(
                0 => 'Dark Wizard',
                    1 => 'Soul Master',
                        2 => 'Grand Master',
                            3 => 'Grand Master',
                16 => 'Dark Knight',
                    17 => 'Blade Knight',
                        18 => 'Blade Master',
                            19 => 'Blade Master',
                32 => 'Fairy Elf',
                    33 => 'Muse Elf',
                        34 => 'High Elf',
                            35 => 'High Elf',
                48 => 'Magic Gladiator',
                    49 => 'Duel Master',
                        50 => 'Duel Master',
                64 => 'Dark Lord',
                    65 => 'Lord Emperor',
                        66 => 'Lord Emperor',
                80 => 'Summoner',
                    81 => 'Bloody Summoner',
                        82 => 'Dimension Master',
                              83 => 'Dimension Master',
                96 => 'Rage Fighter',
                    97 => 'Rage Fighter',
                        98 => 'Fist Master',
                99 => '-----------'
);  

        $character1 = array(
                0 => 'Dark Wizard',
                1 => 'Dark Knight',
                2 => 'Fairy Elf',
                3 => 'Magic Gladiator',
                4 => 'Dark Lord',
                5 => 'Summoner'
); 
        ?>
        <form action="?user_cp=chg_class3" method="post">
        <table width="60%" align="left"><tr><td>

   <?=$personaje;?>-<?=$character[$clase]?> -> 
        <select name="clase">
            <?php
            for ($i=0; $i < 6; $i++) {
            
            ?>
            <option name="clase" value="<?=$character1[$i]?>"><?=$character1[$i]?></option>
            <?php
            }?>
        </select>
        <input type="hidden" name="personaje" value="<?=$personaje?>">
        <input type="submit" value="<?= continue_string;?>">
        </td></tr></table>
        </form>
    <?php }
}

function chg_class3(){
    $usuario = base64_decode($_SESSION['usuario']);
    $personaje = stripcslashes($_REQUEST['personaje']);
    $clase = stripslashes($_REQUEST['clase']);
    $select_account_type = mssql_query("select accountlevel from memb_info where accountlevel > '0' and memb___id = '$usuario'");
    $account_type = mssql_num_rows($select_account_type);
    ?>
<table width="60%" align="left"><tr><td>
    <?php
    if ($account_type > 0) {
    switch ($clase) {
        case 'Dark Wizard':
        $clase = 0;
            break;
        case 'Dark Knight':
        $clase = 16;
            break;
        case 'Fairy Elf':
        $clase = 32;
            break;
        case 'Magic Gladiator':
        $clase = 48;
            break;
        case 'Dark Lord':
        $clase = 64;
            break;
        case 'Summoner':
        $clase = 80;
            break;
    }
    $change_class = mssql_query("update character set Class = '$clase' where accountid = '$usuario' and name = '$personaje'");
echo 'Hecho<br> Clase del Personaje '.$personaje.' ha sido cambiada';
?>
<form action="?user_cp=user" method="post">
            <input type="submit" value="<?= continue_string;?>">
        </form>
                </td>
            </tr>
        </table>
<?php



    }
}


function add_skill(){
    
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);
    $personaje = stripslashes($_REQUEST['personaje']);
    $personaje_clase = stripslashes($_REQUEST['class']);
    if ($personaje != NULL) {
        $personaje_clase_check = Query("select class from character where Name = '$personaje'");
        $personaje_clase = Fetch($personaje_clase_check);
        $personaje_clase = $personaje_clase[0];
    }
    $skill_selected_name = stripslashes($_REQUEST['skill_selected_name']);
    $cook = $_SESSION['terminado_skill'];
    if ($cook == true) {
        $personaje = NULL;
        $personaje_clase = NULL;
        $skill_selected_name = NULL;
         //echo "OPERACION COMPLETADA";
        ?><script>
    function mostraralerta(){
    alert('OPERACION COMPLETADA');
    }
    window.onload=mostraralerta();
    </script><?php
         $_SESSION['terminado_skill'] = NULL;
         $cook = NULL;
    }
    if ($personaje == '') {
    $personaje = Query("select Name,class from Character where AccountID = '$usuario'");
    $personaje_count = NumRow($personaje);
        ?>
        <form action="?user_cp=add_skill" method="post">
       
            <select name="personaje" value="<?=$personaje1[0]?>"
                style="
                background: transparent;
                width: 100%;
                padding-top: 20px;
                padding-bottom: 20px;
                text-align: center;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                "> 
                 <?php 
        
        for ($i=0; $i < $personaje_count; $i++) {
            $personaje1 = Fetch($personaje);?>
                <option name="personaje" value="<?=$personaje1[0]?>"><?=$personaje1[0]?></option>
                <?     }
        ?>
            </select> <br>
            
        <center>
        <input style="
                background: #000000a0;
                width: 50%;
                margin: auto;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align: center;
                /*border-image: url(img/border.png) 4 stretch;*/
                box-shadow: 0px 0px 15px #8f7a60;
                border-top: 0px solid #8f7a60; 
                border-bottom: 0px solid #8f7a60; 
                border-right: 0px solid #8f7a60; 
                border-left: 0px solid #8f7a60; 
                font-family: Secret Service Typewriter;
                color: #8f7a60;
                text-shadow: 0px 0px 5px #8f7a60;
                " type="submit" value="<?= select_string;?>"></center> 
        </form>
    <?php  }
    elseif ($personaje != '' && $skill_selected_name == '' && $skill_selected_id == '') {
        
        require('classes.php');
        ?>
        <form action="?user_cp=add_skill" method="post">
        <center>
    <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px rgba(255,255,100,0.5);"
        ><?=$personaje?></span>
        <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px rgba(255,255,100,0.5);"
        ><?=$class[$personaje_clase]?></span>
    </center>
        <?php

        //echo $class[$personaje_clase];
        for ($i=0; $i < 60; $i++) { 
        $skills_tree = Query("select substring(MagicList,  ($i * 3 + 1) ,3) from Character where AccountID='$usuario' and Name = '$personaje'");
        $skills_tree = Fetch($skills_tree);
        $skills_tree = bin2hex($skills_tree[0]);
        //echo $skills_tree.'<br>';
        }
        for ($i=0; $i < 6; $i++) {
        ?>
        <input type="radio" name="skill_selected_name" value="<?=$skill[$i]?>"><?=$skill_name[$skill[$i]]?><br>
<!--        <input type="hidden" name="skill_selected_id" value="<?=$skill[$i]?>"><br>-->
        <?php
            }
        ?>
        <input type="hidden" name="personaje" value="<?=$personaje?>">
        <input type="submit" value="<?= add_skill;?>">
        </form>
 <?   }
 //echo "$skill_selected_name<br><br>";
 if ($personaje != '' && $skill_selected_name != '') {
    for ($i=0; $i < 60; $i++) { 
   
    $skills_tree = Query("select substring(MagicList,  ($i * 3 + 1) ,3) from Character where AccountID='$usuario' and Name = '$personaje'");
    $skills_tree = Fetch($skills_tree);
    $skills_tree = bin2hex($skills_tree[0]);
    
    if ($skill_selected_name != NULL && $skills_tree == 'ff00ff' || $skills_tree == 'ff0000') {
        

        $skills_tree = str_replace('ff00ff', $skill_selected_name, $skills_tree);
        $skills_tree = str_replace('ff0000', $skill_selected_name, $skills_tree);
        $skill_selected_name = NULL;

    }

    $skills_tree_modificado .= $skills_tree;
    }
    
    //echo "$skills_tree_modificado";
    $query = Query("update character set MagicList = 0x".$skills_tree_modificado." where AccountID = '$usuario' and name = '$personaje'");
    if ($query == 1){
    $_SESSION['terminado_skill'] = true;
    header('Location: ?user_cp=add_skill');
    }
    if ($query == 0){
        ?>
        <script>
    function mostraralerta(){
    alert('OPERACION INTERRUPIDA - ERROR EN LA OPERACION');
    }
    window.onload=mostraralerta();
        </script>
    <?php
    echo "<a href=?user_cp=add_skill><?= home;?></a>";
    }
 }

    


    t_center2();
}
function vip($vip){
    if ($_SESSION['lang'] == 'esp') {
        switch ($vip) {
        case '0':
            return "Usuario Normal";
            break;
        
        case '1':
            return "VIP Normal";
            break;

        case '2':
            return "VIP Premium";
            break;

        case '3':
            return "VIP Gold";
            break;
    }
    }
    if ($_SESSION['lang'] == 'eng') {
        switch ($vip) {
        case '0':
            return "Normal User";
            break;
        
        case '1':
            return "Normal VIP";
            break;

        case '2':
            return "Premium VIP";
            break;

        case '3':
            return "Gold VIP";
            break;
    }
    }
    
}

function top_bar($usuario,$page,$align){
    ?>
    <table width="70%" align="left">
        <tr>
            <td>
    <? 
    $vip_check = Query("select accountlevel, accountexpiredate from memb_info where memb___id = '$usuario'");
    $vip = Fetch($vip_check);
    $viplevel = vip($vip[0]);
     ?>
    <span style="display: block; 
        background: linear-gradient(black,rgba(255,0,0,0.5),black);
        text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px 10px rgba(255,255,100,0.5);
        text-align: <?=$align?>;
        background-image: url('img/back_box_top.gif');
        border-style: groove;
        border-image: url(img/border.png) 4 stretch;

        "
        ><? 
        echo user.": $usuario <br>";
        if ($vip[0] == 3) {$color_vip = 'gold';}
        if ($vip[0] == 2) {$color_vip = 'steelblue';}
        if ($vip[0] == 1) {$color_vip = 'palegreen';}
        if ($vip[0] > 0) {echo "<span style=\"color: $color_vip ;\">$viplevel</span>"; } if ($vip[0] == 0) {echo "<span>$viplevel</span>"; }
        if ($vip[0] > 0) {echo " - ".end.": $vip[1]"; }
        ?></span>
    <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px 10px rgba(255,255,100,0.5);
        text-align: <?=$align?>;
        background-image: url('img/back_box_top.gif');
        border-style: groove;
        background-size: cover;
        border-image: url(img/border.png) 4 stretch;
        mix-blend-mode: luminosity;
        letter-spacing: 10px;
        "
        ><?=page($page);?>
        </span>
    </td>
</tr>
        </table>
    
    <?php
}

function page($page){
    if ($_SESSION['lang'] == 'esp') {
       switch ($page) {
        case 'ADD_POINTS':
        $page = 'AGREGAR PUNTOS';
           return $page;
            break;
        case 'RESET':
        $page = 'RESETS';
           return $page;
            break;
        case 'MRESET':
        $page = 'MASTER RESETS';
           return $page;
            break;
        case 'VAULT':
        $page = 'BAUL';
           return $page;
            break;
        case 'INVENTORY':
        $page = 'INVENTARIO';
           return $page;
            break;
        case 'STATUS':
        $page = 'ESTADO';
           return $page;
            break;
        case 'DELETE_CHAR':
        $page = 'BORRAR PERSONAJE';
           return $page;
            break;
        case 'ADD_SKILL':
        $page = 'AGREGAR SKILLS';
           return $page;
            break;
        case 'BUY_VIP':
        $page = 'V.I.P.';
           return $page;
            break;
        case 'WEBSHOP':
        $page = 'TIENDA WEB';
           return $page;
            break;
        case 'VOTE':
        $page = 'VOTAR';
           return $page;
            break;
        case 'DONATE':
        $page = 'DONAR';
           return $page;
            break;
        case 'ADD_SEED_IN_ITEMS':
        $page = 'AGREGAR SEEDS A ITEMS';
           return $page;
            break;
        case 'CHG_CLASS':
        $page = 'CAMBIAR CLASE';
           return $page;
            break;
        case 'RANKING':
        $page = 'RANKING';
           return $page;
            break;
        case 'CHAT':
        $page = 'AREA DE CHAT';
           return $page;
            break;
        case 'C_CREDITS':
        $page = 'CANJEAR POR CREDITOS';
           return $page;
            break;
    } 
    }
    if ($_SESSION['lang'] == 'eng') {
       switch ($page) {
        case 'ADD_POINTS':
        $page = 'ADD POINTS';
           return $page;
            break;
        case 'RESET':
        $page = 'RESETS';
           return $page;
            break;
        case 'MRESET':
        $page = 'MASTER RESETS';
           return $page;
            break;
        case 'VAULT':
        $page = 'WAREHOUSE';
           return $page;
            break;
        case 'INVENTORY':
        $page = 'INVENTARY';
           return $page;
            break;
        case 'STATUS':
        $page = 'STATUS';
           return $page;
            break;
        case 'DELETE_CHAR':
        $page = 'DELETE CHARACTER ';
           return $page;
            break;
        case 'ADD_SKILL':
        $page = 'ADD SKILLS';
           return $page;
            break;
        case 'BUY_VIP':
        $page = 'V.I.P.';
           return $page;
            break;
        case 'WEBSHOP':
        $page = 'WEBSHOP';
           return $page;
            break;
        case 'VOTE':
        $page = 'VOTE';
           return $page;
            break;
        case 'DONATE':
        $page = 'DONATE';
           return $page;
            break;
        case 'ADD_SEED_IN_ITEMS':
        $page = 'ADD SEED IN ITEM';
           return $page;
            break;
        case 'CHG_CLASS':
        $page = 'CHANGE CLASS';
           return $page;
            break;
        case 'RANKING':
        $page = 'RANKING';
           return $page;
            break;
        case 'CHAT':
        $page = 'CHAT AREA';
           return $page;
            break;
        case 'C_CREDITS':
        $page = 'CHANGE BY CREDITS';
           return $page;
            break;
    } 
    }
    
}
function c_credits(){
    $usuario = base64_decode($_SESSION['usuario']);
top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
t_center1(70,left);
?>
<span>PARA CANJEAR: <BR>
    ES NECESARIO ENVIAR UN MENSAJE DE TEXTO CON LA PALABRA:
    CREDITOS AL <?=num_daopay;?> Y SE ENVIARA UN CODIGO<BR>
    QUE INGRESARA EN ESTA SECCION PARA RECIBIR LOS CREDITOS<BR>
    <BR>
    <BLOCKQUOTE>NOTA: LOS PRECIOS PUEDEN VARIAR SEGUN EL PAIS</BLOCKQUOTE>
    <BR>
    <input type="text" name="tlf" placeholder="Codigo Pais Ej: +58">
    <input type="number" name="tlf" placeholder="Numero Telefonico Ej: 000-1234567">
</span>
<?
t_center2();

}

function donate(){
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);

}

function maps(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);

    //
    ?>
    <table width="70%" align="left">
<tr >
            <?php
            
            ?>
              <td colspan="2" width="200" height="200" >
                 <!--<img src="maps/0.jpg">-->
                 <?php



                 for ($i=0; $i < 64; $i++) { 
                 /*if ($i == 5 || 
                    $i == 35 || 
                    $i == 40 || 
                    $i == 43 ||
                    $i == 44 || 
                    $i == 52 ||
                    $i == 53 ||
                    $i == 55 ||
                    $i == 59 ||
                    $i == 60 ||
                    $i == 61 ||
                    $i == 62
                ) {
                    
                     $i++;
                 }*/
                 $i == 5 ? $i++ : '';
                 $i == 9 ? $i++ : '';
                 $i == 12 ? $i++ : '';
                 $i == 13 ? $i++ : '';
                 $i == 14 ? $i++ : '';
                 $i == 15 ? $i++ : '';
                 $i == 16 ? $i++ : '';
                 $i == 17 ? $i++ : '';
                 $i == 53 ? $i++ : '';
                 $i == 19 ? $i++ : '';
                 $i == 20 ? $i++ : '';
                 $i == 21 ? $i++ : '';
                 $i == 22 ? $i++ : '';
                 $i == 23 ? $i++ : '';
                 $i == 54 ? $i++ : '';
                 $i == 25 ? $i++ : '';
                 $i == 26 ? $i++ : '';
                 $i == 27 ? $i++ : '';
                 $i == 28 ? $i++ : '';
                 $i == 29 ? $i++ : '';
                 $i == 36 ? $i++ : '';
                 $i == 32 ? $i++ : '';
                 $i == 35 ? $i++ : '';
                 $i == 36 ? $i++ : '';
                 $i == 40 ? $i++ : '';
                 $i == 43 ? $i++ : '';
                 $i == 44 ? $i++ : '';
                 $i == 45 ? $i++ : '';
                 $i == 46 ? $i++ : '';
                 $i == 47 ? $i++ : '';
                 $i == 48 ? $i++ : '';
                 $i == 49 ? $i++ : '';
                 $i == 50 ? $i++ : '';
                 $i == 52 ? $i++ : '';
                 $i == 53 ? $i++ : '';
                 $i == 54 ? $i++ : '';
                 $i == 55 ? $i++ : '';
                 $i == 58 ? $i++ : '';
                 $i == 59 ? $i++ : '';
                 $i == 60 ? $i++ : '';
                 $i == 61 ? $i++ : '';
                 $i == 62 ? $i++ : '';
                 $i == 63 ? $i++ : '';
                 /*if ($i == 36) {
                       $i = 37;
                    }
                if ($i == 53) {
                       $i = 54;
                    }
                    if ($i == 60) {
                       $i = 63;
                    }*/


$MapNumber = array(
    0 => 'Lorencia',
    1 => 'Dungeon',
    2 => 'Devias',
    3 => 'Noria',
    4 => 'Lost Tower',
    6 => 'Stadium',
    7 => 'Atlans',
    8 => 'Tarkan',

    9 => 'Devil Square',
    32 => 'Devil Square',

    10 => 'Icarus',

    11 => 'Blood Castle',
    12 => 'Blood Castle 2',
    13 => 'Blood Castle 3',
    14 => 'Blood Castle 4',
    15 => 'Blood Castle 5',
    16 => 'Blood Castle 6',
    17 => 'Blood Castle 7',
    53 => 'Blood Castle 8',

    18 => 'Chaos Castle',
    19 => 'Chaos Castle 2',
    20 => 'Chaos Castle 3',
    21 => 'Chaos Castle 4',
    22 => 'Chaos Castle 5',
    23 => 'Chaos Castle 6',
    54 => 'Chaos Castle 7',

    24 => 'Kalima',
    25 => 'Kalima 2',
    26 => 'Kalima 3',
    27 => 'Kalima 4',
    28 => 'Kalima 5',
    29 => 'Kalima 6',
    36 => 'Kalima 7',

    30 => 'Valley Of Loren',
    31 => 'Lands Of Trials',
    
    33 => 'Aida',
    34 => 'CryWolf',
    
    37 => 'Kanturu',
    38 => 'Kanturu Ruins',
    39 => 'Kanturu Tower',

    41 => 'Barracks',
    42 => 'Refuge',

    45 => 'Illusion Temple 1',
    46 => 'Illusion Temple 2',
    47 => 'Illusion Temple 3',
    48 => 'Illusion Temple 4',
    49 => 'Illusion Temple 5',
    50 => 'Illusion Temple 6',

    51 => 'Elbeland', 
    56 => 'Swamp Of Calmness',
    57 => 'Raklion',
    58 => 'Raklion Boss',
    63 => 'Santa Town',
    64 => 'Vulcanus'
   );
                 ?>
                 <style type="text/css">
                     .imgen{
                        width: 100px;
                        transition: 1s; 
                        mix-blend-mode: lighten;
                     }
                     .imgen:hover{
                        width: 100%;
                        transition: 1s;
                        mix-blend-mode: initial;
                        

                     }
                 </style>
                 <center>
                 <div class="table_map">
                    <div class="imgen"><?=$MapNumber[$i]?></div><br>
                    <img src="maps/<?=$i;?>.png" class="imgen">
                </div>
                </div>
                </center>
               <?php  
}
               ?>
              </td>
          </tr>
      <?php  ?>
      </table>
<?php
}


function webshop(){
    
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);
    require_once('webshop.php');
    ?>
    
<?php
    t_center2();
}


function buy_vip(){
    $usuario = base64_decode($_SESSION['usuario']);
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    $Query = Query("select accountlevel from memb_info where memb___id = '$usuario'");
    $Query1 = NumRow($Query);
    $Query2 = Fetch($Query);
    t_center1(60,left);
    ?>
    <span>PARA COMPRAR V.I.P.<br>
        <?php
        
        ?>
        <blockquote>
            <strong>
        PARA COMPRAR V.I.P 1 POR ESTE MEDIO SIN PAGOS MONETARIOS ELECTRONICOS
        DEBERAS CUMPLIR CON LOS SIGUIENTES CONDICIONES
    </strong>
    </blockquote>
    <ul>
        <li>5000 RESETS</li>
        <li>500 MASTER RESETS</li>
        <li>2.000.000.000 Zen</li>
        <li>5 +30 Jewel Of Bless</li>
        <li>5 +30 Jewel Of Soul</li>
        <li>5 Jewel Of Harmony</li>
        <li>5 Jewel Of Guardian</li>
        <li>5 Jewel Of Life</li>
        <li>5 Jewel Of Chaos</li>
    </ul>
    <CENTER>
    <form action="?user_cp=buy_vip1" method="post">
        <input type="hidden" name="vip" value="free">
        <input type="submit" value="COMPROBAR">
    </form>
    </CENTER>
    <blockquote>
            <strong>
        PARA COMPRAR V.I.P USANDO METODO DE PAGO ELECTRONICO
        
    

    </strong>
    </blockquote>
    <table border="1">
        <TR>
            <TD colspan="8" align="center">PAYPAL - WESTERN UNION - BINANCE</TD>
        </TR>
        <TR>
            <TD colspan="8" align="center">VENEZUELA</TD>
        </TR>
        <TR>
            <TD colspan="8" align="center"></TD>
        </TR>
        <tr>
            <td rowspan="2">V.I.P.</td>
            <TD rowspan="2">DURACION</TD>
            <TD>COSTO</TD>
            <TD>COSTO</TD>
            <TD>COSTO</TD>
            <TD>&nbsp;</TD>
        </tr>
        <tr>
            <TD>USD</TD>
            <TD>EUR</TD>
            <TD>BS.D</TD>
            <TD>&nbsp;</TD>
        </tr>
        <tr>
            <td>VIP 1</td>
            <td>90 DIAS</td>
            <td><?=vip1_90?></td>
            <td><?=usd_to_eur * vip1_90?></td>
            <td><?=bsd_to_usd * vip1_90?></td>
            <td>
                <form action="?user_cp=buy_vip1" method="post">
                <input type="hidden" name="vip" value="vip1_90">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 1</td>
            <td>180 DIAS</td>
            <td><?=vip1_180?></td>
            <td><?=usd_to_eur * vip1_180?></td>
            <td><?=bsd_to_usd * vip1_180?></td>
            <td>
                <form action="?user_cp=buy_vip1" method="post">
                <input type="hidden" name="vip" value="vip1_180">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 1</td>
            <td>365 DIAS</td>
            <td><?=vip1_365?></td>
            <td><?=usd_to_eur * vip1_365?></td>
            <td><?=bsd_to_usd * vip1_365?></td>
            <td>
                <form action="?user_cp=buy_vip1" method="post">
                <input type="hidden" name="vip" value="vip1_365">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 1</td>
            <td>INDEFINIDO</td>
            <td><?=vip1_inf?></td>
            <td><?=usd_to_eur * vip1_inf?></td>
            <td><?=bsd_to_usd * vip1_inf?></td>
            <td>
                <form action="?user_cp=buy_vip1" method="post">
                <input type="hidden" name="vip" value="vip1_inf">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <TR><TD colspan="6">&nbsp;</TD></TR>
        <tr>
            <td>VIP 2</td>
            <td>90 DIAS</td>
            <td><?=vip2_90?></td>
            <td><?=usd_to_eur * vip2_90?></td>
            <td><?=bsd_to_usd * vip2_90?></td>
            <td>
                <form action="?user_cp=buy_vip2" method="post">
                <input type="hidden" name="vip" value="vip2_90">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>

        <tr>
            <td>VIP 2</td>
            <td>180 DIAS</td>
            <td><?=vip2_180?></td>
            <td><?=usd_to_eur * vip2_180?></td>
            <td><?=bsd_to_usd * vip2_180?></td>
            <td>
                <form action="?user_cp=buy_vip2" method="post">
                <input type="hidden" name="vip" value="vip2_180">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 2</td>
            <td>365 DIAS</td>
            <td><?=vip2_365?></td>
            <td><?=usd_to_eur * vip2_365?></td>
            <td><?=bsd_to_usd * vip2_365?></td>
            <td>
                <form action="?user_cp=buy_vip2" method="post">
                <input type="hidden" name="vip" value="vip2_365">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 2</td>
            <td>INDEFINIDO</td>
            <td><?=vip2_inf?></td>
            <td><?=usd_to_eur * vip2_inf?></td>
            <td><?=bsd_to_usd * vip2_inf?></td>
            <td>
                <form action="?user_cp=buy_vip2" method="post">
                <input type="hidden" name="vip" value="vip2_inf">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <TR><TD colspan="6">&nbsp;</TD></TR>
        <tr>
            <td>VIP 3</td>
            <td>90 DIAS</td>
            <td><?=vip3_90?></td>
            <td><?=usd_to_eur * vip3_90?></td>
            <td><?=bsd_to_usd * vip3_90?></td>
            <td>
                <form action="?user_cp=buy_vip3" method="post">
                <input type="hidden" name="vip" value="vip3_90">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>

        <tr>
            <td>VIP 3</td>
            <td>180 DIAS</td>
            <td><?=vip3_180?></td>
            <td><?=usd_to_eur * vip3_180?></td>
            <td><?=bsd_to_usd * vip3_180?></td>
            <td>
                <form action="?user_cp=buy_vip3" method="post">
                <input type="hidden" name="vip" value="vip3_180">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 3</td>
            <td>365 DIAS</td>
            <td><?=vip3_365?></td>
            <td><?=usd_to_eur * vip3_365?></td>
            <td><?=bsd_to_usd * vip3_365?></td>
            <td>
                <form action="?user_cp=buy_vip3" method="post">
                <input type="hidden" name="vip" value="vip3_365">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
        <tr>
            <td>VIP 3</td>
            <td>INDEFINIDO</td>
            <td><?=vip3_inf?></td>
            <td><?=usd_to_eur * vip3_inf?></td>
            <td><?=bsd_to_usd * vip3_inf?></td>
            <td>
                <form action="?user_cp=buy_vip3" method="post">
                <input type="hidden" name="vip" value="vip3_inf">
                <input type="submit" value="COMPRAR">
                </form>
            </td>
        </tr>
    </table>
    </span>
    <?php
    t_center2();
}

function buy_vip1(){
    $usuario = base64_decode($_SESSION['usuario']);
    $type_vip = stripslashes($_REQUEST['vip']);
    $name = stripslashes($_REQUEST['char']);
    $comprobar_acc = stripslashes($_REQUEST['comprobar_acc']);
    $acc_vip = stripslashes($_REQUEST['vip1_1']);
    $select_acc = Query("select memb___id, accountlevel from memb_info where memb___id = '$usuario' and accountlevel > 0");
    $acc_comprobar = NumRow($select_acc);
    if ($acc_comprobar > 0) {

        //header('Location: ?user_cp=user');
    }
    t_center1(60,left);
    switch ($type_vip) {
        case 'free':  
    $select_acc = Query("select memb___id, accountlevel from memb_info where memb___id = '$usuario'");
    $select_char = Query("select Name,ResetCount,MasterResetCount,Money from Character where AccountID = '$usuario'");
    
    $acc1 = NumRow($select_acc);
    $char1 = NumRow($select_char);
        echo '<ul>
        <li>5000 RESETS</li>
        <li>500 MASTER RESETS</li>
        <li>2.000.000.000 Zen</li>
        <li>5 +30 Jewel Of Bless</li>
        <li>5 +30 Jewel Of Soul</li>
        <li>5 Jewel Of Harmony</li>
        <li>5 Jewel Of Guardian</li>
        <li>5 Jewel Of Life</li>
        <li>5 Jewel Of Chaos</li>
    </ul>';
        echo '<span>SELECCIONA EL PERSONAJE QUE QUIERES COMPROBAR</span><BR>' ;
        ?>
        <form action="?user_cp=buy_vip1" method="post">
        <?php
        for ($i=0; $i < $char1; $i++) { 
            $char2 = Fetch($select_char);
            ?>
            <input type="radio" name="char" value="<?=$char2[0]?>"/><?=$char2[0]?><br>
            <input type="hidden" name="comprobar_acc" value="true"/>
       <?php 
   }
        ?>
        <input type="submit" value="COMPROBAR">
        </form>
        <?php
            break;
        case 'vip1_90':    
        echo $type_vip;
            break;
        case 'vip1_180':    
        echo $type_vip;
            break;
        case 'vip1_365':    
        echo $type_vip;
            break;
    }

    switch ($comprobar_acc) {
        case 'true':
        $name = stripslashes($_REQUEST['char']);


        $select_acc = Query("select memb___id, accountlevel from memb_info where memb___id = '$usuario'");
        $select_char = Query("select Name,ResetCount,MasterResetCount,Money from Character where AccountID = '$usuario' and Name = '$name'");

        for ($i=12; $i < 96; $i++) { 
            $select_inv1 = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from Character where AccountID='$usuario' and Name = '$name'");
            $select_inv2 = Query("select substring(Inventory,  ($i * 16 + 2) ,1) from Character where AccountID='$usuario' and Name = '$name'");
            $select_inv3 = Query("select substring(Inventory,  ($i * 16 + 3) ,1) from Character where AccountID='$usuario' and Name = '$name'");
            $select_inv4 = Query("select substring(Inventory,  ($i * 16 + 1) ,3) from Character where AccountID='$usuario' and Name = '$name'");
            $select_inv5 = Query("select Money from Character where AccountID='$usuario' and Name = '$name'");
            $select_inv6 = Query("select ResetCount,MasterResetCount from Character where AccountID='$usuario' and Name = '$name'");
            $inv1 = Fetch($select_inv1);
            $inv2 = Fetch($select_inv2);
            $inv3 = Fetch($select_inv3);
            $inv4 = Fetch($select_inv4);
            $inv5 = Fetch($select_inv5);
            $inv6 = Fetch($select_inv6);

            $inv1[0] = bin2hex($inv1[0]);
            $inv2[0] = bin2hex($inv2[0]);
            $inv3[0] = bin2hex($inv3[0]);
            $inv4[0] = bin2hex($inv4[0]);

            if ($inv4[0] == obj0) {
                $obj0_count += 1;
            }
            if ($inv4[0] == obj1) {
                $obj1_count += 1;
            }
            if ($inv5[0] == obj2) {
                $obj2_count = 2000000000;
            }else{
                $obj2_count = $inv5[0];
            }
            if ($inv4[0] == obj3) {
                $obj3_count += 1;
            }
            if ($inv4[0] == obj4) {
                $obj4_count += 1;
            }
            if ($inv4[0] == obj5) {
                $obj5_count += 1;
            }
            if ($inv4[0] == obj6) {
                $obj6_count += 1;
            }
            if ($inv6[0] == obj7) {
                $obj7_count = 5000;
            }else{
                $obj7_count = $inv6[0];
            }
            if ($inv6[1] == obj8) {
                $obj8_count = 500;
            }else{
                $obj8_count = $inv6[1];
            }
            //echo $inv4[0].'---<br>';
        }
        
        $acc1 = NumRow($select_acc);
        $char1 = NumRow($select_char);
        $inv[0] = bin2hex($inv[0]);
        ?>
        <ul>
            <blockquote><img src="img/warning.gif"> NOTA: POR SU SEGURIDAD ES RECOMENDABLE QUE EN SU INVENTARIO ESTEN SOLO Y EXCLUSIVAMENTE LOS OBJETOS QUE REQUIERE PARA HACER ESTA OPERACION... YA QUE EL INVENTARIO PUEDE SUFRIR DAÑOS O PERDIDAS.. AT: <?=Admin?> (ADMIN)</blockquote>
            <li><img src="items/<?=obj0?>.gif">Jewell Of Soul (<?=$obj0_count?>/5) 
                <? if ($obj0_count >= 5) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li><img src="items/<?=obj1?>.gif">Jewell Of Bless (<?=$obj1_count?>/5) 
                <? if ($obj1_count >= 5) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li><img src="items/<?=obj2?>.gif">Zen (<?=$obj2_count?>/2000000000) 
                <? if ($obj2_count >= 2000000000) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li><img src="items/<?=obj3?>.gif">Jewell Of Harmony (<?=$obj3_count?>/5) 
                <? if ($obj3_count >= 5) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li><img src="items/<?=obj4?>.gif">Jewell Of Guardian (<?=$obj4_count?>/5) 
                <? if ($obj4_count >= 5) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li><img src="items/<?=obj5?>.gif">Jewell Of Life (<?=$obj5_count?>/5) 
                <? if ($obj5_count >= 5) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li><img src="items/<?=obj6?>.gif">Jewell Of Chaos (<?=$obj6_count?>/5) 
                <? if ($obj6_count >= 5) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li>Resets (<?=$obj7_count?>/5000) 
                <? if ($obj7_count >= 5000) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
            <li>Master Resets (<?=$obj8_count?>/500) 
                <? if ($obj8_count >= 500) {
    echo '<img src="img/success.gif">';
                }else{
    echo '<img src="img/warning.gif">';
                }?>
            </li>
        </ul>
        <?php
        if (
        $obj0_count >= 5 &&
        $obj1_count >= 5 &&
        $obj2_count >= 2000000000 &&
        $obj3_count >= 5 &&
        $obj4_count >= 5 &&
        $obj5_count >= 5 &&
        $obj6_count >= 5 &&
        $obj7_count >= 5000 &&
        $obj8_count >= 500)
         { ?>
            <span><strong>! Felicidades ahora puedes pasar tu cuenta a VIP Nivel 1 ¡</strong></span><br>
            <form action="?user_cp=buy_vip1" method="post">
                <center>
            <input type="hidden" name="vip1_1" value="true">
            <input type="hidden" name="char" value="<?=$name?>">
            <input type="submit" value="Cambiar a Cuenta VIP">
                </center>
                <?

                ?>
            </form>
<?php         }else{ ?>

            <center>
                <span><strong>AUN TE FALTAN OBJETOS</strong></span><BR>
            <input type="hidden" name="vip1_1" value="true">
            <input type="hidden" name="char" value="<?=$name?>">
            <input type="submit" value="Cambiar a Cuenta VIP" disabled="yes">
                </center>

    <?php

}
        /*echo $obj0_count.'Bless<br>';
        echo $obj1_count.'Soul<br>';
        echo $obj2_count.'Zen<br>';
        echo $obj3_count.'Harmony<br>';
        echo $obj4_count.'Guardian<br>';
        echo $obj5_count.'Life<br>';
        echo $obj6_count.'Chaos<br>';
        echo $inv[0];
        echo '<br>';
        echo $name;
        echo $char1;*/
            break;
    }

    switch ($acc_vip) {
        case 'true':
        for ($i=0; $i < 109; $i++) { 
        if ($i == 108) {
                    $success = true;
                }        
    $inventory = Query("select substring(Inventory,  ($i * 16 + 1) ,3) from Character where AccountID='$usuario' and Name = '$name'");
    $inventory_completo = Query("select substring(Inventory,  ($i * 16 + 1) ,16) from Character where AccountID='$usuario' and Name = '$name'");
    $inventory_serial = Query("select substring(Inventory,  ($i * 16 + 4) ,4) from Character where AccountID='$usuario' and Name = '$name'");
    $inventory_opc = Query("select substring(Inventory,  ($i * 16 + 8) ,9) from Character where AccountID='$usuario' and Name = '$name'");
    
    $inventory = Fetch($inventory);
    $inventory_completo = Fetch($inventory_completo);
    $inventory_serial = Fetch($inventory_serial);
    $inventory_opc = Fetch($inventory_opc);
    
    $inventory[0] = bin2hex($inventory[0]);
    $inventory_completo[0] = bin2hex($inventory_completo[0]);
    $inventory_serial[0] = bin2hex($inventory_serial[0]);
    $inventory_opc[0] = bin2hex($inventory_opc[0]);
    
    $inventory_com .= $inventory[0];
    $inventory_completo1 .= $inventory_completo[0];
    $inventory_serial1 = $inventory_serial[0];
    $inventory_opc1 = $inventory_opc[0];

    //echo $inventory_opc1;
    
    $obj0 = obj0;
    $obj1 = obj1;
    $obj2 = obj2;
    $obj3 = obj3;
    $obj4 = obj4;
    $obj5 = obj5;
    $obj6 = obj6;
    $obj7 = obj7;
    $obj8 = obj8;

    /*
    if ($inventory[0] == obj0 && $obj0_count2 < 5) {
    $inventory_com = str_replace($obj0, '000000', $inventory_com);
    $obj0_count2++;
    $position .= $i.'|';
    }
    if ($inventory[0] == obj1 && $obj1_count2 < 5) {
    $inventory_com = str_replace($obj1, '000000', $inventory_com);
    $obj1_count2++;
    $position .= $i.'|';
    }
    if ($inventory[0] == obj3 && $obj3_count2 < 5) {
    $inventory_com = str_replace($obj3, '000000', $inventory_com);
    $obj3_count2++;
    $position .= $i.'|';
    }
    if ($inventory[0] == obj4 && $obj4_count2 < 5) {
    $inventory_com = str_replace($obj4, '000000', $inventory_com);
    $obj4_count2++;
    $position .= $i.'|';
    }
    if ($inventory[0] == obj5 && $obj5_count2 < 5) {
    $inventory_com = str_replace($obj5, '000000', $inventory_com);
    $obj5_count2++;
    $position .= $i.'|';
    }
    if ($inventory[0] == obj6 && $obj6_count2 < 5) {
    $inventory_com = str_replace($obj6, '000000', $inventory_com);
    $obj6_count2++;
    $position .= $i.'|';
    }*/



    if ($inventory[0] == obj0 && $obj0_count3 < 5) {
    $inventory_completo1 = str_replace($obj0, 'ffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_opc1, 'ffffffffffffffffff', $inventory_completo1);
    //$inventory_completo1 = str_replace('000000e000000', 'fffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_serial1, 'ffffffff', $inventory_completo1);
    $obj0_count3++;
    }
    if ($inventory[0] == obj1 && $obj1_count3 < 5) {
    $inventory_completo1 = str_replace($obj1, 'ffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_opc1, 'ffffffffffffffffff', $inventory_completo1);
//    $inventory_completo1 = str_replace('000000e000000', 'fffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_serial1, 'ffffffff', $inventory_completo1);

    $obj1_count3++;
    }
    if ($inventory[0] == obj3 && $obj3_count3 < 5) {
    $inventory_completo1 = str_replace($obj3, 'ffffff', $inventory_completo1);
  $inventory_completo1 = str_replace($inventory_opc1, 'ffffffffffffffffff', $inventory_completo1);
//    $inventory_completo1 = str_replace('000000e000000', 'fffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_serial1, 'ffffffff', $inventory_completo1);
    $obj3_count3++;
    }
    if ($inventory[0] == obj4 && $obj4_count3 < 5) {
    $inventory_completo1 = str_replace($obj4, 'ffffff', $inventory_completo1);

    //$inventory_completo1 = str_replace('000000c000000', 'fffffff', $inventory_completo1);
 $inventory_completo1 = str_replace($inventory_opc1, 'ffffffffffffffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_serial1, 'ffffffff', $inventory_completo1);
    $obj4_count3++;
    }
    if ($inventory[0] == obj5 && $obj5_count3 < 5) {
    $inventory_completo1 = str_replace($obj5, 'ffffff', $inventory_completo1);

$inventory_completo1 = str_replace($inventory_opc1, 'ffffffffffffffffff', $inventory_completo1);
//    $inventory_completo1 = str_replace('000000e000000', 'fffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_serial1, 'ffffffff', $inventory_completo1);
    $obj5_count3++;
    }
    if ($inventory[0] == obj6 && $obj6_count3 < 5) {
    $inventory_completo1 = str_replace($obj6, 'ffffff', $inventory_completo1);
$inventory_completo1 = str_replace($inventory_opc1, 'ffffffffffffffffff', $inventory_completo1);
 //   $inventory_completo1 = str_replace('000000e000000', 'fffffff', $inventory_completo1);
    $inventory_completo1 = str_replace($inventory_serial1, 'ffffffff', $inventory_completo1);
    $obj6_count3++;
    }


    //echo $inventory_completo1;

    if ($obj2 >= 2000000000) {
    $query = Query("update Character set money = '0' where AccountID='$usuario' and Name = '$name'");

    }
    $query = Query("select Name, ResetCount,MasterResetCount from Character where AccountID = '$usuario' and Name = '$name'");
    $querys = Fetch($query);
    if ($querys[1] >= obj7 && $querys[2] >= obj8) {
        $querys[1] -= obj7;
        $querys[2] -= obj8;
    $query = Query("update Character set ResetCount = '$querys[1]', MasterResetCount = '$querys[2]' where AccountID='$usuario' and Name = '$name'");

    }
   //echo strlen($inventory_completo1).'<br>';
    if ($success == true) {

    //$inventory_completo1 = hexdec($inventory_completo1);
    //$query = Query("update character set [inventory]=CONVERT(varbinary(3792), 0x".$inventory_completo1." where AccountID = '$usuario' and name = '$name' ");
    
    $query = Query("update character set inventory = 0x".$inventory_completo1." where AccountID = '$usuario' and name = '$name'");
    /*$dated = date('d');
    $datem = date('m')+3;
    $datey = date("Y");*/
    $date_format = 'm/d/Y';
    $date_today = date($date_format, strtotime("now"));
    $date_end = date($date_format, strtotime("+90 days"));
    /*if ($datem == 13) {$datem = 1;$datey +=1;}*/
    /*if ($datem == 14) {$datem = 2;$datey +=1;}
    $date = $datem.'/'.$dated.'/'.$datey;*/
    //echo $date;
    $query = Query("update MEMB_INFO set accountlevel = '1' where memb___id = '$usuario'");
    $query = Query("update MEMB_INFO set accountexpiredate = '$date_end' where memb___id = '$usuario'");
    }
    //echo $inventory_com.'<br>';
    }
    /*echo $position.'<br>';
    echo $inventory_com.'<br>';
    echo $inventory_completo1.'<br>';*/
    echo 'Felicidades ahora haz actualizado tu cuenta a VIP Nivel 1 por 90 Dias';
    ?>
    <br><br>
    <center>
    <a href="?user_cp=user" style="
    margin-left: 5px;
    width: fit-content;
    border-style:groove;
    border-color:#8f7a60;
    border:double;
    width: 50%;
    box-shadow: 0px 0px 5px #8f7a60;
    color: #8f7a60;
    text-decoration: none;">CONTINUAR</a>
    </center>
    <?php
    //header('Location: ?user_cp=user');
            break;
                                    
    }

    t_center2();
}

function add_seed_in_items2(){
    $usuario = base64_decode($_SESSION['usuario']);
    $char = stripslashes($_REQUEST['char']);
    $item = stripslashes($_REQUEST['item']);
    $obj1 = stripslashes($_REQUEST['obj1']);
    $obj2 = stripslashes($_REQUEST['obj2']);
    $item = stripslashes($_REQUEST['item']);
    $item_seed = stripslashes($_REQUEST['item_seed']);
    t_center1(70,left);
    $characters = Query("select Name from character where accountid = '$usuario'");
    $characters1 = NumRow($characters);

    
    if ($char == '') {
    ?>

    <form action="?user_cp=add_seed_in_items" method="post"><?php
    for ($i=0; $i < $characters1; $i++) { 
        $characters2 = Fetch($characters); ?>

        <input type="radio" name="char" value="<?=$characters2[0];?>"><?=$characters2[0]?><br>

  <?php  } ?>
        <input type="submit" value="COMPROBAR">
    </form>
  <?php
   }
   if ($char != '' && $item == '') {
    ?>
    <form action="?user_cp=add_seed_in_items" method="post">
    <?php
    echo 'OBJETO(S) DISPONIBLE(S) EN INVENTARIO QUE PUEDEN AGREGARSE SEED SPEAR (SOCKET OPTION)<br><br>';
    for ($i=12; $i < 64; $i++) { 
    // ID ITEM
    $inventory_1 = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    // ID ITEM 2
    $inventory_2 = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    // CODIGO ITEM COMPLETO
    $inventory_3 = Query("select substring(Inventory,  ($i * 16 + 1) ,16) from Character where AccountID='$usuario' and Name = '$char'");
    $inventory1 = Fetch($inventory_1);
    $inventory2 = Fetch($inventory_2);
    $inventory3 = Fetch($inventory_3);
    $inventory1 = bin2hex($inventory1[0]);
    $inventory2 = bin2hex($inventory2[0]);
    $inventory3 = bin2hex($inventory3[0]);

    require_once('items.php');
    if ($inventory1 == FLAMBERGE1 && $inventory2 == FLAMBERGE2) {$item = 'Flamberge';}
    if ($inventory1 == BREAKER1 && $inventory2 == BREAKER2) {$item = 'Breaker';}
    if ($inventory1 == IMPERIALSW1 && $inventory2 == IMPERIALSW2) {$item = 'Imperial Sword';}
    if ($inventory1 == FROSTM1 && $inventory2 == FROSTM2) {$item = 'Frost Mace';}
    if ($inventory1 == ABSOLUTE1 && $inventory2 == ABSOLUTE2) {$item = 'Absolute Scepter';}
    if ($inventory1 == STINGER1 && $inventory2 == STINGER2) {$item = 'Dark Stinger Bow';}
    if ($inventory1 == DEADLY1 && $inventory2 == DEADLY2) {$item = 'Deadly Staff';}
    if ($inventory1 == IMPERIALST1 && $inventory2 == IMPERIALST2) {$item = 'Imperial Staff';}
    if ($inventory1 == CRIMSON1 && $inventory2 == CRIMSON2) {$item = 'Crimson Glory Shield';}
    if ($inventory1 == SALAMANDER1 && $inventory2 == SALAMANDER2) {$item = 'Salamander Shield';}
    if ($inventory1 == FROSTSH1 && $inventory2 == FROSTSH2) {$item = 'Frost Shield';}
    if ($inventory1 == GUARDIAN1 && $inventory2 == GUARDIAN2) {$item = 'Guardian Shield';}
    if ($inventory1 == TITANH1 && $inventory2 == TITANH1) {$item = 'Titan Helm';}
    if ($inventory1 == TITANA1 && $inventory2 == TITANA2) {$item = 'Titan Armor';}
    if ($inventory1 == TITANP1 && $inventory2 == TITANP2) {$item = 'Titan Pants';}
    if ($inventory1 == TITANG1 && $inventory2 == TITANG2) {$item = 'Titan Gloves';}
    if ($inventory1 == TITANB1 && $inventory2 == TITANB2) {$item = 'Titan Boots';}
    if ($inventory1 == BRAVEH1 && $inventory2 == BRAVEH2) {$item = 'Brave Helm';}
    if ($inventory1 == BRAVEA1 && $inventory2 == BRAVEA2) {$item = 'Brave Armor';}
    if ($inventory1 == BRAVEP1 && $inventory2 == BRAVEP2) {$item = 'Brave Pants';}
    if ($inventory1 == BRAVEG1 && $inventory2 == BRAVEG2) {$item = 'Brave Gloves';}
    if ($inventory1 == BRAVEB1 && $inventory2 == BRAVEB2) {$item = 'Brave Boots';}
    if ($inventory1 == SERAPHIMH1 && $inventory2 == SERAPHIMH2) {$item = 'Seraphim Helm';}
    if ($inventory1 == SERAPHIMA1 && $inventory2 == SERAPHIMA2) {$item = 'Seraphim Armor';}
    if ($inventory1 == SERAPHIMP1 && $inventory2 == SERAPHIMP2) {$item = 'Seraphim Pants';}
    if ($inventory1 == SERAPHIMG1 && $inventory2 == SERAPHIMG2) {$item = 'Seraphim Gloves';}
    if ($inventory1 == SERAPHIMB1 && $inventory2 == SERAPHIMB2) {$item = 'Seraphim Boots';}
    if ($inventory1 == DIVINEH1 && $inventory2 == DIVINEH2) {$item = 'Divine Helm';}
    if ($inventory1 == DIVINEA1 && $inventory2 == DIVINEA2) {$item = 'Divine Armor';}
    if ($inventory1 == DIVINEP1 && $inventory2 == DIVINEP2) {$item = 'Divine Pants';}
    if ($inventory1 == DIVINEG1 && $inventory2 == DIVINEG2) {$item = 'Divine Gloves';}
    if ($inventory1 == DIVINEB1 && $inventory2 == DIVINEB2) {$item = 'Divine Boots';}
    if ($inventory1 == KINGSH1 && $inventory2 == KINGSH2) {$item = 'Kings Helm';}
    if ($inventory1 == KINGSA1 && $inventory2 == KINGSA2) {$item = 'Kings Armor';}
    if ($inventory1 == KINGSP1 && $inventory2 == KINGSP2) {$item = 'Kings Pants';}
    if ($inventory1 == KINGSG1 && $inventory2 == KINGSG2) {$item = 'Kings Gloves';}
    if ($inventory1 == KINGSB1 && $inventory2 == KINGSB2) {$item = 'Kings Boots';}
    if ($inventory1 == HADESH1 && $inventory2 == HADESH2) {$item = 'Hades Helm';}
    if ($inventory1 == HADESA1 && $inventory2 == HADESA2) {$item = 'Hades Armor';}
    if ($inventory1 == HADESP1 && $inventory2 == HADESP2) {$item = 'Hades Pants';}
    if ($inventory1 == HADESG1 && $inventory2 == HADESG2) {$item = 'Hades Gloves';}
    if ($inventory1 == HADESB1 && $inventory2 == HADESB2) {$item = 'Hades Boots';}
    if ($inventory1 == DESTROYERA1 && $inventory2 == DESTROYERA2) {$item = 'Destroyer Armor';}
    if ($inventory1 == DESTROYERP1 && $inventory2 == DESTROYERP2) {$item = 'Destroyer Pants';}
    if ($inventory1 == DESTROYERG1 && $inventory2 == DESTROYERG2) {$item = 'Destroyer Gloves';}
    if ($inventory1 == DESTROYERB1 && $inventory2 == DESTROYERB2) {$item = 'Destroyer Boots';}
    if ($inventory1 == PHANTOMA1 && $inventory2 == PHANTOMA2) {$item = 'Phantom Armor';}
    if ($inventory1 == PHANTOMP1 && $inventory2 == PHANTOMP2) {$item = 'Phantom Pants';}
    if ($inventory1 == PHANTOMG1 && $inventory2 == PHANTOMG2) {$item = 'Phantom Gloves';}
    if ($inventory1 == PHANTOMB1 && $inventory2 == PHANTOMB2) {$item = 'Phantom Boots';}
    if ($item != NULL) {
    
    ?>
    <input type="hidden" name="obj1" value="<?=$inventory1?>">
    <input type="hidden" name="obj2" value="<?=$inventory2?>">
    <input type="hidden" name="char" value="<?=$char?>">
    <input type="radio" name="item" value="<?=$item?>"><?=$item?><br>
    <?php
    }
    //ECHO $inventory1.'<br>';
    //echo $inventory2.'<br>';

    $item = NULL;
// FIN FOR
    }
    

   ?>
   <br>
   <input type="submit" value="COMPROBAR">
</form>
<?php
   }
?>







<?php
// echo $obj1;
// echo $obj2;
// echo $char;
// echo $item;
if ($item_seed == '' && $obj1 != '' && $obj2 != '' && $char != '' && $item != '') {
    echo "<form action=?user_cp=add_seed method=post>";
echo '<span>SEED SPEAR DISPONIBLES EN INVENTARIO</span>';
?>
<select name="item_seed">
<?php
for ($i=12; $i < 64; $i++) { 
    require_once('items.php');

    $inventory_1 = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    // ID ITEM 2
    $inventory_2 = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    // CODIGO ITEM COMPLETO
    $inventory_3 = Query("select substring(Inventory,  ($i * 16 + 1) ,16) from Character where AccountID='$usuario' and Name = '$char'");
    
    $inventory1 = Fetch($inventory_1);
    $inventory2 = Fetch($inventory_2);
    $inventory3 = Fetch($inventory_3);
    $inventory1 = bin2hex($inventory1[0]);
    $inventory2 = bin2hex($inventory2[0]);
    $inventory3 = bin2hex($inventory3[0]);

if ($inventory1 == SEED1_FIRE  && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed1Fire';}
if ($inventory1 == SEED1_WATER && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed1Water';}
if ($inventory1 == SEED1_ICE && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed1Ice';}
if ($inventory1 == SEED1_WIND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed1Wind';}
if ($inventory1 == SEED1_LIGHTNING && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed1Lightning';}
if ($inventory1 == SEED1_GROUND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed1Ground';}

if ($inventory1 == SEED2_FIRE  && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed2Fire';}
if ($inventory1 == SEED2_WATER && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed2Water';}
if ($inventory1 == SEED2_ICE && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed2Ice';}
if ($inventory1 == SEED2_WIND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed2Wind';}
if ($inventory1 == SEED2_LIGHTNING && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed2Lightning';}
if ($inventory1 == SEED2_GROUND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed2Ground';}

if ($inventory1 == SEED3_FIRE  && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed3Fire';}
if ($inventory1 == SEED3_WATER && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed3Water';}
if ($inventory1 == SEED3_ICE && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed3Ice';}
if ($inventory1 == SEED3_WIND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed3Wind';}
if ($inventory1 == SEED3_LIGHTNING && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed3Lightning';}
if ($inventory1 == SEED3_GROUND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed3Ground';}

if ($inventory1 == SEED4_FIRE  && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed4Fire';}
if ($inventory1 == SEED4_WATER && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed4Water';}
if ($inventory1 == SEED4_ICE && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed4Ice';}
if ($inventory1 == SEED4_WIND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed4Wind';}
if ($inventory1 == SEED4_LIGHTNING && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed4Lightning';}
if ($inventory1 == SEED4_GROUND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed4Ground';}

if ($inventory1 == SEED5_FIRE  && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed5Fire';}
if ($inventory1 == SEED5_WATER && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed5Water';}
if ($inventory1 == SEED5_ICE && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed5Ice';}
if ($inventory1 == SEED5_WIND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed5Wind';}
if ($inventory1 == SEED5_LIGHTNING && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed5Lightning';}
if ($inventory1 == SEED5_GROUND && $inventory2 == SEEDPREFIX2) {$item_seed = 'Seed5Ground';}

//echo ($item != '') ? '<br>'.$item : '';
    if ($item_seed != '') {
    echo '<br>';
    ?>
    <option name="item_seed" value="<?=$item_seed?>"><?=$item_seed?></option>
   <?php }
    $item_seed = NULL;
?>






   <?php
   // FIN FOR 
        }
        ?>
        </select>
        <br>
        <br>
<input type="hidden" name="char" value="<?=$char?>">
<input type="hidden" name="obj1" value="<?=$obj1?>">
<input type="hidden" name="obj2" value="<?=$obj2?>">
<input type="hidden" name="item" value="<?=$item?>">
<input type=submit value=COMPROBAR >
<?php
echo '</form>';
}

    t_center2();
}

function add_seed(){
    t_center1(70,left);
    ///////////////////////////////////////
    $usuario = base64_decode($_SESSION['usuario']);
    $char = stripslashes($_REQUEST['char']);
    $obj1 = stripslashes($_REQUEST['obj1']);
    $obj2 = stripslashes($_REQUEST['obj2']);
    $item = stripslashes($_REQUEST['item']);
    $item_seed = stripslashes($_REQUEST['item_seed']);
    switch ($item_seed) {
        case 'Seed1Fire':
            $seed = rand(1,6);
            break;
        case 'Seed1Water':
            $seed = rand(1,5);
            break;
        case 'Seed1Ice':
            $seed = rand(1,5);
            break;
        case 'Seed1Wind':
            $seed = rand(1,5);
            break;
        case 'Seed1Lightning':
            $seed = rand(1,4);
            break;
        case 'Seed1Ground':
            $seed = 1;
            break;

        case 'Seed2Fire':
            $seed = rand(7,12);
            break;
        case 'Seed2Water':
            $seed = rand(7,11);
            break;
        case 'Seed2Ice':
            $seed = rand(7,11);
            break;
        case 'Seed2Wind':
            $seed = rand(7,11);
            break;
        case 'Seed2Lightning':
            $seed = rand(7,10);
            break;
        case 'Seed2Ground':
            $seed = 2;
            break;

        case 'Seed3Fire':
            $seed = rand(13,18);
            break;
        case 'Seed3Water':
            $seed = rand(13,17);
            break;
        case 'Seed3Ice':
            $seed = rand(13,17);
            break;
        case 'Seed3Wind':
            $seed = rand(13,17);
            break;
        case 'Seed3Lightning':
            $seed = rand(13,16);
            break;
        case 'Seed3Ground':
            $seed = 3;
            break;

        case 'Seed4Fire':
            $seed = rand(19,24);
            break;
        case 'Seed4Water':
            $seed = rand(19,23);
            break;
        case 'Seed4Ice':
            $seed = rand(19,23);
            break;
        case 'Seed4Wind':
            $seed = rand(19,23);
            break;
        case 'Seed4Lightning':
            $seed = rand(19,22);
            break;
        case 'Seed4Ground':
            $seed = 4;
            break;

        case 'Seed5Fire':
            $seed = rand(25,30);
            break;
        case 'Seed5Water':
            $seed = rand(25,29);
            break;
        case 'Seed5Ice':
            $seed = rand(25,29);
            break;
        case 'Seed5Wind':
            $seed = rand(25,29);
            break;
        case 'Seed5Lightning':
            $seed = rand(25,28);
            break;
        case 'Seed5Ground':
            $seed = 5;
            break;

    }
    //$seed_complete = "$item_seed$seed";
    $item_seed.= $seed;

    //echo "<br>$item_seed";
    //echo $seed_complete;
    //echo "<br>";
    //echo $seed;
    for ($i=0; $i < 64; $i++) { 
    // ID ITEM 1
    $inventory_1 = Query("select substring(Inventory,  ($i * 16 + 1) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    // ID ITEM 2
    $inventory_2 = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    // CODIGO ITEM COMPLETO
    $inventory_3 = Query("select substring(Inventory,  ($i * 16 + 1) ,16) from Character where AccountID='$usuario' and Name = '$char'");
    // OPT ITEM1
    $inventory_4 = Query("select substring(Inventory,  ($i * 16 + 8) ,2) from Character where AccountID='$usuario' and Name = '$char'");
    // OPT ITEM2
    $inventory_5 = Query("select substring(Inventory,  ($i * 16 + 11) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    
    $item_opt = Query("select substring(Inventory,  ($i * 16 + 2) ,2) from Character where AccountID='$usuario' and Name = '$char'");
    $item_serial = Query("select substring(Inventory,  ($i * 16 + 4) ,4) from Character where AccountID='$usuario' and Name = '$char'");
    $item_soc_opt1 = Query("select substring(Inventory,  ($i * 16 + 12) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    $item_soc_opt2 = Query("select substring(Inventory,  ($i * 16 + 13) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    $item_soc_opt3 = Query("select substring(Inventory,  ($i * 16 + 14) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    $item_soc_opt4 = Query("select substring(Inventory,  ($i * 16 + 15) ,1) from Character where AccountID='$usuario' and Name = '$char'");
    $item_soc_opt5 = Query("select substring(Inventory,  ($i * 16 + 16) ,1) from Character where AccountID='$usuario' and Name = '$char'");

    $inventory1 = Fetch($inventory_1);
    $inventory2 = Fetch($inventory_2);
    $inventory3 = Fetch($inventory_3);
    $inventory4 = Fetch($inventory_4);
    $inventory5 = Fetch($inventory_5);
    $item_opt = Fetch($item_opt);
    $item_serial = Fetch($item_serial);
    $item_soc_opt1 = Fetch($item_soc_opt1);
    $item_soc_opt2 = Fetch($item_soc_opt2);
    $item_soc_opt3 = Fetch($item_soc_opt3);
    $item_soc_opt4 = Fetch($item_soc_opt4);
    $item_soc_opt5 = Fetch($item_soc_opt5);

    $inventory1 = bin2hex($inventory1[0]);
    $inventory2 = bin2hex($inventory2[0]);
    $inventory3 = bin2hex($inventory3[0]);
    $inventory4 = bin2hex($inventory4[0]);
    $inventory5 = bin2hex($inventory5[0]);
    $item_opt = bin2hex($item_opt[0]);
    $item_serial = bin2hex($item_serial[0]);
    $item_soc_opt1 = bin2hex($item_soc_opt1[0]);
    $item_soc_opt2 = bin2hex($item_soc_opt2[0]);
    $item_soc_opt3 = bin2hex($item_soc_opt3[0]);
    $item_soc_opt4 = bin2hex($item_soc_opt4[0]);
    $item_soc_opt5 = bin2hex($item_soc_opt5[0]);

    require_once('items.php');
    //echo $item_socket_option1[$item_seed];
    //echo "$inventory4 $inventory5";
    /*echo "
    $inventory3 <br>  
    $item_soc_opt1 <br>
    $item_soc_opt2 <br>
    $item_soc_opt3 <br>
    $item_soc_opt4 <br>
    $item_soc_opt5 <br>";*/

//echo "$usuario $char $obj1 $obj2 $item $item_seed<BR>";

if ($inventory1 == $obj1 && $inventory2 == $obj2) {
    if ($item_soc_opt1 == '00' || $item_soc_opt1 == 'fe' && $item_seed != NULL) {
        $item_soc_opt1 = $item_socket_option1[$item_seed];
        $item_seed = NULL;
    }else{
        $item_soc_opt1 = 'FE';
    }
    if ($item_soc_opt2 == '00' || $item_soc_opt2 == 'fe' && $item_seed != NULL) {
        $item_soc_opt2 = $item_socket_option1[$item_seed];
        $item_seed = NULL;
    }else{
        $item_soc_opt2 = 'FE';
    }
    if ($item_soc_opt3 == '00' || $item_soc_opt3 == 'fe' && $item_seed != NULL) {
        $item_soc_opt3 = $item_socket_option1[$item_seed];
        $item_seed = NULL;
    }else{
        $item_soc_opt3 = 'FE';
    }
    if ($item_soc_opt4 == '00' || $item_soc_opt4 == 'fe' && $item_seed != NULL) {
        $item_soc_opt4 = $item_socket_option1[$item_seed];
        $item_seed = NULL;
    }else{
        $item_soc_opt4 = 'FE';
    }
    if ($item_soc_opt5 == '00' || $item_soc_opt5 == 'fe' && $item_seed != NULL) {
        $item_soc_opt5 = $item_socket_option1[$item_seed];
        $item_seed = NULL;
    }else{
        $item_soc_opt5 = 'FE';
    }
}
   /* echo "
    <br>$obj1 - $inventory1
    <br>$obj2 - $inventory2
    <br>----$item_seed------
    <br>++++$item_socket_option1[$item_seed]+++++
    <br>....$item_soc_opt1......<br>";*/
    //echo "$item_seed<br>";
    //echo "$item_soc_opt1<br> $item_soc_opt2<br> $item_soc_opt3<br> $item_soc_opt4<br> $item_soc_opt5<br>";
    $item_completo .= "$inventory1$item_opt$item_serial$inventory4$inventory2$inventory5$item_soc_opt1$item_soc_opt2$item_soc_opt3$item_soc_opt4$item_soc_opt5";
    //$item_modificado = str_replace($inventory3, $item_completo, $inventory3);
    //echo $item_modificado.'<br>';
    //echo $item_completo.'<br>';
    //$item_remplazo = "$inventory1$item_opt$item_serial$inventory4$inventory2$inventory5";
    /*$item_completo .= $inventory1;
    $item_completo .= $item_opt;
    $item_completo .= $item_serial;
    $item_completo .= $inventory4;
    $item_completo .= $inventory2;
    $item_completo .= $inventory5;
    $item_completo .= $item_soc_opt1;
    $item_completo .= $item_soc_opt2;
    $item_completo .= $item_soc_opt3;
    $item_completo .= $item_soc_opt4;
    $item_completo .= $item_soc_opt5;*/
    


    //echo "$item_completo<br>";
    //$agregar_item = Query("update character set inventory = 0x".$item_completo." where AccountID = '$usuario' and name = '$char'");

    //echo $item_completo.'<br>';
    /*echo "
    $inventory3
    <br>
    $inventory1$item_opt$item_serial$inventory4$inventory2$inventory5$item_soc_opt1$item_soc_opt2$item_soc_opt3$item_soc_opt4$item_soc_opt5<br>";
   /* echo "
    $inventory3 <br>
    $item_soc_opt1<br>
    $item_soc_opt2<br>
    $item_soc_opt3<br>
    $item_soc_opt4<br>
    $item_soc_opt5<br>";*/

    // FIN FOR
    }
    //echo $item_completo.'<br>';
    $agregar_item = Query("update character set inventory = 0x".$item_completo." where AccountID = '$usuario' and name = '$char'");
    //$agregar_item = Query("update character set inventory = 0x".$item_completo." where AccountID = '$usuario' and name = '$char'");
   //echo $item_completo;
    

unset($inventory1);
unset($inventory2);
unset($inventory3);
unset($inventory4);
unset($inventory5);
unset($item_opt);
unset($item_serial);
unset($item_soc_opt1);
unset($item_soc_opt2);
unset($item_soc_opt3);
unset($item_soc_opt4);
unset($item_soc_opt5);
unset($item_completo);

    ///////////////////////////////////////
    t_center2();
    header('Location: ?user_cp=add_seed_in_items');
}


function add_seed_in_items(){
    $cook = $_SESSION['terminado_seed'];
    
    
$usuario = base64_decode($_SESSION['usuario']);
top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
t_center1(70,left);
$personaje_select = Query("select Name from Character where AccountID = '$usuario' ");
$personaje_list = NumRow($personaje_select);?>
<center>
    <form action="?user_cp=select_seed" method="post">
        <select name="personaje">
<?for ($i=0; $i < $personaje_list; $i++) { 
$personaje = Fetch($personaje_select);?>
<option name="personaje" value="<?=$personaje[0]?>"><?=$personaje[0]?></option>
<?php //FIN FOR
}?>
</select>
<input type="submit" value="CONTINUAR">
    </form>
    <?php
    if ($cook == 1) {
        echo "Hecho!!!<br>Objeto Modificado";
        $_SESSION['terminado_seed'] = NULL;
    }
    ?>
</center>
<?// FIN FUNCION
t_center2();
}

function select_seed(){
    t_center1(70,left);
    $usuario = base64_decode($_SESSION['usuario']);
    $personaje = stripslashes($_REQUEST['personaje']);?>
    <center>
    <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px rgba(255,255,100,0.5);"
        ><?=$personaje?></span>
    </center>

    <form action="?user_cp=select_item" method="post">
    <?php

    for ($i=12; $i < 76; $i++) { 
        $select_seed[seed][id] = Query("select substring(Inventory, ($i * 16 + 1) , 1) from Character where AccountID = '$usuario' and Name = '$personaje'");
        $select_seed[seed][id] = Fetch($select_seed[seed][id]);
        $select_seed[seed][id] = bin2hex($select_seed[seed][id][0]);

        $select_seed[seed][lvl] = Query("select substring(Inventory, ($i * 16 + 2) , 1) from Character where AccountID = '$usuario' and Name = '$personaje'");
        $select_seed[seed][lvl] = Fetch($select_seed[seed][lvl]);
        $select_seed[seed][lvl] = bin2hex($select_seed[seed][lvl][0]);

        $select_seed[seed][id2] = Query("select substring(Inventory, ($i * 16 + 10) , 1) from Character where AccountID = '$usuario' and Name = '$personaje'");
        $select_seed[seed][id2] = Fetch($select_seed[seed][id2]);
        $select_seed[seed][id2] = bin2hex($select_seed[seed][id2][0]);
        
        require_once('items2.php');
        $seed_code[1] = $seed_code1[$select_seed[seed][id]];
        $seed_code[2] = $seed_code2[$select_seed[seed][lvl]];
        $seed_code[3] = $seed_code3[$select_seed[seed][id2]];
if (
    $select_seed[seed][id] == $seed_code[1] && 
    $select_seed[seed][lvl] == $seed_code[2] &&
    $select_seed[seed][id2] == $seed_code[3]) {
    $seed_name_prefix = $select_seed[seed][id].''.$select_seed[seed][lvl].''.$select_seed[seed][id2];
    ?>
    <input type="radio" name="seed_selected" value="<?=$seed_name_prefix?>"><?=$seed_name[$seed_name_prefix]?><br>
    <input type="hidden" name="personaje" value="<?=$personaje?>">
   
    <?php
    //echo '.......'.$seed_name_prefix.'+++++++++++++++++++++';
    //echo $seed_name[$seed_name_prefix].' - ';
   //echo "-------------$seed_code[1]$seed_code[2]$seed_code[3]-------";
}


        //echo $select_seed[seed][id].''.$select_seed[seed][lvl].''.$select_seed[seed][id2].'<br>';
    }
    ?>
<input type="submit" value="CONTINUAR">
 </form>
<?php
    t_center2();
}

function select_item(){
t_center1(70,left);
$usuario = base64_decode($_SESSION['usuario']);
$personaje = stripslashes($_REQUEST['personaje']);
$seed_selected = stripslashes($_REQUEST['seed_selected']);
require_once('items2.php');
?>
<center>
    <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px rgba(255,255,100,0.5);"
        ><?=$personaje?></span>
    <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px rgba(255,255,100,0.5);"
        ><?=$seed_name[$seed_selected]?></span>
</center>
<form action="?user_cp=select_socket" method="post">
<?php
for ($i=12; $i < 76; $i++) { 
$select_item[item] = Query("select substring(Inventory,  ($i * 16 + 1) ,16) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[item] = Fetch($select_item[item]);
$select_item[item] = bin2hex($select_item[item][0]);

$select_item[id1] = Query("select substring(Inventory,  ($i * 16 + 1 ) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[id1] = Fetch($select_item[id1]);
$select_item[id1] = bin2hex($select_item[id1][0]);

$select_item[id2] = Query("select substring(Inventory,  ($i * 16 + 2) ,2) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[id2] = Fetch($select_item[id2]);
$select_item[id2] = bin2hex($select_item[id2][0]);


$select_item[serial]=Query("select substring(Inventory,  ($i * 16 + 4) ,4) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[serial] = Fetch($select_item[serial]);
$select_item[serial] = bin2hex($select_item[serial][0]);


$select_item[op1] = Query("select substring(Inventory,  ($i * 16 + 8 ) ,2) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[op1] = Fetch($select_item[op1]);
$select_item[op1] = bin2hex($select_item[op1][0]);

$select_item[id3] = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[id3] = Fetch($select_item[id3]);
$select_item[id3] = bin2hex($select_item[id3][0]);

$select_item[op2] = Query("select substring(Inventory,  ($i * 16 + 11) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[op2] = Fetch($select_item[op2]);
$select_item[op2] = bin2hex($select_item[op2][0]);


$select_item[soc1] = Query("select substring(Inventory,  ($i * 16 + 12) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc1] = Fetch($select_item[soc1]);
$select_item[soc1] = bin2hex($select_item[soc1][0]);

$select_item[soc2] = Query("select substring(Inventory,  ($i * 16 + 13) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc2] = Fetch($select_item[soc2]);
$select_item[soc2] = bin2hex($select_item[soc2][0]);

$select_item[soc3] = Query("select substring(Inventory,  ($i * 16 + 14) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc3] = Fetch($select_item[soc3]);
$select_item[soc3] = bin2hex($select_item[soc3][0]);

$select_item[soc4] = Query("select substring(Inventory,  ($i * 16 + 15) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc4] = Fetch($select_item[soc4]);
$select_item[soc4] = bin2hex($select_item[soc4][0]);

$select_item[soc5] = Query("select substring(Inventory,  ($i * 16 + 16) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc5] = Fetch($select_item[soc5]);
$select_item[soc5] = bin2hex($select_item[soc5][0]);

/*echo "<br>
$select_item[item]<br>
$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]<br>
";*/
require_once('items2.php');
$item_code[1] = $item_code1[$select_item[id1]];
$item_code[2] = $item_code2[$select_item[id3]];
if ($select_item[id1] == $item_code[1] && $select_item[id3] == $item_code[2]) {
   ?>
    <input type="radio" name="item_selected" value="<?=$item_code[1]?><?=$item_code[2]?>"><?=$item_name1[$item_code[1]]?> <?=$item_name2[$item_code[2]]?><br>
    <input type="hidden" name="seed_selected" value="<?=$seed_selected?>">
    <input type="hidden" name="personaje" value="<?=$personaje?>">
    <?php 
    /* 
    if ($select_item[soc1] == '00' || $select_item[soc2] == '00') {?>
        <input type="radio" name="position_to_insert1" value="<?=$seed_inserted_in_item[$select_item[soc1]]?>" multiple="1"><?=$seed_inserted_in_item[$select_item[soc1]]?><br>
        <input type="radio" name="position_to_insert2" value="<?=$seed_inserted_in_item[$select_item[soc2]]?>"><?=$seed_inserted_in_item[$select_item[soc2]]?><br>
        <!-- <input type="text" value="<?=$select_item[soc1]?>"> -->

   <?php }else{?>
        <span>Socket 1: </span><input type="radio" name="position_to_insert1" value="<?=$seed_inserted_in_item[$select_item[soc1]]?>" disable><?=$seed_inserted_in_item[$select_item[soc1]]?><br>
   <?php } */

/*
    if ($select_item[soc2] == '00') {?>
        <span>Socket 2: </span><input type="radio" name="position_to_insert2" value="<?=$seed_inserted_in_item[$select_item[soc2]]?>"><?=$seed_inserted_in_item[$select_item[soc2]]?><br>
        <!-- <input type="text" value="<?=$select_item[soc2]?>"> -->

   <?php }else{?>
        <span>Socket 2: </span><input type="radio" name="position_to_insert2" value="<?=$seed_inserted_in_item[$select_item[soc1]]?>" disable><?=$seed_inserted_in_item[$select_item[soc2]]?><br>
   <?php }


   if ($select_item[soc3] == '00') {?>
        <span>Socket 3: </span><input type="radio" name="position_to_insert3" value="<?=$seed_inserted_in_item[$select_item[soc3]]?>"><?=$seed_inserted_in_item[$select_item[soc3]]?><br>
        <!-- <input type="text" value="<?=$select_item[soc3]?>"> -->

   <?php }else{?>
        <span>Socket 3: </span><input type="radio" name="position_to_insert3" value="<?=$seed_inserted_in_item[$select_item[soc1]]?>" disable><?=$seed_inserted_in_item[$select_item[soc3]]?><br>
   <?php }


   if ($select_item[soc4] == '00') {?>
        <span>Socket 4: </span><input type="radio" name="position_to_insert4" value="<?=$seed_inserted_in_item[$select_item[soc4]]?>"><?=$seed_inserted_in_item[$select_item[soc4]]?><br>
        <!-- <input type="text" value="<?=$select_item[soc4]?>"> -->

   <?php }else{?>
        <span>Socket 4: </span><input type="radio" name="position_to_insert4" value="<?=$seed_inserted_in_item[$select_item[soc1]]?>" disable><?=$seed_inserted_in_item[$select_item[soc4]]?><br>
   <?php }


   if ($select_item[soc5] == '00') {?>
        <span>Socket 5: </span><input type="radio" name="position_to_insert5" value="<?=$seed_inserted_in_item[$select_item[soc5]]?>"><?=$seed_inserted_in_item[$select_item[soc5]]?><br>
        <!-- <input type="text" value="<?=$select_item[soc5]?>"> -->

   <?php }else{?>
        <span>Socket 5: </span><input type="checkbox" name="position_to_insert4" value="<?=$seed_inserted_in_item[$select_item[soc1]]?>" disable><?=$seed_inserted_in_item[$select_item[soc5]]?><br>
   <?php }*/
   ?>

    
    <br>
    <input type="hidden" name="personaje" value="<?=$personaje?>">

   <?php
}
}?>
<input type="submit" value="CONTINUAR">
</form>
<?php t_center2();
}

function select_socket(){
    t_center1(70,left);
    $usuario = base64_decode($_SESSION['usuario']);
    $personaje = stripslashes($_REQUEST['personaje']);
    $item_selected = stripslashes($_REQUEST['item_selected']);
    $item_selected_id[0] = substr($item_selected, 0,2);
    $item_selected_id[1] = substr($item_selected, 2,2);
    /*echo $item_selected_id[0].'<br>';
    echo $item_selected_id[1].'<br>';*/
    $seed_selected = stripslashes($_REQUEST['seed_selected']);
    for ($i=0; $i < 109; $i++) { 
$select_item[item] = Query("select substring(Inventory,  ($i * 16 + 1) ,16) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[item] = Fetch($select_item[item]);
$select_item[item] = bin2hex($select_item[item][0]);

$select_item[id1] = Query("select substring(Inventory,  ($i * 16 + 1 ) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[id1] = Fetch($select_item[id1]);
$select_item[id1] = bin2hex($select_item[id1][0]);

$select_item[id2] = Query("select substring(Inventory,  ($i * 16 + 2) ,2) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[id2] = Fetch($select_item[id2]);
$select_item[id2] = bin2hex($select_item[id2][0]);


$select_item[serial]=Query("select substring(Inventory,  ($i * 16 + 4) ,4) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[serial] = Fetch($select_item[serial]);
$select_item[serial] = bin2hex($select_item[serial][0]);


$select_item[op1] = Query("select substring(Inventory,  ($i * 16 + 8 ) ,2) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[op1] = Fetch($select_item[op1]);
$select_item[op1] = bin2hex($select_item[op1][0]);

$select_item[id3] = Query("select substring(Inventory,  ($i * 16 + 10) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[id3] = Fetch($select_item[id3]);
$select_item[id3] = bin2hex($select_item[id3][0]);

$select_item[op2] = Query("select substring(Inventory,  ($i * 16 + 11) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[op2] = Fetch($select_item[op2]);
$select_item[op2] = bin2hex($select_item[op2][0]);

$select_item[soc1] = Query("select substring(Inventory,  ($i * 16 + 12) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc1] = Fetch($select_item[soc1]);
$select_item[soc1] = bin2hex($select_item[soc1][0]);

$select_item[soc2] = Query("select substring(Inventory,  ($i * 16 + 13) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc2] = Fetch($select_item[soc2]);
$select_item[soc2] = bin2hex($select_item[soc2][0]);

$select_item[soc3] = Query("select substring(Inventory,  ($i * 16 + 14) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc3] = Fetch($select_item[soc3]);
$select_item[soc3] = bin2hex($select_item[soc3][0]);

$select_item[soc4] = Query("select substring(Inventory,  ($i * 16 + 15) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc4] = Fetch($select_item[soc4]);
$select_item[soc4] = bin2hex($select_item[soc4][0]);

$select_item[soc5] = Query("select substring(Inventory,  ($i * 16 + 16) ,1) from Character where AccountID='$usuario' and Name = '$personaje'");
$select_item[soc5] = Fetch($select_item[soc5]);
$select_item[soc5] = bin2hex($select_item[soc5][0]);

$item_completo = "
$select_item[id1]
$select_item[id2]
$select_item[serial]
$select_item[op1]
$select_item[id3]
$select_item[op2]
$select_item[soc1]
$select_item[soc2]
$select_item[soc3]
$select_item[soc4]
$select_item[soc5]
";
/*echo "<br>
$select_item[item]<br>
$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]<br>
";*/
require_once('items2.php');
$item_code[1] = $item_code1[$select_item[id1]];
$item_code[2] = $item_code2[$select_item[id3]];

    /*echo $select_item[id1].'<br>';
    echo $select_item[id3].'<br>';
    echo $item_code[1].'---<br>';
    echo $item_code[2].'----<br>';*/
    if ($item_selected_id[0] == $item_code[1] && $item_selected_id[1] == $item_code[2]) {
    $item_completo_sin_modificar = "$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]";   
    /*echo $seed_selected.'<br>';
    echo $seed_name_to_insert[$seed_selected].',,,,,,,,,,,,,,<br>';*/
    if ($select_item[soc1] == '00' || $select_item[soc1] == 'fe' && $seed_selected != NULL) {
        $select_item[soc1] = $seed_name_to_insert[$seed_selected];
        if ($select_item[soc1] == '00'){$select_item[soc1] = 'fe';}
        if ($select_item[soc2] == '00'){$select_item[soc2] = 'fe';}
        if ($select_item[soc3] == '00'){$select_item[soc3] = 'fe';}
        if ($select_item[soc4] == '00'){$select_item[soc4] = 'fe';}
        if ($select_item[soc5] == '00'){$select_item[soc5] = 'fe';}
        $item_completo_modificado = "$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]";   
        $seed_selected = NULL;
    }
    if ($select_item[soc2] == '00' || $select_item[soc2] == 'fe' && $seed_selected != NULL) {
        $select_item[soc2] = $seed_name_to_insert[$seed_selected];
        if ($select_item[soc1] == '00'){$select_item[soc1] = 'fe';}
        if ($select_item[soc2] == '00'){$select_item[soc2] = 'fe';}
        if ($select_item[soc3] == '00'){$select_item[soc3] = 'fe';}
        if ($select_item[soc4] == '00'){$select_item[soc4] = 'fe';}
        if ($select_item[soc5] == '00'){$select_item[soc5] = 'fe';}
        $item_completo_modificado = "$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]";   
        $seed_selected = NULL;
    }
    if ($select_item[soc3] == '00' || $select_item[soc3] == 'fe' && $seed_selected != NULL) {
        $select_item[soc3] = $seed_name_to_insert[$seed_selected];
        if ($select_item[soc1] == '00'){$select_item[soc1] = 'fe';}
        if ($select_item[soc2] == '00'){$select_item[soc2] = 'fe';}
        if ($select_item[soc3] == '00'){$select_item[soc3] = 'fe';}
        if ($select_item[soc4] == '00'){$select_item[soc4] = 'fe';}
        if ($select_item[soc5] == '00'){$select_item[soc5] = 'fe';}
        $item_completo_modificado = "$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]";   
        $seed_selected = NULL;
    }
    if ($select_item[soc4] == '00' || $select_item[soc4] == 'fe' && $seed_selected != NULL) {
        $select_item[soc4] = $seed_name_to_insert[$seed_selected];
        if ($select_item[soc1] == '00'){$select_item[soc1] = 'fe';}
        if ($select_item[soc2] == '00'){$select_item[soc2] = 'fe';}
        if ($select_item[soc3] == '00'){$select_item[soc3] = 'fe';}
        if ($select_item[soc4] == '00'){$select_item[soc4] = 'fe';}
        if ($select_item[soc5] == '00'){$select_item[soc5] = 'fe';}
        $item_completo_modificado = "$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]";   
        $seed_selected = NULL;
    }
    if ($select_item[soc5] == '00' || $select_item[soc5] == 'fe' && $seed_selected != NULL) {
        $select_item[soc5] = $seed_name_to_insert[$seed_selected];
        if ($select_item[soc1] == '00'){$select_item[soc1] = 'fe';}
        if ($select_item[soc2] == '00'){$select_item[soc2] = 'fe';}
        if ($select_item[soc3] == '00'){$select_item[soc3] = 'fe';}
        if ($select_item[soc4] == '00'){$select_item[soc4] = 'fe';}
        if ($select_item[soc5] == '00'){$select_item[soc5] = 'fe';}
        $item_completo_modificado = "$select_item[id1]$select_item[id2]$select_item[serial]$select_item[op1]$select_item[id3]$select_item[op2]$select_item[soc1]$select_item[soc2]$select_item[soc3]$select_item[soc4]$select_item[soc5]";   
        $seed_selected = NULL;
    }
    
    //$inventory_modificado = str_replace($select_item[item],$item_completo_modificado , $select_item[item]);
       
    
    /*echo $item_completo_modificado.'<br>';
    echo $item_selected_id[0].'<br>';
    echo $item_selected_id[1].'<br>';*/
    //echo $seed_selected;

    }
    $inventory_modificado .= $select_item[item];
    
}

 $inventory_modificado = str_replace($item_completo_sin_modificar, $item_completo_modificado, $inventory_modificado);
 $inventory_modificado = strtoupper($inventory_modificado);
 $inventory_modificado = Query("update character set inventory = 0x".$inventory_modificado." where AccountID = '$usuario' and name = '$personaje'");
 
 $_SESSION['terminado_seed'] = true;
//echo $inventory_modificado;
    
    


    t_center2();
    //header('Location: ?user_cp=add_seed_in_items');
}


function test(){
    $usuario = base64_decode($_SESSION['usuario']);
    $item_selected = stripslashes($_REQUEST['item_selected']);
    $item_code2 = stripslashes($_REQUEST['item_code22']);

    echo $item_selected;
    echo $item_code2;
}


function t_center1($width,$align){
    ?>
<table width="<?=$width?>%" align="<?=$align?>">
    <tr>
        <td>
    <?php
}

function t_center2(){
    ?>
</td>
</tr>
</table>
<?php
}

function register_form()
{
    ?>
    <form method="post" name=regform action="?page=new_reg">
                    <?php 
                    /*$width = stripslashes($_REQUEST['width']);*/
                    /*echo $width.'width';*/
                    $id = (rand()%99999999);
                    ?>
                    <table align="center" style="text-align: center;
box-shadow: 0px 0px 2px rgba(255,100,0,1);
text-shadow: 0px 0px 2px rgba(255,100,0,1);
border-style: groove;
border: double;
background: -webkit-linear-gradient(top,black,transparent);
background: -moz-linear-gradient(top,black,transparent);
">
                    
                    <tr><td>
                   <input id="inputregister" name="id" type=text value="<?=$id?>" readonly /><br>
                   </td><td><span><?= id_reg;?></span></td></tr>
                    
                    
                   
                   
                   
                    <tr><td>
                   <input id="inputregister" name="user" type=text placeholder="Usuario" maxlength=12 /><br>
                   </td><td><span><?= user;?></span></td></tr>
                
                    <tr><td>
                   <input id="inputregister" name="pass" type=password placeholder="Contraceña" maxlength=12 /><br>
                    </td><td><span><?= pwd1;?></span></td></tr>
                   
                   <tr><td>
                   <input id="inputregister" name="repass" type=password placeholder="Repite Contraceña" maxlength=12 /><br>
                   </td><td><span><?= repwd1;?></span></td></tr>
                   <tr><td>
                   <input id="inputregister" name="email" type=email placeholder="Correo Electronico" /><br>
                   </td><td><span><?= email;?></span></td></tr>
                   
                   <tr><td>
                   <input id="inputregister" name="datebirth" type="date" placeholder="Fecha de Nacimiento" /><br>
                   </td><td><span><?= birthdate;?></span></td></tr>
                   
                   <tr><td>
                   <select id="inputregister" name="gender">
                   <option id="inputregister" name="gender">Hombre</option>
                   <option id="inputregister" name="gender">Mujer</option>
                   </select><br>
                   </td><td><span><?= gender;?></span></td></tr>
                   
                   <tr><td>
                    
                    

                   
<select name="country">
    <?php
for ($i=0; $i < 241; $i++) { 
    echo '<option>'.country($i).'</option>';
}
    ?>
</select>
                   </td><td>

                    <span><?= country;?></span>
        
                   </td></tr>

                   <tr><td>
                   <input id="inputregister" name="code1" type=text value="<?=(rand()*9999);?>" readonly /><br>
                   </td><td><span><?= veri_code;?></span></td></tr>
                   
                   
                   
                   <tr><td colspan="2">
                   <input id="inputregister" name="code2" type=text placeholder="<?= write_code;?>"/><br>
                   </td></tr> 
                   <tr><td>
    
                   <tr><td align="center" colspan="2">
                   <input id="inputregister" style="width: 40%;" type=submit value="<?= reg;?>"/>
                   <input id="inputregister" style="width: 40%;" type=reset value="<?= delete_string;?>" />
                   </td>
                   </tr>
                   </table>
                   </form>

                   <?php
}

function new_reg_form()
{
    $Error=0;

$random = rand(1000000,9000000);

$id = stripcslashes($_POST['id']);
$user = stripslashes($_POST['user']);
$pass = stripslashes($_POST['pass']);
$repass = stripslashes($_POST['repass']);
$email = stripslashes($_POST['email']);    
$datebirth = stripslashes($_POST['datebirth']);
$country = stripslashes($_POST['country']);
$gender = stripslashes($_POST['gender']);
$code1 = stripslashes($_REQUEST['code1']);
$code2 = stripslashes($_REQUEST['code2']);

 if ($code1 != $code2) {
    echo "<span style=\"
        border:1px dashed #c00; 
        color:#c00; 
        padding:6px; 
        background-color:#ffebe8;
        vertical-align: 10px;
        \"><strong>Error: Codigo de Verificacion invalido.</strong></span>
        <br>
        <a href=\"?page=register\">VOLVER</a>" ;
        include('footer.php');
        footer();
        die();
}

$datenow = date("Y-m-d",strtotime("now"));
$dateorigin = $datenow - $datebirth;
if ($dateorigin < 18) {
   echo "<span style=\"
        border:1px dashed #c00; 
        color:#c00; 
        padding:6px; 
        background-color:#ffebe8;
        vertical-align: 10px;
        \"><strong>Atencion: Obligatoriamente debes ser <b>MAYOR DE EDAD</b>
         para utilizar los servicios.</strong></span>
        <br>
        <a href=\"?page=register\">VOLVER</a>" ;
        include('footer.php');
        footer();
        die();
}



        



if (
(eregi("[^a-zA-Z]", $country)) ||
(eregi("[^a-zA-Z0-9_-]", $user)) ||
(eregi("[^a-zA-Z0-9_-]", $pass)) ||
(eregi("[^a-zA-Z0-9_-]", $repass)) ||
(eregi("[^a-zA-Z0-9_-]", $datebirth)) ||
(eregi("[^a-zA-Z]", $gender)) || 
(eregi("[^a-zA-Z0-9\.@_-]", $email))
)
{
echo("<center>
    <font color=red>
        <b>SQL Injection Detectado.</b>
    </font><br>
    <span id=newreg>Por favor utiliza letras(a-Z) y numeros(0-9) solamente.</span>
    </center>");
exit(); 
}


$link=mssql_connect("localhost","aravigel","rti6uewb");
$conectado = mssql_select_db("MuOnline",$link);

/* seleccionando si existe usuario*/

$sql_user_check = mssql_query("select memb___id from memb_info where memb___id='$user'");
$user_check = mssql_num_rows($sql_user_check);


$sql_id_check = mssql_query("select memb_guid from memb_info");
$id_check = mssql_num_rows($sql_id_check);

switch ($gender) {
    case 'Hombre':
        $gender = 1;
        break;
    
    case 'Mujer':
        $gender = 2;
        break;
}

if (empty($user) || empty($pass) || empty($repass)) {
    $Error=1;
    $razon = 'Algunos campos fueron dejados en blanco.';
}

if ($user_check > 0) {
    $razon = 'Este Usuario ya existe.';
    $Error=1;
}
elseif (($user_check > 0) || ($id_check > 0)){ 
    if ($user_check > 0){ 
        $razon = 'Este Usuario ya existe.';
         $Error=1;
         
    } 
    
}

elseif ($pass != $repass) {
     
    $Error=1;
    $razon = 'LAS CONTRACEÑAS NO COINCIDEN.';
    }

if ($Error!=1){

    $post_code_sql = base64_encode($country);
    $id_check = $id_check + 1;
$msquery2 = "SET IDENTITY_INSERT MEMB_INFO ON";
$msquery3 = "INSERT INTO MEMB_INFO (
memb_guid,memb___id,memb__pwd,memb_name,
sno__numb,post_code,addr_info,addr_deta,
tel__numb,phon_numb,mail_addr,
fpas_ques,fpas_answ,job__code,
appl_days,modi_days,out__days,
true_days,mail_chek,bloc_code,
ctl1_code,accountlevel,accountexpiredate) VALUES (
'$id_check','$user','$pass','$user',
'123456789012345678','0','','',
'','','$email',
'','','',
'','','',
'','1','',
'','0','')";
$msresults= mssql_query($msquery2);
$msresults= mssql_query($msquery3);
}

if ($Error==0){
    $razon = 'Usuario Creado Exitosamente!!';
    
}
if ($Error>0){
     $razon .= '\n Usuario no creado';
    
}

if ($Error == 0){
    ?>
    <script>
    function mostraralerta(){
    alert('Usuario Creado Exitosamente!!');
    }
    window.onload=mostraralerta();
    </script>
    <form action="?page=home" method="post">
        <center>
    <input style="width: 50%;" type="submit" value="INICIO"/>
</center>
    </form>
    <?php
    //header('Location: ?page=home');
}
else {
    ?>
    <script>
    function mostraralerta(){
    alert('Razon: \n <?=$razon?>');
    }
    window.onload=mostraralerta();
    </script>
    <form action="?page=home" method="post">
        <center>
    <input style="width: 50%;" type="submit" value="VOLVER"/>
</center>
    </form>
    <?php
     //header('Location: ?page=home');
    
}
}

function contact(){
    ?>
    <table>
        <tr>
            <td>
                <span>USTED PODRA CONTACTAR AL ADMINISTRADOR POR LAS SIGUIENTES VIAS</span>
                <center>
                <br>
                <span>Facebook: DJ Angel Bricourt</span>
                <br>
                <span>Twitter: @djangelbricourt1official</span>
                <br>
                <span>G-Mail: angelbricourt2016@gmail.com</span>
                <br>
                <span>Outlook: angeldavidbetancourt@hotmail.com</span>
                <br>
                <span>WhatsApp: <br></span>
                <span>+58-426-718-29-62</span><br>
                <span>+58-414-216-48-97</span>
                <br>
                <span>YouTube: Angel Bricourt</span>
                <br>
                <span>SoundCloud: Angel Bricourt</span>
                <br>
                <span>Foro TuServerMu.com.ve: Aravigel</span>
                <br>
                <span>Foro IGNetwork.net: Aravigel</span>

                </center>
            </td>
        </tr>
    </table>

<?php }


function terms(){
    ?>
    <table>
        <tr>
            <td>
                <span>A CONTINUACION USTED HARA LECTURA DE </span><br>
                <span>LOS TERMINOS DE USO Y LICENCIA DE USUARIO FINAL</span>
                <ul>
                    <li></li>
                </ul>
            </td>
        </tr>
    </table>

<?php }

function login(){
    ?>
    <center>
    <table>
        <form action="?user_cp=check_user" method="post">
        <tr>
            <td>
                <span>User ID:</span>
            </td>
            <td>
                <input type="text" name="userid" placeholder="USER-ID" maxlength="12"/>
            </td>
        </tr>
        <tr>
            <td>
                <span>Password:</span>
            </td>
            <td>
                <input type="password" name="pwd" placeholder="PASSWORD" maxlength="12"/>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="submit">Log In</button>
            </td>
        </tr>

    </form>
    </table></center>

<?php }

function check_user(){
    $userid = stripslashes($_REQUEST['userid']);
    $pwd = stripslashes($_REQUEST['pwd']);

    $chequeo_user = mssql_query("select memb___id, memb__pwd from memb_info where memb___id='$userid' and memb__pwd='$pwd'");
    $user_cp = mssql_num_rows($chequeo_user);
    $user_cp1 = mssql_fetch_row($chequeo_user);

    ?>
    <br>
    <!--
<div class="progress-bar"></div>
<style>
    :root{
        --bar-color: #8f7a60;
        --fill-size: 0%;

    }
    .progress-bar{
        box-shadow: 0px 0px 2px rgba(255,100,0,1);
        border-style: groove;
        border: double;
        background: -webkit-linear-gradient(top,black,transparent);
        background: -moz-linear-gradient(top,black,transparent);
        position: relative;
        width: 90%;
        height: 20px;
        background-color: #ccc;
        border-radius: 2em;
        overflow: hidden;
    }
    .progress-bar::before{
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background-color: var(--bar-color);
        transform: translateX(-100%);
        animation: fill-bar 10s 0.3s ease-in-out forwards;
    }
    @keyframes fill-bar{
        to {
            content: '';
            transform: translateX(var(--fill-size));
        }
    }
</style>-->
    <?php
    //echo '<br>VERIFICANDO... ESPERO UNOS MOMENTOS...';
    if ($userid == $user_cp1[0] && $pwd == $user_cp1[1]) {
        $usu = base64_encode($user_cp1[0]);
        $pw = base64_encode($user_cp1[1]);
        $_SESSION['usuario'] = $usu;
        $_SESSION['contracena'] = $pw;
        header('Location: ?user_cp=user');
    }
    else {
        echo 'ERROR';
    }
}


function user(){
$usu1 = base64_decode($_SESSION['usuario']);
$pw = base64_decode($_SESSION['contracena']);

$chequeo_user = mssql_query("select memb___id, memb__pwd from memb_info where memb___id='$usu1' and memb__pwd='$pw'");
$user_cp = mssql_num_rows($chequeo_user);
$user_cp1 = mssql_fetch_row($chequeo_user);


 $Query = Query("SELECT * FROM memb_info where memb___id = '$usu1'");
// $Check = Fetch($Query);
// $Check = NumRow($Query);
// $Check = FetchArray($Query);
// $Check = FetchObject($Query);
// $Check = NumQuery($Query);
// $Check = FetchQuery($Query);

//echo $Check;
?>
<style>

    .table_right_1_t{
    list-style-type: none;
    width: 200px;
    height: 60px;
    background-image:url(./img/box.png);
    background-size: 200px 359px;
    background-repeat: no-repeat;
    }
.table_right_1{
    list-style-type: none;
    width: 200px;
    height: 20px;
    background-image:url(./img/box_center.png);
    background-size: 200px 258px;
    background-repeat-x: no-repeat;

    text-align: right;
    font-family: 'Secret Service Typewriter';
    font-size:16px;
    color:#8f7a60;
    text-decoration: none;
    z-index: 9999;
    }
    .table_right_1 ul {
    padding-inline-start: 0px;
    list-style-type: none;
    z-index: 9999;
    }
    
    .table_right_1 ul li {
        z-index: 9999;
    list-style-type: none;
    }
    .table_right_1 ul li:hover {
z-index: 9999;
    list-style-type: disclosure-closed;
    }

    .table_right_1 ul li a {
    list-style-type: none;
    text-align: right;
    width: 170px;
    margin: auto;
    display:block;
    color:#8f7a60;
    text-decoration: none;
    background: linear-gradient(transparent,rgba(0,0,0,0.5),transparent) ;
    border-color:#8f7a60;
    border-style: solid; 
    border-width: 1px;
    border-radius: 10px 0px 10px 0px ;
    box-shadow: 0px 0px 5px rgba(255,100,0,0.5) inset;
    text-shadow: 0px 0px 2px rgba(255,100,0,0.5);
    padding:3px 3px;
    transition: .5s all;
    z-index: 9999;
    }

    .table_right_1 ul li a:hover {

    list-style-type: none;
    /*text-align: left;*/
    background-color: rgba(255,100,0,0.2);
    color:#000;
    text-decoration: none;
    padding-top: 3px;
    padding-left: 5px;
    padding-right: 5px;
    padding-bottom: 3px;
    transform: scale3d(1.1, 1.1, 1.5);
    box-shadow: 0px 0px 5px 5px #8f7a60;
    text-shadow: 0px 0px 2px rgba(255,255,0,1);
    z-index: 9999;
    }
    .table_right_1 ul li a:active {

    list-style-type: none;
    /*text-align: left;*/
    background-color: rgba(255,255,0,0.2);
    color:transparent;
    text-decoration: none;
    
    box-shadow: 0px 0px 5px 5px #8f7a60;
    text-shadow: 0px 0px 2px rgba(255,255,0,1);
    z-index: 9999;
    }
    

    .table_right_1_b{
    list-style-type: none;
    width: 200px;
    height: 41px;
    background-image:url(./img/box_down.png);
    background-size: 200px 41px;
    background-repeat: no-repeat;
    }
</style>
<table align="right" cellpadding="0" cellspacing="0">
    <tr>
        <td class="table_right_1_t">
            <center><span>Panel de Usuario</span></center>
        </td>
    </tr>
    <tr>
        <td class="table_right_1">
<?php

?>
            <ul>

                <li><a href="?user_cp=logout"><?= logout;?></a></li>
                <li><a href="?user_cp=reset"><?= resetcharacter;?></a></li>
                <li><a href="?user_cp=mreset"><?= mresetcharacter;?></a></li>
                <li><a href="?user_cp=add_points"><?= add_points;?></a></li>
                <li><a href="?user_cp=vault"><?= vault;?></a></li>
                <li><a href="?user_cp=inventory"><?= inventory;?></a></li>
                <li><a href="?user_cp=status"><?= status1;?></a></li>
                <li><a href="?user_cp=delete_char"><?= delete_char;?></a></li>
                <li><a href="?user_cp=add_skill"><?= add_skill;?></a></li>    
                <li><a href="?user_cp=buy_vip"><?= buy_vip;?></a></li>                
                <li><a href="?user_cp=webshop"><?= webshop;?></a></li>
                <li><a href="?user_cp=credits"><?= buy_credits;?></a></li>
                <li><a href="?user_cp=c_credits"><?= chg_credits;?></a></li>
                <li><a href="?user_cp=donate"><?= donate;?></a></li>
                <li><a href="?user_cp=maps"><?= maps;?></a></li>

                <!-- <li><a href="?user_cp=add_seed_in_items2">AGREGAR SEED A ITEM</a></li> -->
                <li><a href="?user_cp=add_seed_in_items"><?= add_seed;?></a></li>
                <li><a href="?user_cp=chg_class" ><?= chg_class;?></a></li>

                <TABLE>
                    <TR>
                        <TD width="10%">
                            <HR width=" 80%">
                        </TD>
                        <TD width="70%">
                            <span style="
                            text-align: center;
                            text-shadow: 0px 0px 5px gold;
                            color: darkgray;">▼ <?= special;?> ▼</span>
                        </TD>
                        <TD width="10%">
                            <HR width=" 80%">
                        </TD>
                    </TR>
                </TABLE>
                <li><a href="?user_cp=misions"><?= misions;?></a></li>
                <li><a href="?user_cp=lotery"><?= lotery;?></a></li>
                <li><a href="?user_cp=luck"><?= luck;?></a></li>

            </ul>
        </td>
    </tr>
    <tr>
        <td class="table_right_1_b">
        </td>
    </tr>
</table>

            <?php
            if ($_REQUEST['user_cp'] == 'user') {
                ?>
<table width="70%" height="50px">
    <tr>
        <td>
        <?php 
        t_center1(130,left);
        top_bar($usu1,'HOME',center);
        t_center2();
        ?>
           <!-- <span style="display: block; 
           background: linear-gradient(black,rgba(255,0,0,0.5),black);
           text-shadow: 0px 0px 2px rgba(255,255,100,0.5);
        box-shadow: 0px 0px 15px rgba(255,255,100,0.5);">Bienvenido <?=$usu1?></span>  -->
        </td>
    </tr>
    <tr>
        <td>
            <?php
            news_page();
            ?>

        </td>
    </tr>
</table>
<?php
        }
            ?>



<?php
}

function logout()
{
  $usuario = base64_decode($_SESSION['usuario']);
  $pwd = base64_decode($_SESSION['contracena']);
$chequeo_user = mssql_query("select memb___id, memb__pwd from memb_info where memb___id='$usuario' and memb__pwd='$pwd'");
$user_cp = mssql_num_rows($chequeo_user);
$user_cp1 = mssql_fetch_row($chequeo_user);


if ($user_cp == 1 && $user_cp1[0] == $usuario && $user_cp1[1] == $pwd) {
    unset($_SESSION['usuario']);
    unset($_SESSION['contracena']);
    echo $_SESSION['usuario'];
    echo $_SESSION['contracena'];
    session_unregister('usuario');
    session_destroy();
    session_destroy(SESSION_NAME);

    header('Location: ?page=home');
}

}

function news_page(){
    include('./news.php');
}
    
function slider(){?>
    <style type="text/css">
        iframe{
            border-style: groove;
            box-shadow: 0px 0px 15px #8f7a60;
            background-color: #000;
            border-image: url('img/border.png') 4 stretch;
            /*background-image: url('img/12.gif');
            background-repeat-y: no-repeat;
            padding: 0px;
            background-size: 40% 64px; 
            background-position: bottom center;*/
            cursor: url(img/cursor/1.cur), auto;

        }
    </style>
<iframe src="resource/slider.php" width="62%" height="220px" scrolling="no"></iframe>
    <?
}

function chat_area(){
    $usuario = base64_decode(stripslashes($_SESSION['usuario']));
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    ?>
    <style type="text/css">
        iframe{
            border-style: none;
            box-shadow: inset 0px 0px 15px 5px rgba(255,100,255,0.2);
            background-color: #000;
            border-image: url('img/border.png') 4 stretch;
            /*background-image: url('img/12.gif');
            background-repeat-y: no-repeat;
            padding: 0px;
            background-size: 40% 64px; 
            background-position: bottom center;*/

        }
    </style>
<iframe src="chat.php" width="70%" height="2350px" scrolling="no" border="0"></iframe>
<?php
}

function credits(){
    t_center1(70,left);
    ?>
    <table>
        <tr>
            <td>
            <span><input type="submit" value="COMPRAR"> 500 Creditos * 10$</span>
            </td>
        </tr>
        <tr>
            <td>
            <span><input type="submit" value="COMPRAR"> 1500 Creditos * 25$</span>
            </td>
        </tr>
        <tr>
            <td>
            <span><input type="submit" value="COMPRAR"> 3500 Creditos * 35$</span>
            </td>
        </tr>
        <tr>
            <td>
            <span><input type="submit" value="COMPRAR"> 5000 Creditos * 50$</span>
            </td>
        </tr>
    </table>    
    <?
    t_center2();
}

function luck(){
    $usuario = base64_decode(stripslashes($_SESSION['usuario']));
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);

    ?>
    <table width="100%">
        <tr>
            <td>
            <span style="font-weight: bold;text-align: center;">.: PARTICIPAR EN RIFAS :.</span>
            <blockquote>El registro de un ticket se podra comprar con:</blockquote>
            <blockquote>&nbsp; CREDITOS, PC POINTS<!-- , PAGOS ELECTRONICOS --></blockquote>
            <blockquote>El sorteo de la rifa se realizar&aacute; semanal <!-- todos los sabados a las 20:00 Hrs (8:00 PM) --></blockquote>
            <blockquote>.: PREMIOS :.</blockquote>
            <blockquote>PC POINTS, CREDITOS, SETS, MISC, ENTRE OTROS.</blockquote>
            </td>
        </tr>
      </table>
      <table width="100%">
        <tr>
            <td colspan="2">
              <center>  
            <span style="
            font-weight: bold;
            text-align: center;
            width: 100%;">.: COMPRAR TICKET :.</span> </center>           
            </td>

        </tr>
        <tr>
            <td>
            <span style="text-align: center;">Usuario: </span>            
            </td>
            <td>
                <input type="text" name="user" value="<?=$usuario;?>" readonly >
            </td>
        </tr>
        <tr>
            <td>
            <span style="font-weight: bold;text-align: center;">Comprar Con: </span>            
            </td>
            <td>
                <select name="pago" form="luck">
                    <option value="0">Creditos</option>
                    <option value="1">PC Points</option>
                    <!-- <option value="2">Pago Electronico</option> -->
                </select> 
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <form action="?user_cp=luck1" method="post" id="luck">
                    <input type="submit" value="CONTINUAR">
                </form>
            </td>
        </tr>
    </table>

    <?
    t_center2();
}

function luck1(){
    $usuario = base64_decode(stripslashes($_SESSION['usuario']));
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);
    $select_rifas_on = Query("select fecha_rifa,tipo,tickets,premio,id,Nombre from rifas_system where rifa_on_off = '1'");
    
    $rifas = Fetch($select_rifas_on);
    $select_ticket = Query("select tickets_reg,tickets_dis,tickets_com,id,Nombre from rifas_system2 where id = '$rifas[4]' and Nombre = '$rifas[5]' ");
    $tickets_reg = Fetch($select_ticket);

    $pago = stripslashes($_REQUEST['pago']);
    ?>
    <table width="100%">
        <tr>
            <td width="100%">
            <center>
                <span>Rifa para el dia <?=$rifas[0];?></span>
            </center>
            </td>
        </tr>
        <tr>
            <td width="100%">
            <center>
                <? 
                switch ($pago) {
                    case '0':
                        $creditos1 = Query("Select credits from Memb_credits where AccountID = '$usuario'") ;
                        $creditos = Fetch($creditos1);
                        $pago_string = "Creditos:";
                        break;
                    case '1':
                        $creditos1 = Query("Select Pcpoint from PCPointData where AccountID = '$usuario'") ;
                        $creditos = Fetch($creditos1);
                        $pago_string = "Pc Points:";
                        break;
                    case '2':
                        $pago_string = "Pago Electronico";
                        break;
                    
                }
                
                ?>
                <span><?=$pago_string;?> <?=$creditos[0];?></span>
            </center>
            </td>
        </tr>
        <tr><?
                
                $tickets_registrados = split(',', $tickets_reg[0]);
                /*echo "$tickets_reg[0]";
                echo "$tickets_registrados[1]";*/

                ?>
            <td width="100%">
            <center>
                <span>Tickets Disponibles: <?=$tickets_reg[2] - count($tickets_registrados);?> / <?=$tickets_reg[2];?></span>
            </center>
            </td>
        </tr>
        <tr><?
        $selecciona_tickets1 = Query("select numero from rifas_system3 where usuario = '$usuario' order by numero asc");
        $numm = NumRow($selecciona_tickets1);
                ?>
            <td width="100%">
            <center>
                <span>Tickets Registrados Por usted:<br> 
                    <?
                    for ($i=0; $i < $numm; $i++) { 
                        $sel_ticket = Fetch($selecciona_tickets1);
                        ?>
                        <span><?=$sel_ticket[0]?>,</span>
                        <?
                    }
                    ?>
                        
                    </span>
            </center>
            </td>
        </tr>
        <tr>
            <td width="100%">
                

                <?
                    for ($i=1; $i < $tickets_reg[2]+1; $i++) { 
                       for ($a=0; $a < count($tickets_registrados); $a++) { 
                            if ($tickets_registrados[$a] == $i) {
                                ?>
                                <table style="float: left;">
                            <tr>
                                <td>
                                <input title="Ticket <?=$i?> No Disponible" style="
                                width: 40px;
                                background: #f00;
                                " type="button"  value="<?=$i?>" disabled>
                                </td>
                            </tr>
                        </table>
                                <?
                                $i+=1;
                            }
                        }
                        ?>
                        
                        <table style="float: left;">
                            <tr>
                                <td>
                                    <form action="?user_cp=reg_number" method="post">
                                    <input type="hidden" name="pago" value="<?=$pago;?>">   
                                    <input type="hidden" name="ticketnumero" value="<?=$i;?>">
                                    <input type="hidden" name="id_rifa" value="<?=$tickets_reg[3];?>">
                                    <input type="hidden" name="nombre_rifa" value="<?=$tickets_reg[4];?>">
                                    
                                <input title="Ticket <?=$i?> Disponible" style="
                                width: 40px;
                                
                                " type="submit"  value="<?=$i?>" >
                                    </form>
                                </td>
                            </tr>
                        </table>
                        <?
                    }
                     
                    ?>
              
            </td>
        </tr>
    </table>
    <?
    t_center2();

}

function reg_number(){
    $usuario = base64_decode(stripslashes($_SESSION['usuario']));
    top_bar($usuario,strtoupper($_REQUEST['user_cp']),center);
    t_center1(70,left);
    $pago = stripslashes($_REQUEST['pago']);
    $ticket = stripslashes($_REQUEST['ticketnumero']);
    $id_rifa = stripslashes($_REQUEST['id_rifa']);
    $nombre_rifa = stripslashes($_REQUEST['nombre_rifa']);
    /*echo "$pago $ticket";*/
    switch ($pago) {
        case '0':
            $act_num1 = Query("select tickets_reg from rifas_system2 where id = '$id_rifa' and Nombre = '$nombre_rifa'");
            $act_num = Fetch($act_num1);
            $actu = str_replace($act_num[0], "$act_num[0],$ticket", $act_num[0]);

            $descontar_crd1 = Query("select credits from Memb_credits where AccountID = '$usuario'") ;
            $crd = Fetch($descontar_crd1);
            if ($crd[0] <= 0 || $crd[0] == '') {
                echo "Error usted no tiene suficientes Creditos<br>";
                echo "<a href='?user_cp=luck' style='color: red;text-decoration:none;'>VOLVER</a>";
            }
            $crd[0] -= 50;
            /*echo "$act_num[0]<br> $actu";*/
            if ($crd[0] >= 0) {
            Query("update rifas_system2 set tickets_reg = '$actu' where id = '$id_rifa' and Nombre = '$nombre_rifa'");
            Query("update Memb_credits set credits = '$crd[0]' where AccountID = '$usuario'");
            Query("insert into rifas_system3 (id,Nombre,numero,usuario,pago)values('$id_rifa','$nombre_rifa','$ticket','$usuario','$pago')");
            header('Location: ?user_cp=luck');
            }
            
            break;

        case '1':
            $act_num1 = Query("select tickets_reg from rifas_system2 where id = '$id_rifa' and Nombre = '$nombre_rifa'");
            $act_num = Fetch($act_num1);
            $actu = str_replace($act_num[0], "$act_num[0],$ticket", $act_num[0]);

            $descontar_crd1 = Query("select Pcpoint from PCPointData where AccountID = '$usuario'") ;
            $crd = Fetch($descontar_crd1);
                if ($crd[0] <= 0 || $crd[0] == '') {
                echo "Error usted no tiene suficientes Pcpoint<br>";
                echo "<a href='?user_cp=luck' style='color: red;text-decoration:none;'>VOLVER</a>";
            }
            $crd[0] -= 30;
            /*echo "$act_num[0]<br> $actu";*/
            if ($crd[0] >= 0) {
            Query("update rifas_system2 set tickets_reg = '$actu' where id = '$id_rifa' and Nombre = '$nombre_rifa'");
            Query("update PCPointData set Pcpoint = '$crd[0]' where AccountID = '$usuario'");
            Query("insert into rifas_system3 (id,Nombre,numero,usuario,pago)values('$id_rifa','$nombre_rifa','$ticket','$usuario','$pago')");
            header('Location: ?user_cp=luck');
            }
            
            break;
        case '2':
            $act_num1 = Query("select tickets_reg from rifas_system2 where id = '$id_rifa' and Nombre = '$nombre_rifa'");
            $act_num = Fetch($act_num1);
            $actu = str_replace($act_num[0], "$act_num[0],$ticket", $act_num[0]);

            $descontar_crd1 = Query("select Pcpoint from PCPointData where AccountID = '$usuario'") ;
            $crd = Fetch($descontar_crd1);

            $crd[0] -= 30;
            /*echo "$act_num[0]<br> $actu";*/
            if ($crd[0] >= 0) {
            Query("update rifas_system2 set tickets_reg = '$actu' where id = '$id_rifa' and Nombre = '$nombre_rifa'");
            Query("update PCPointData set Pcpoint = '$crd[0]' where AccountID = '$usuario'");
            Query("insert into rifas_system3 (id,Nombre,numero,usuario,pago)values('$id_rifa','$nombre_rifa','$ticket','$usuario','$pago')");
            header('Location: ?user_cp=luck');
            }
            
            break;

        default:
            # code...
            break;
    }
    t_center2();

}

function misions()
{
    $usuario = base64_decode($_SESSION['usuario']);
        $personaje1 = Query("select name,class,clevel,substring(inventory,($i * 16 + 1),16) from character where accountid = '$usuario'");
        $quest1 = Query("select substring(quest,(0 * 16 + 1),16) from character where accountid = '$usuario' and name = 'Blessiel'");
        $quest = Fetch($quest1);
        $quest2 = bin2hex($quest[0]);
        $quest2 = strtoupper($quest2);
        if ($quest2 == 'FEFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF') {
            # code...
            echo "$quest2";
        }
        
    
}

function Check_Jobs(){
    $fecha_hoy = date('d M Y',strtotime('now -4 Hours -30 minutes'));
    
    $comp_rifa = Query("select id,nombre,fecha_rifa from rifas_system");

    $fecha_hoy = str_replace("Jan", "ene", $fecha_hoy);
    $fecha_hoy = str_replace("Feb", "feb", $fecha_hoy);
    $fecha_hoy = str_replace("Mar", "mar", $fecha_hoy);
    $fecha_hoy = str_replace("Apr", "abr", $fecha_hoy);
    $fecha_hoy = str_replace("May", "may", $fecha_hoy);
    $fecha_hoy = str_replace("Jun", "jun", $fecha_hoy);
    $fecha_hoy = str_replace("Jul", "jul", $fecha_hoy);
    $fecha_hoy = str_replace("Aug", "ago", $fecha_hoy);
    $fecha_hoy = str_replace("Sep", "sep", $fecha_hoy);
    $fecha_hoy = str_replace("Oct", "oct", $fecha_hoy);
    $fecha_hoy = str_replace("Nov", "nov", $fecha_hoy);
    $fecha_hoy = str_replace("Dec", "dic", $fecha_hoy);
    
    for ($i=0; $i < 1; $i++) { 
    $rifa1 = Fetch($comp_rifa);
    $rifa1[2] = substr($rifa1[2], 0,11);
    /*echo "$rifa $fecha_hoy $rifa1[2]";*/
    if ($fecha_hoy == $rifa1[2]) {
        $ganador1 = Query("select numero_ganador from rifas_system4 where id = '$rifa1[0]' ");  
        $ganador  = Fetch($ganador1);
        $ganador2 = Query("select usuario,numero from rifas_system3 where numero = '$ganador[0]'");
        $ganador3 = Fetch($ganador2);

        $comp_rifa = Query("select id,nombre,fecha_rifa,tipo from rifas_system");
        $rifa1 = Fetch($comp_rifa);
        if ($rifa1[3] == 3) {
          /*echo "Set";*/
        }
        /*echo "$ganador[0] $ganador3[0]";*/
    }
    }
    
    // 
}





    function MSSQL_Log($SQL_Log, $Command)
    {
        @mkdir("modules/Logs");
        if(!file_exists("modules/Logs/CTM_MSSQL.htm"))
        {
            $Creat = @fopen("modules/Logs/CTM_MSSQL.htm", "a+");
            @fwrite($Creat, "*******************************************<br />\n -> Effect Web ".base64_decode(Web_Version)."<br />\n -> MSSQL Security Log<br />\n -> Powered by Erick-Master<br />\n -> CTM Team Softwares<br />\n -> www.ctmts.com.br<br />\n*******************************************<br />\n\n");
            @fclose($Creat);
        }
        
        $Log .= "&bull; Date: <strong>".date("d/m/Y")."</strong><br />\n";
        $Log .= "&bull; Hour: <strong>".date("H:i:s")."</strong><br />\n";
        $Log .= "&bull; Time: <strong>".time()."</strong><br />\n";
        $Log .= "&bull; Recent IP Detected: <strong>".$_SERVER["REMOTE_ADDR"]."</strong><br />\n";
        $Log .= "&bull; File Error: <strong>".__FILE__."</strong><br />\n";
        $Log .= "&bull; Request: <strong>".$_SERVER["REQUEST_URI"]."</strong><br />\n";
        $Log .= "&bull; Command Fail: <strong>".$Command."</strong><br />\n";
        $Log .= "&bull; Exec: <strong>".$SQL_Log."</strong><br />\n";
        $Log .= "==============================================================================================================<br />\n";
        
        $Log_File = @fopen("modules/Logs/CTM_MSSQL.htm", "a");
        @fwrite($Log_File, $Log);
        @fclose($Log_File);
    }
    function Query($CTM_MSSQL)
    {
        $Query = @mssql_query($CTM_MSSQL);
        if($Query == FALSE)
        {
            if(constant("MSSQL_Security_Log") == TRUE)
            {
                MSSQL_Log($CTM_MSSQL, "Query");
            }
            exit("<span style=\"
                border:1px dashed #c00; 
                color:#c00; 
                padding:6px; 
                background-color:#ffebe8;\">
                TNG-Error #2: Error al ejecutar Query : <strong>\"{$CTM_MSSQL}\"</strong></span>");
        }
        return $Query;
    }
    function Fetch($CTM_MSSQL)
    {
        return @mssql_fetch_row($CTM_MSSQL);
    }
    function NumRow($CTM_MSSQL)
    {
        return @mssql_num_rows($CTM_MSSQL);
    }
    function FetchArray($CTM_MSSQL)
    {
        return @mssql_fetch_array($CTM_MSSQL);
    }
    function FetchObject($CTM_MSSQL)
    {
        return @mssql_fetch_object($CTM_MSSQL);
    }
    function NumQuery($CTM_MSSQL)
    {
        return @mssql_num_rows($this->Query($CTM_MSSQL));
    }
    function FetchQuery($CTM_MSSQL)
    {
        return @mssql_fetch_row($this->Query($CTM_MSSQL));
    }




?>