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
// SWORDS
define(FLAMBERGE1,  '1a');	define(FLAMBERGE2,  '00');
define(BREAKER1,    '1b');	define(BREAKER2, 	'00');
define(IMPERIALSW1,	'1c');	define(IMPERIALSW2, '00');
// MACES
define(FROSTM1,  	'10');	define(FROSTM2,  	'20');

// SCEPTERS
define(ABSOLUTE1,  	'11');	define(ABSOLUTE2,  	'20');

// BOWS
define(STINGER1,  	'17');	define(STINGER2,  	'40');

// STAFF
define(DEADLY1,  	'1e');	define(DEADLY2,  	'50');
define(IMPERIALST1, '1f');	define(IMPERIALST2,	'50');


// SHIELDS
define(CRIMSON1,  	'11');	define(CRIMSON2,  	'60');
define(SALAMANDER1, '12');	define(SALAMANDER2, '60');
define(FROSTSH1,  	'13');	define(FROSTSH2,  	'60');
define(GUARDIAN1,  	'14');	define(GUARDIAN2,  	'60');

// SETS
define(TITANH1,  	'2d');	define(TITANH2,  	'70');
define(TITANA1,  	'2d');	define(TITANA2,  	'80');
define(TITANP1,  	'2d');	define(TITANP2,  	'90');
define(TITANG1,  	'2d');	define(TITANG2,  	'a0');
define(TITANB1,  	'2d');	define(TITANB2,  	'b0');

define(BRAVEH1,  	'2e');	define(BRAVEH2,  	'70');
define(BRAVEA1,  	'2e');	define(BRAVEA2,  	'80');
define(BRAVEP1,  	'2e');	define(BRAVEP2,  	'90');
define(BRAVEG1,  	'2e');	define(BRAVEG2,  	'a0');
define(BRAVEB1,  	'2e');	define(BRAVEB2,  	'b0');

define(SERAPHIMH1,  '31');	define(SERAPHIMH2,  '70');
define(SERAPHIMA1,  '31');	define(SERAPHIMA2,  '80');
define(SERAPHIMP1,  '31');	define(SERAPHIMP2,  '90');
define(SERAPHIMG1,  '31');	define(SERAPHIMG2,  'a0');
define(SERAPHIMB1,  '31');	define(SERAPHIMB2,  'b0');

define(DIVINEH1,  	'32');	define(DIVINEH2,  	'70');
define(DIVINEA1,  	'32');	define(DIVINEA2,  	'80');
define(DIVINEP1,  	'32');	define(DIVINEP2,  	'90');
define(DIVINEG1,  	'32');	define(DIVINEG2,  	'a0');
define(DIVINEB1,  	'32');	define(DIVINEB2,  	'b0');

define(KINGSH1,  	'33');	define(KINGSH2,  	'70');
define(KINGSA1,  	'33');	define(KINGSA2,  	'80');
define(KINGSP1,  	'33');	define(KINGSP2,  	'90');
define(KINGSG1,  	'33');	define(KINGSG2,  	'a0');
define(KINGSB1,  	'33');	define(KINGSB2,  	'b0');

define(HADESH1,  	'34');	define(HADESH2,  	'70');
define(HADESA1,  	'34');	define(HADESA2,  	'80');
define(HADESP1,  	'34');	define(HADESP2,  	'90');
define(HADESG1,  	'34');	define(HADESG2,  	'a0');
define(HADESB1,  	'34');	define(HADESB2,  	'b0');

define(DESTROYERA1, '30');	define(DESTROYERA2, '80');
define(DESTROYERP1, '30');	define(DESTROYERP2, '90');
define(DESTROYERG1, '30');	define(DESTROYERG2, 'a0');
define(DESTROYERB1, '30');	define(DESTROYERB2, 'b0');

define(PHANTOMA1,  	'2f');	define(PHANTOMA2,  	'80');
define(PHANTOMP1,  	'2f');	define(PHANTOMP2,  	'90');
define(PHANTOMG1,  	'2f');	define(PHANTOMG2,  	'a0');
define(PHANTOMB1,  	'2f');	define(PHANTOMB2,  	'b0');

define(SEEDPREFIX2,  'c0');

define(SEED1_FIRE,  	 '64');	
define(SEED1_WATER,  	 '65');	
define(SEED1_ICE,  		 '66');	
define(SEED1_WIND,  	 '67');	
define(SEED1_LIGHTNING,  '68');	
define(SEED1_GROUND,  	 '69');	

define(SEED2_FIRE,  	 '6a');	
define(SEED2_WATER,  	 '6b');	
define(SEED2_ICE,  		 '6c');	
define(SEED2_WIND,  	 '6d');	
define(SEED2_LIGHTNING,  '6e');	
define(SEED2_GROUND,  	 '6f');	

define(SEED3_FIRE,  	 '70');	
define(SEED3_WATER,  	 '71');	
define(SEED3_ICE,  		 '72');	
define(SEED3_WIND,  	 '73');	
define(SEED3_LIGHTNING,  '74');	
define(SEED3_GROUND,  	 '75');	

define(SEED4_FIRE,  	 '76');	
define(SEED4_WATER,  	 '77');	
define(SEED4_ICE,  		 '78');	
define(SEED4_WIND,  	 '79');	
define(SEED4_LIGHTNING,  '7a');	
define(SEED4_GROUND,  	 '7b');	

define(SEED5_FIRE,  	 '7c');	
define(SEED5_WATER,  	 '7d');	
define(SEED5_ICE,  		 '7e');	
define(SEED5_WIND,  	 '7f');	
define(SEED5_LIGHTNING,  '80');	
define(SEED5_GROUND,  	 '81');	

$item_socket_option1 = array(
	'Seed1Fire1'		=> '01' ,
	'Seed1Fire2'		=> '02' ,
	'Seed1Fire3'		=> '03' ,
	'Seed1Fire4'		=> '04' ,
	'Seed1Fire5'		=> '05' ,
	'Seed1Fire6'		=> '06' ,

	'Seed2Fire7'		=> '33' ,
	'Seed2Fire8'		=> '34' ,
	'Seed2Fire9'		=> '35' ,
	'Seed2Fire10'		=> '36' ,
	'Seed2Fire11'		=> '37' ,
	'Seed2Fire12'		=> '38' ,

	'Seed3Fire13'		=> '65' ,
	'Seed3Fire14'		=> '66' ,
	'Seed3Fire15'		=> '67' ,
	'Seed3Fire16'		=> '68' ,
	'Seed3Fire17'		=> '69' ,
	'Seed3Fire18'		=> '6a' ,

	'Seed4Fire19'		=> '97' ,
	'Seed4Fire20'		=> '98' ,
	'Seed4Fire21'		=> '99' ,
	'Seed4Fire22'		=> '9a' ,
	'Seed4Fire23'		=> '9b' ,
	'Seed4Fire24'		=> '9c' ,

	'Seed5Fire25'		=> 'c9' ,
	'Seed5Fire26'		=> 'ca' ,
	'Seed5Fire27'		=> 'cb' ,
	'Seed5Fire28'		=> 'cc' ,
	'Seed5Fire29'		=> 'cd' ,
	'Seed5Fire30'		=> 'ce' ,

	'Seed1Water1'		=> '0b' ,
	'Seed1Water2'		=> '0c' ,
	'Seed1Water3'		=> '0d' ,
	'Seed1Water4'		=> '0e' ,
	'Seed1Water5'		=> '0f' ,

	'Seed2Water7'		=> '3d' ,
	'Seed2Water8'		=> '3e' ,
	'Seed2Water9'		=> '3f' ,
	'Seed2Water10'		=> '40' ,
	'Seed2Water11'		=> '41' ,

	'Seed3Water13'		=> '6f' ,
	'Seed3Water14'		=> '70' ,
	'Seed3Water15'		=> '71' ,
	'Seed3Water16'		=> '72' ,
	'Seed3Water17'		=> '73' ,

	'Seed4Water19'		=> 'a1' ,
	'Seed4Water20'		=> 'a2' ,
	'Seed4Water21'		=> 'a3' ,
	'Seed4Water22'		=> 'a4' ,
	'Seed4Water23'		=> 'a5' ,

	'Seed5Water25'		=> 'D3' ,
	'Seed5Water26'		=> 'D4' ,
	'Seed5Water27'		=> 'D5' ,
	'Seed5Water28'		=> 'D6' ,
	'Seed5Water29'		=> 'D7' ,

	'Seed1Ice1'			=> '11' ,
	'Seed1Ice2'			=> '12' ,
	'Seed1Ice3'			=> '13' ,
	'Seed1Ice4'			=> '14' ,
	'Seed1Ice5'			=> '15' ,

	'Seed2Ice7'			=> '43' ,
	'Seed2Ice8'			=> '44' ,
	'Seed2Ice9'			=> '45' ,
	'Seed2Ice10'		=> '46' ,
	'Seed2Ice11'		=> '47' ,

	'Seed3Ice13'		=> '75' ,
	'Seed3Ice14'		=> '76' ,
	'Seed3Ice15'		=> '77' ,
	'Seed3Ice16'		=> '78' ,
	'Seed3Ice17'		=> '79' ,

	'Seed4Ice19'		=> 'a7' ,
	'Seed4Ice20'		=> 'a8' ,
	'Seed4Ice21'		=> 'a9' ,
	'Seed4Ice22'		=> 'aa' ,
	'Seed4Ice23'		=> 'ab' ,

	'Seed5Ice25'		=> 'd9' ,
	'Seed5Ice26'		=> 'da' ,
	'Seed5Ice27'		=> 'db' ,
	'Seed5Ice28'		=> 'dc' ,
	'Seed5Ice29'		=> 'dd' ,

	'Seed1Wind1'		=> '16' ,
	'Seed1Wind2'		=> '17' ,
	'Seed1Wind3'		=> '18' ,
	'Seed1Wind4'		=> '19' ,
	'Seed1Wind5'		=> '1a' ,

	'Seed2Wind7'		=> '48' ,
	'Seed2Wind8'		=> '49' ,
	'Seed2Wind9'		=> '4a' ,
	'Seed2Wind10'		=> '4b' ,
	'Seed2Wind11'		=> '4c' ,

	'Seed3Wind13'		=> '7a' ,
	'Seed3Wind14'		=> '7b' ,
	'Seed3Wind15'		=> '7c' ,
	'Seed3Wind16'		=> '7d' ,
	'Seed3Wind17'		=> '7e' ,

	'Seed4Wind19'		=> 'ac' ,
	'Seed4Wind20'		=> 'ad' ,
	'Seed4Wind21'		=> 'ae' ,
	'Seed4Wind22'		=> 'af' ,
	'Seed4Wind23'		=> 'b0' ,

	'Seed5Wind25'		=> 'de' ,
	'Seed5Wind26'		=> 'df' ,
	'Seed5Wind27'		=> 'e0' ,
	'Seed5Wind28'		=> 'e1' ,
	'Seed5Wind29'		=> 'e2' ,

	'Seed1Lightning1'		=> '1e' ,
	'Seed1Lightning2'		=> '1f' ,
	'Seed1Lightning3'		=> '20' ,
	'Seed1Lightning4'		=> '21' ,

	'Seed2Lightning7'		=> '50' ,
	'Seed2Lightning8'		=> '51' ,
	'Seed2Lightning9'		=> '52' ,
	'Seed2Lightning10'	=> '53' ,

	'Seed3Lightning13'	=> '82' ,
	'Seed3Lightning14'	=> '83' ,
	'Seed3Lightning15'	=> '84' ,
	'Seed3Lightning16'	=> '85' ,

	'Seed4Lightning19'	=> 'b4' ,
	'Seed4Lightning20'	=> 'b5' ,
	'Seed4Lightning21'	=> 'b6' ,
	'Seed4Lightning22'	=> 'b7' ,

	'Seed5Lightning25'	=> 'e6' ,
	'Seed5Lightning26'	=> 'e7' ,
	'Seed5Lightning27'	=> 'e8' ,
	'Seed5Lightning28'	=> 'e9' ,

	'Seed1Ground1'	=> '25' ,
	'Seed2Ground2'	=> '57' ,
	'Seed3Ground3'	=> '89' ,
	'Seed4Ground4'	=> 'bb' ,
	'Seed4Ground5'	=> 'ed' 


);

$item_socket_option = array(
	'Seed Spear 1 (Fire)'      => '64' ,
	'Seed Spear 1 (Water)'     => '65' ,
	'Seed Spear 1 (Ice)'       => '66' ,
	'Seed Spear 1 (Wind)'  	   => '67' ,
	'Seed Spear 1 (Lightning)' => '68' ,
	'Seed Spear 1 (Ground)'    => '69' ,

	'Seed Spear 2 (Fire)'      => '6A' ,
	'Seed Spear 2 (Water)'     => '6B' ,
	'Seed Spear 2 (Ice)'       => '6C' ,
	'Seed Spear 2 (Wind)'  	   => '6D' ,
	'Seed Spear 2 (Lightning)' => '6E' ,
	'Seed Spear 2 (Ground)'    => '6F' ,

	'Seed Spear 3 (Fire)'      => '70' ,
	'Seed Spear 3 (Water)'     => '71' ,
	'Seed Spear 3 (Ice)'       => '72' ,
	'Seed Spear 3 (Wind)'  	   => '73' ,
	'Seed Spear 3 (Lightning)' => '74' ,
	'Seed Spear 3 (Ground)'    => '75' ,

	'Seed Spear 4 (Fire)'      => '76' ,
	'Seed Spear 4 (Water)'     => '77' ,
	'Seed Spear 4 (Ice)'       => '78' ,
	'Seed Spear 4 (Wind)'  	   => '79' ,
	'Seed Spear 4 (Lightning)' => '7A' ,
	'Seed Spear 4 (Ground)'    => '7B' ,

	'Seed Spear 5 (Fire)'      => '7C' ,
	'Seed Spear 5 (Water)'     => '7D' ,
	'Seed Spear 5 (Ice)'       => '7E' ,
	'Seed Spear 5 (Wind)'  	   => '7F' ,
	'Seed Spear 5 (Lightning)' => '80' ,
	'Seed Spear 5 (Ground)'    => '81'
);



?>