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
$item_code1 = array(
	'1a' => '1a', // Flamberge
	'1b' => '1b', // Breaker
	'1c' => '1c', // Imperial
	'10' => '10', // FROST
	'11' => '11', // ABSOLUTE
	'17' => '17', // DARK
	'1e' => '1e', // DEADLY
	'1f' => '1f', // Imperial Staff
    '11' => '11', // CRIMSON


    '12' => '12', // SALAMANDER
    '13' => '13', // FROST
    '14' => '14', // GUARDIAN
    '2d' => '2d', // TITAN
    '2e' => '2e', // BRAVE
    '31' => '31', // SERAPHIM
    '32' => '32', // DIVINE
    '33' => '33', // KINGS
    '34' => '34', // HADES
    '30' => '30', // DESTROYER
    '2f' => '2f'  // PHANTOM
	 );
$item_code2 = array(
	'00' => '00',
	'20' => '20',
	'40' => '40',
	'50' => '50',
	'60' => '60',
	'70' => '70',
	'80' => '80',
	'90' => '90',
	'a0' => 'a0',
	'b0' => 'b0'
);

$item_name1 = array(
	'1a' => 'Flamberge', // Flamberge
	'1b' => 'Breaker', // Breaker
	'1c' => 'Imperial', // Imperial
	'10' => 'Frost', // Frost
	'11' => 'Absolute', // Absolute
	'17' => 'Dark Stinger', // Dark
	'1e' => 'Deadly', // Deadly
	'1f' => 'Imperial', // Imperial Staff
    '11' => 'Crimson Glory', // Crimson
    '12' => 'Salamander', // Salamander
    '13' => 'Frost', // Frost
    '14' => 'Guardian', // Guardian
    '2d' => 'Titan', // Titan
    '2e' => 'Brave', // Brave
    '31' => 'Seraphim', // Seraphim
    '32' => 'Divine', // Divine
    '33' => 'Royal', // Kings
    '34' => 'Hades', // Hades
    '30' => 'Destroyer', // Destroyer
    '2f' => 'Phantom'  // Phantom
	 );
$item_name2 = array(
	'00' => 'Sword',
	'20' => 'Scepter',
	'40' => 'Bow',
	'50' => 'Staff',
	'60' => 'Shield',
	'70' => 'Helm',
	'80' => 'Armor',
	'90' => 'Pants',
	'a0' => 'Gloves',
	'b0' => 'Boots'
);



// SEEDS
$seed_code1 = array(
	'64' => '64', // Seed 1 Fire
	'65' => '65', // Seed 1 Water 
	'66' => '66', // Seed 1 Ice 
	'67' => '67', // Seed 1 Wind 
	'68' => '68', // Seed 1 Lightning 
	'69' => '69', // Seed 1 Ground 

	'6a' => '6a', // Seed 2 Fire 
	'6b' => '6b', // Seed 2 Water 
	'6c' => '6c', // Seed 2 Ice 
	'6d' => '6d', // Seed 2 Wind 
	'6e' => '6e', // Seed 2 Lightning 
	'6f' => '6f', // Seed 2 Ground 

	'70' => '70', // Seed 3 Fire 
	'71' => '71', // Seed 3 Water 
	'72' => '72', // Seed 3 Ice 
	'73' => '73', // Seed 3 Wind 
	'74' => '74', // Seed 3 Lightning 
	'75' => '75', // Seed 3 Ground

	'76' => '76', // Seed 4 Fire 
	'77' => '77', // Seed 4 Water 
	'78' => '78', // Seed 4 Ice 
	'79' => '79', // Seed 4 Wind 
	'7a' => '7a', // Seed 4 Lightning 
	'7b' => '7b', // Seed 4 Ground

	'7c' => '7c', // Seed 5 Fire 
	'7d' => '7d', // Seed 5 Water 
	'7e' => '7e', // Seed 5 Ice 
	'7f' => '7f', // Seed 5 Wind 
	'80' => '80', // Seed 5 Lightning 
	'81' => '81'  // Seed 5 Ground
);



$seed_code2 = array(
	'00' => '00', // +0
	'08' => '08', // +1
	'10' => '10', // +2
	'18' => '18', // +3
	'20' => '20', // +4
	'28' => '28', // +5
	'30' => '30', // +6
	'38' => '38', // +7
	'40' => '40', // +8
	'48' => '48', // +9
	'50' => '50', // +10
	'58' => '58', // +11
	'60' => '60', // +12
	'68' => '68', // +13
	'70' => '70', // +14
	'78' => '78'  // +15
);

$seed_code3 = array(
	'c0' => 'c0' 
);

$seed_name_to_insert = array(
	'6400c0' => '01' , 
	'6a00c0' => '02' ,
	'7000c0' => '03' ,
	'7600c0' => '04' ,
	'7c00c0' => '05' ,

	'6408c0' => '33' ,
	'6a08c0' => '34' ,
	'7008c0' => '35' ,
	'7608c0' => '36' ,
	'7c08c0' => '37' ,

	'6410c0' => '66' ,
	'6a10c0' => '67' ,
	'7010c0' => '68' ,
	'7610c0' => '69' ,
	'7c10c0' => '6a' ,

	'6418c0' => '98' ,
	'6a18c0' => '99' ,
	'7018c0' => '9a' ,
	'7618c0' => '9b' ,
	'7c18c0' => '9c' ,

	'6420c0' => 'ca' ,
	'6a20c0' => 'cb' ,
	'7020c0' => 'cc' ,
	'7620c0' => 'cd' ,
	'7c20c0' => 'ce' ,



	'6500c0' => '0b' , 
	'6b00c0' => '0c' ,
	'7100c0' => '0d' ,
	'7700c0' => '0e' ,
	'7d00c0' => '0f' ,

	'6508c0' => '3d' ,
	'6b08c0' => '3e' ,
	'7108c0' => '3f' ,
	'7708c0' => '40' ,
	'7d08c0' => '41' ,

	'6510c0' => '6f' ,
	'6b10c0' => '70' ,
	'7110c0' => '71' ,
	'7710c0' => '72' ,
	'7d10c0' => '73' ,

	'6518c0' => 'a1' ,
	'6b18c0' => 'a2' ,
	'7118c0' => 'a3' ,
	'7718c0' => 'a4' ,
	'7d18c0' => 'a5' ,

	'6520c0' => 'd3' ,
	'6b20c0' => 'd4' ,
	'7120c0' => 'd5' ,
	'7720c0' => 'd6' ,
	'7d20c0' => 'd7' ,

	'6600c0' => '11' ,
	'6c00c0' => '12' ,
	'7200c0' => '13' ,
	'7800c0' => '14' ,
	'7e00c0' => '15' ,

	'6608c0' => '43' ,
	'6c08c0' => '44' ,
	'7208c0' => '45' ,
	'7808c0' => '46' ,
	'7e08c0' => '47' ,

	'6610c0' => '75' ,
	'6c10c0' => '76' ,
	'7210c0' => '77' ,
	'7810c0' => '78' ,
	'7e10c0' => '79' ,

	'6618c0' => 'd9' ,
	'6c18c0' => 'da' ,
	'7218c0' => 'db' ,
	'7818c0' => 'dc' ,
	'7e18c0' => 'dd' ,



	'6700c0' => '16' ,
	'6d00c0' => '17' ,
	'7300c0' => '18' ,
	'7900c0' => '19' ,
	'7f00c0' => '1a' ,

	'6708c0' => '49' ,
	'6d08c0' => '4a' ,
	'7308c0' => '4b' ,
	'7908c0' => '4c' ,
	'7f08c0' => '4d' ,

	'6710c0' => '7b' ,
	'6d10c0' => '7c' ,
	'7310c0' => '7d' ,
	'7910c0' => '7e' ,
	'7f10c0' => '7f' ,

	'6718c0' => 'df' ,
	'6d18c0' => 'e0' ,
	'7318c0' => 'e1' ,
	'7918c0' => 'e2' ,
	'7f18c0' => 'e3' ,



	'6800c0' => '1e' ,
	'6e00c0' => '1f' ,
	'7400c0' => '20' ,
	'7a00c0' => '21' ,

	'6808c0' => '50' ,
	'6e08c0' => '51' ,
	'7408c0' => '52' ,
	'7a08c0' => '53' ,

	'6810c0' => '82' ,
	'6e10c0' => '83' ,
	'7410c0' => '84' ,
	'7a10c0' => '85' ,

	'6818c0' => 'b4' ,
	'6e18c0' => 'b5' ,
	'7418c0' => 'b6' ,
	'7a18c0' => 'b7' ,

	'6820c0' => 'e6' ,
	'6e20c0' => 'e7' ,
	'7420c0' => 'e8' ,
	'7a20c0' => 'e9' ,

	'6900c0' => '25' ,
	'6f00c0' => '57' ,
	'7500c0' => '89' ,
	'7b00c0' => 'bb' ,
	'8100c0' => 'ed'
);



$seed_name = array(
	'6400c0' => 'Seed Spear 1 (Fire)' , 
	'6408c0' => 'Seed Spear 1 (Fire) + 1' , 
	'6410c0' => 'Seed Spear 1 (Fire) + 2' , 
	'6418c0' => 'Seed Spear 1 (Fire) + 3' , 
	'6420c0' => 'Seed Spear 1 (Fire) + 4' , 
	'6428c0' => 'Seed Spear 1 (Fire) + 5' , 
	'6430c0' => 'Seed Spear 1 (Fire) + 6' , 
	'6438c0' => 'Seed Spear 1 (Fire) + 7' , 
	'6440c0' => 'Seed Spear 1 (Fire) + 8' , 
	'6448c0' => 'Seed Spear 1 (Fire) + 9' , 
	'6450c0' => 'Seed Spear 1 (Fire) + 10' , 
	'6458c0' => 'Seed Spear 1 (Fire) + 11' , 
	'6460c0' => 'Seed Spear 1 (Fire) + 12' , 
	'6468c0' => 'Seed Spear 1 (Fire) + 13' , 
	'6470c0' => 'Seed Spear 1 (Fire) + 14' , 
	'6478c0' => 'Seed Spear 1 (Fire) + 15' , 

	'6500c0' => 'Seed Spear 1 (Water)' , 
	'6508c0' => 'Seed Spear 1 (Water) + 1' , 
	'6510c0' => 'Seed Spear 1 (Water) + 2' , 
	'6518c0' => 'Seed Spear 1 (Water) + 3' , 
	'6520c0' => 'Seed Spear 1 (Water) + 4' , 
	'6528c0' => 'Seed Spear 1 (Water) + 5' , 
	'6530c0' => 'Seed Spear 1 (Water) + 6' , 
	'6538c0' => 'Seed Spear 1 (Water) + 7' , 
	'6540c0' => 'Seed Spear 1 (Water) + 8' , 
	'6548c0' => 'Seed Spear 1 (Water) + 9' , 
	'6550c0' => 'Seed Spear 1 (Water) + 10' , 
	'6558c0' => 'Seed Spear 1 (Water) + 11' , 
	'6560c0' => 'Seed Spear 1 (Water) + 12' , 
	'6568c0' => 'Seed Spear 1 (Water) + 13' , 
	'6570c0' => 'Seed Spear 1 (Water) + 14' , 
	'6578c0' => 'Seed Spear 1 (Water) + 15' , 

	'6600c0' => 'Seed Spear 1 (Ice)' , 
	'6608c0' => 'Seed Spear 1 (Ice) + 1' , 
	'6610c0' => 'Seed Spear 1 (Ice) + 2' , 
	'6618c0' => 'Seed Spear 1 (Ice) + 3' , 
	'6620c0' => 'Seed Spear 1 (Ice) + 4' , 
	'6628c0' => 'Seed Spear 1 (Ice) + 5' , 
	'6630c0' => 'Seed Spear 1 (Ice) + 6' , 
	'6638c0' => 'Seed Spear 1 (Ice) + 7' , 
	'6640c0' => 'Seed Spear 1 (Ice) + 8' , 
	'6648c0' => 'Seed Spear 1 (Ice) + 9' , 
	'6650c0' => 'Seed Spear 1 (Ice) + 10' , 
	'6658c0' => 'Seed Spear 1 (Ice) + 11' , 
	'6660c0' => 'Seed Spear 1 (Ice) + 12' , 
	'6668c0' => 'Seed Spear 1 (Ice) + 13' , 
	'6670c0' => 'Seed Spear 1 (Ice) + 14' , 
	'6678c0' => 'Seed Spear 1 (Ice) + 15' , 

	'6700c0' => 'Seed Spear 1 (Wind)' , 
	'6708c0' => 'Seed Spear 1 (Wind) + 1' , 
	'6710c0' => 'Seed Spear 1 (Wind) + 2' , 
	'6718c0' => 'Seed Spear 1 (Wind) + 3' , 
	'6720c0' => 'Seed Spear 1 (Wind) + 4' , 
	'6728c0' => 'Seed Spear 1 (Wind) + 5' , 
	'6730c0' => 'Seed Spear 1 (Wind) + 6' , 
	'6738c0' => 'Seed Spear 1 (Wind) + 7' , 
	'6740c0' => 'Seed Spear 1 (Wind) + 8' , 
	'6748c0' => 'Seed Spear 1 (Wind) + 9' , 
	'6750c0' => 'Seed Spear 1 (Wind) + 10' , 
	'6758c0' => 'Seed Spear 1 (Wind) + 11' , 
	'6760c0' => 'Seed Spear 1 (Wind) + 12' , 
	'6768c0' => 'Seed Spear 1 (Wind) + 13' , 
	'6770c0' => 'Seed Spear 1 (Wind) + 14' , 
	'6778c0' => 'Seed Spear 1 (Wind) + 15' ,

	'6800c0' => 'Seed Spear 1 (Lightning)' , 
	'6808c0' => 'Seed Spear 1 (Lightning) + 1' , 
	'6810c0' => 'Seed Spear 1 (Lightning) + 2' , 
	'6818c0' => 'Seed Spear 1 (Lightning) + 3' , 
	'6820c0' => 'Seed Spear 1 (Lightning) + 4' , 
	'6828c0' => 'Seed Spear 1 (Lightning) + 5' , 
	'6830c0' => 'Seed Spear 1 (Lightning) + 6' , 
	'6838c0' => 'Seed Spear 1 (Lightning) + 7' , 
	'6840c0' => 'Seed Spear 1 (Lightning) + 8' , 
	'6848c0' => 'Seed Spear 1 (Lightning) + 9' , 
	'6850c0' => 'Seed Spear 1 (Lightning) + 10' , 
	'6858c0' => 'Seed Spear 1 (Lightning) + 11' , 
	'6860c0' => 'Seed Spear 1 (Lightning) + 12' , 
	'6868c0' => 'Seed Spear 1 (Lightning) + 13' , 
	'6870c0' => 'Seed Spear 1 (Lightning) + 14' , 
	'6878c0' => 'Seed Spear 1 (Lightning) + 15' , 

	'6900c0' => 'Seed Spear 1 (Ground)' , 
	'6908c0' => 'Seed Spear 1 (Ground) + 1' , 
	'6910c0' => 'Seed Spear 1 (Ground) + 2' , 
	'6918c0' => 'Seed Spear 1 (Ground) + 3' , 
	'6920c0' => 'Seed Spear 1 (Ground) + 4' , 
	'6928c0' => 'Seed Spear 1 (Ground) + 5' , 
	'6930c0' => 'Seed Spear 1 (Ground) + 6' , 
	'6938c0' => 'Seed Spear 1 (Ground) + 7' , 
	'6940c0' => 'Seed Spear 1 (Ground) + 8' , 
	'6948c0' => 'Seed Spear 1 (Ground) + 9' , 
	'6950c0' => 'Seed Spear 1 (Ground) + 10' , 
	'6958c0' => 'Seed Spear 1 (Ground) + 11' , 
	'6960c0' => 'Seed Spear 1 (Ground) + 12' , 
	'6968c0' => 'Seed Spear 1 (Ground) + 13' , 
	'6970c0' => 'Seed Spear 1 (Ground) + 14' , 
	'6978c0' => 'Seed Spear 1 (Ground) + 15' ,

	'6a00c0' => 'Seed Spear 2 (Fire)' , 
	'6a08c0' => 'Seed Spear 2 (Fire) + 1' , 
	'6a10c0' => 'Seed Spear 2 (Fire) + 2' , 
	'6a18c0' => 'Seed Spear 2 (Fire) + 3' , 
	'6a20c0' => 'Seed Spear 2 (Fire) + 4' , 
	'6a28c0' => 'Seed Spear 2 (Fire) + 5' , 
	'6a30c0' => 'Seed Spear 2 (Fire) + 6' , 
	'6a38c0' => 'Seed Spear 2 (Fire) + 7' , 
	'6a40c0' => 'Seed Spear 2 (Fire) + 8' , 
	'6a48c0' => 'Seed Spear 2 (Fire) + 9' , 
	'6a50c0' => 'Seed Spear 2 (Fire) + 10' , 
	'6a58c0' => 'Seed Spear 2 (Fire) + 11' , 
	'6a60c0' => 'Seed Spear 2 (Fire) + 12' , 
	'6a68c0' => 'Seed Spear 2 (Fire) + 13' , 
	'6a70c0' => 'Seed Spear 2 (Fire) + 14' , 
	'6a78c0' => 'Seed Spear 2 (Fire) + 15' ,

	'6b00c0' => 'Seed Spear 2 (Water)' , 
	'6b08c0' => 'Seed Spear 2 (Water) + 1' , 
	'6b10c0' => 'Seed Spear 2 (Water) + 2' , 
	'6b18c0' => 'Seed Spear 2 (Water) + 3' , 
	'6b20c0' => 'Seed Spear 2 (Water) + 4' , 
	'6b28c0' => 'Seed Spear 2 (Water) + 5' , 
	'6b30c0' => 'Seed Spear 2 (Water) + 6' , 
	'6b38c0' => 'Seed Spear 2 (Water) + 7' , 
	'6b40c0' => 'Seed Spear 2 (Water) + 8' , 
	'6b48c0' => 'Seed Spear 2 (Water) + 9' , 
	'6b50c0' => 'Seed Spear 2 (Water) + 10' , 
	'6b58c0' => 'Seed Spear 2 (Water) + 11' , 
	'6b60c0' => 'Seed Spear 2 (Water) + 12' , 
	'6b68c0' => 'Seed Spear 2 (Water) + 13' , 
	'6b70c0' => 'Seed Spear 2 (Water) + 14' , 
	'6b78c0' => 'Seed Spear 2 (Water) + 15' ,

	'6c00c0' => 'Seed Spear 2 (Ice)' , 
	'6c08c0' => 'Seed Spear 2 (Ice) + 1' , 
	'6c10c0' => 'Seed Spear 2 (Ice) + 2' , 
	'6c18c0' => 'Seed Spear 2 (Ice) + 3' , 
	'6c20c0' => 'Seed Spear 2 (Ice) + 4' , 
	'6c28c0' => 'Seed Spear 2 (Ice) + 5' , 
	'6c30c0' => 'Seed Spear 2 (Ice) + 6' , 
	'6c38c0' => 'Seed Spear 2 (Ice) + 7' , 
	'6c40c0' => 'Seed Spear 2 (Ice) + 8' , 
	'6c48c0' => 'Seed Spear 2 (Ice) + 9' , 
	'6c50c0' => 'Seed Spear 2 (Ice) + 10' , 
	'6c58c0' => 'Seed Spear 2 (Ice) + 11' , 
	'6c60c0' => 'Seed Spear 2 (Ice) + 12' , 
	'6c68c0' => 'Seed Spear 2 (Ice) + 13' , 
	'6c70c0' => 'Seed Spear 2 (Ice) + 14' , 
	'6c78c0' => 'Seed Spear 2 (Ice) + 15' ,

	'6d00c0' => 'Seed Spear 2 (Wind)' , 
	'6d08c0' => 'Seed Spear 2 (Wind) + 1' , 
	'6d10c0' => 'Seed Spear 2 (Wind) + 2' , 
	'6d18c0' => 'Seed Spear 2 (Wind) + 3' , 
	'6d20c0' => 'Seed Spear 2 (Wind) + 4' , 
	'6d28c0' => 'Seed Spear 2 (Wind) + 5' , 
	'6d30c0' => 'Seed Spear 2 (Wind) + 6' , 
	'6d38c0' => 'Seed Spear 2 (Wind) + 7' , 
	'6d40c0' => 'Seed Spear 2 (Wind) + 8' , 
	'6d48c0' => 'Seed Spear 2 (Wind) + 9' , 
	'6d50c0' => 'Seed Spear 2 (Wind) + 10' , 
	'6d58c0' => 'Seed Spear 2 (Wind) + 11' , 
	'6d60c0' => 'Seed Spear 2 (Wind) + 12' , 
	'6d68c0' => 'Seed Spear 2 (Wind) + 13' , 
	'6d70c0' => 'Seed Spear 2 (Wind) + 14' , 
	'6d78c0' => 'Seed Spear 2 (Wind) + 15' ,

	'6e00c0' => 'Seed Spear 2 (Lightning)' , 
	'6e08c0' => 'Seed Spear 2 (Lightning) + 1' , 
	'6e10c0' => 'Seed Spear 2 (Lightning) + 2' , 
	'6e18c0' => 'Seed Spear 2 (Lightning) + 3' , 
	'6e20c0' => 'Seed Spear 2 (Lightning) + 4' , 
	'6e28c0' => 'Seed Spear 2 (Lightning) + 5' , 
	'6e30c0' => 'Seed Spear 2 (Lightning) + 6' , 
	'6e38c0' => 'Seed Spear 2 (Lightning) + 7' , 
	'6e40c0' => 'Seed Spear 2 (Lightning) + 8' , 
	'6e48c0' => 'Seed Spear 2 (Lightning) + 9' , 
	'6e50c0' => 'Seed Spear 2 (Lightning) + 10' , 
	'6e58c0' => 'Seed Spear 2 (Lightning) + 11' , 
	'6e60c0' => 'Seed Spear 2 (Lightning) + 12' , 
	'6e68c0' => 'Seed Spear 2 (Lightning) + 13' , 
	'6e70c0' => 'Seed Spear 2 (Lightning) + 14' , 
	'6e78c0' => 'Seed Spear 2 (Lightning) + 15' ,

	'6f00c0' => 'Seed Spear 2 (Ground)' , 
	'6f08c0' => 'Seed Spear 2 (Ground) + 1' , 
	'6f10c0' => 'Seed Spear 2 (Ground) + 2' , 
	'6f18c0' => 'Seed Spear 2 (Ground) + 3' , 
	'6f20c0' => 'Seed Spear 2 (Ground) + 4' , 
	'6f28c0' => 'Seed Spear 2 (Ground) + 5' , 
	'6f30c0' => 'Seed Spear 2 (Ground) + 6' , 
	'6f38c0' => 'Seed Spear 2 (Ground) + 7' , 
	'6f40c0' => 'Seed Spear 2 (Ground) + 8' , 
	'6f48c0' => 'Seed Spear 2 (Ground) + 9' , 
	'6f50c0' => 'Seed Spear 2 (Ground) + 10' , 
	'6f58c0' => 'Seed Spear 2 (Ground) + 11' , 
	'6f60c0' => 'Seed Spear 2 (Ground) + 12' , 
	'6f68c0' => 'Seed Spear 2 (Ground) + 13' , 
	'6f70c0' => 'Seed Spear 2 (Ground) + 14' , 
	'6f78c0' => 'Seed Spear 2 (Ground) + 15' ,

	'7000c0' => 'Seed Spear 3 (Fire)' , 
	'7008c0' => 'Seed Spear 3 (Fire) + 1' , 
	'7010c0' => 'Seed Spear 3 (Fire) + 2' , 
	'7018c0' => 'Seed Spear 3 (Fire) + 3' , 
	'7020c0' => 'Seed Spear 3 (Fire) + 4' , 
	'7028c0' => 'Seed Spear 3 (Fire) + 5' , 
	'7030c0' => 'Seed Spear 3 (Fire) + 6' , 
	'7038c0' => 'Seed Spear 3 (Fire) + 7' , 
	'7040c0' => 'Seed Spear 3 (Fire) + 8' , 
	'7048c0' => 'Seed Spear 3 (Fire) + 9' , 
	'7050c0' => 'Seed Spear 3 (Fire) + 10' , 
	'7058c0' => 'Seed Spear 3 (Fire) + 11' , 
	'7060c0' => 'Seed Spear 3 (Fire) + 12' , 
	'7068c0' => 'Seed Spear 3 (Fire) + 13' , 
	'7070c0' => 'Seed Spear 3 (Fire) + 14' , 
	'7078c0' => 'Seed Spear 3 (Fire) + 15' ,

	'7100c0' => 'Seed Spear 3 (Water)' , 
	'7108c0' => 'Seed Spear 3 (Water) + 1' , 
	'7110c0' => 'Seed Spear 3 (Water) + 2' , 
	'7118c0' => 'Seed Spear 3 (Water) + 3' , 
	'7120c0' => 'Seed Spear 3 (Water) + 4' , 
	'7128c0' => 'Seed Spear 3 (Water) + 5' , 
	'7130c0' => 'Seed Spear 3 (Water) + 6' , 
	'7138c0' => 'Seed Spear 3 (Water) + 7' , 
	'7140c0' => 'Seed Spear 3 (Water) + 8' , 
	'7148c0' => 'Seed Spear 3 (Water) + 9' , 
	'7150c0' => 'Seed Spear 3 (Water) + 10' , 
	'7158c0' => 'Seed Spear 3 (Water) + 11' , 
	'7160c0' => 'Seed Spear 3 (Water) + 12' , 
	'7168c0' => 'Seed Spear 3 (Water) + 13' , 
	'7170c0' => 'Seed Spear 3 (Water) + 14' , 
	'7178c0' => 'Seed Spear 3 (Water) + 15' ,

	'7200c0' => 'Seed Spear 3 (Ice)' , 
	'7208c0' => 'Seed Spear 3 (Ice) + 1' , 
	'7210c0' => 'Seed Spear 3 (Ice) + 2' , 
	'7218c0' => 'Seed Spear 3 (Ice) + 3' , 
	'7220c0' => 'Seed Spear 3 (Ice) + 4' , 
	'7228c0' => 'Seed Spear 3 (Ice) + 5' , 
	'7230c0' => 'Seed Spear 3 (Ice) + 6' , 
	'7238c0' => 'Seed Spear 3 (Ice) + 7' , 
	'7240c0' => 'Seed Spear 3 (Ice) + 8' , 
	'7248c0' => 'Seed Spear 3 (Ice) + 9' , 
	'7250c0' => 'Seed Spear 3 (Ice) + 10' , 
	'7258c0' => 'Seed Spear 3 (Ice) + 11' , 
	'7260c0' => 'Seed Spear 3 (Ice) + 12' , 
	'7268c0' => 'Seed Spear 3 (Ice) + 13' , 
	'7270c0' => 'Seed Spear 3 (Ice) + 14' , 
	'7278c0' => 'Seed Spear 3 (Ice) + 15' ,

	'7300c0' => 'Seed Spear 3 (Wind)' , 
	'7308c0' => 'Seed Spear 3 (Wind) + 1' , 
	'7310c0' => 'Seed Spear 3 (Wind) + 2' , 
	'7318c0' => 'Seed Spear 3 (Wind) + 3' , 
	'7320c0' => 'Seed Spear 3 (Wind) + 4' , 
	'7328c0' => 'Seed Spear 3 (Wind) + 5' , 
	'7330c0' => 'Seed Spear 3 (Wind) + 6' , 
	'7338c0' => 'Seed Spear 3 (Wind) + 7' , 
	'7340c0' => 'Seed Spear 3 (Wind) + 8' , 
	'7348c0' => 'Seed Spear 3 (Wind) + 9' , 
	'7350c0' => 'Seed Spear 3 (Wind) + 10' , 
	'7358c0' => 'Seed Spear 3 (Wind) + 11' , 
	'7360c0' => 'Seed Spear 3 (Wind) + 12' , 
	'7368c0' => 'Seed Spear 3 (Wind) + 13' , 
	'7370c0' => 'Seed Spear 3 (Wind) + 14' , 
	'7378c0' => 'Seed Spear 3 (Wind) + 15' ,

	'7400c0' => 'Seed Spear 3 (Lightning)' , 
	'7408c0' => 'Seed Spear 3 (Lightning) + 1' , 
	'7410c0' => 'Seed Spear 3 (Lightning) + 2' , 
	'7418c0' => 'Seed Spear 3 (Lightning) + 3' , 
	'7420c0' => 'Seed Spear 3 (Lightning) + 4' , 
	'7428c0' => 'Seed Spear 3 (Lightning) + 5' , 
	'7430c0' => 'Seed Spear 3 (Lightning) + 6' , 
	'7438c0' => 'Seed Spear 3 (Lightning) + 7' , 
	'7440c0' => 'Seed Spear 3 (Lightning) + 8' , 
	'7448c0' => 'Seed Spear 3 (Lightning) + 9' , 
	'7450c0' => 'Seed Spear 3 (Lightning) + 10' , 
	'7458c0' => 'Seed Spear 3 (Lightning) + 11' , 
	'7460c0' => 'Seed Spear 3 (Lightning) + 12' , 
	'7468c0' => 'Seed Spear 3 (Lightning) + 13' , 
	'7470c0' => 'Seed Spear 3 (Lightning) + 14' , 
	'7478c0' => 'Seed Spear 3 (Lightning) + 15' ,

	'7500c0' => 'Seed Spear 3 (Ground)' , 
	'7508c0' => 'Seed Spear 3 (Ground) + 1' , 
	'7510c0' => 'Seed Spear 3 (Ground) + 2' , 
	'7518c0' => 'Seed Spear 3 (Ground) + 3' , 
	'7520c0' => 'Seed Spear 3 (Ground) + 4' , 
	'7528c0' => 'Seed Spear 3 (Ground) + 5' , 
	'7530c0' => 'Seed Spear 3 (Ground) + 6' , 
	'7538c0' => 'Seed Spear 3 (Ground) + 7' , 
	'7540c0' => 'Seed Spear 3 (Ground) + 8' , 
	'7548c0' => 'Seed Spear 3 (Ground) + 9' , 
	'7550c0' => 'Seed Spear 3 (Ground) + 10' , 
	'7558c0' => 'Seed Spear 3 (Ground) + 11' , 
	'7560c0' => 'Seed Spear 3 (Ground) + 12' , 
	'7568c0' => 'Seed Spear 3 (Ground) + 13' , 
	'7570c0' => 'Seed Spear 3 (Ground) + 14' , 
	'7578c0' => 'Seed Spear 3 (Ground) + 15' ,

	'7600c0' => 'Seed Spear 4 (Fire)' , 
	'7608c0' => 'Seed Spear 4 (Fire) + 1' , 
	'7610c0' => 'Seed Spear 4 (Fire) + 2' , 
	'7618c0' => 'Seed Spear 4 (Fire) + 3' , 
	'7620c0' => 'Seed Spear 4 (Fire) + 4' , 
	'7628c0' => 'Seed Spear 4 (Fire) + 5' , 
	'7630c0' => 'Seed Spear 4 (Fire) + 6' , 
	'7638c0' => 'Seed Spear 4 (Fire) + 7' , 
	'7640c0' => 'Seed Spear 4 (Fire) + 8' , 
	'7648c0' => 'Seed Spear 4 (Fire) + 9' , 
	'7650c0' => 'Seed Spear 4 (Fire) + 10' , 
	'7658c0' => 'Seed Spear 4 (Fire) + 11' , 
	'7660c0' => 'Seed Spear 4 (Fire) + 12' , 
	'7668c0' => 'Seed Spear 4 (Fire) + 13' , 
	'7670c0' => 'Seed Spear 4 (Fire) + 14' , 
	'7678c0' => 'Seed Spear 4 (Fire) + 15' ,

	'7700c0' => 'Seed Spear 4 (Water)' , 
	'7708c0' => 'Seed Spear 4 (Water) + 1' , 
	'7710c0' => 'Seed Spear 4 (Water) + 2' , 
	'7718c0' => 'Seed Spear 4 (Water) + 3' , 
	'7720c0' => 'Seed Spear 4 (Water) + 4' , 
	'7728c0' => 'Seed Spear 4 (Water) + 5' , 
	'7730c0' => 'Seed Spear 4 (Water) + 6' , 
	'7738c0' => 'Seed Spear 4 (Water) + 7' , 
	'7740c0' => 'Seed Spear 4 (Water) + 8' , 
	'7748c0' => 'Seed Spear 4 (Water) + 9' , 
	'7750c0' => 'Seed Spear 4 (Water) + 10' , 
	'7758c0' => 'Seed Spear 4 (Water) + 11' , 
	'7760c0' => 'Seed Spear 4 (Water) + 12' , 
	'7768c0' => 'Seed Spear 4 (Water) + 13' , 
	'7770c0' => 'Seed Spear 4 (Water) + 14' , 
	'7778c0' => 'Seed Spear 4 (Water) + 15' ,

	'7800c0' => 'Seed Spear 4 (Ice)' , 
	'7808c0' => 'Seed Spear 4 (Ice) + 1' , 
	'7810c0' => 'Seed Spear 4 (Ice) + 2' , 
	'7818c0' => 'Seed Spear 4 (Ice) + 3' , 
	'7820c0' => 'Seed Spear 4 (Ice) + 4' , 
	'7828c0' => 'Seed Spear 4 (Ice) + 5' , 
	'7830c0' => 'Seed Spear 4 (Ice) + 6' , 
	'7838c0' => 'Seed Spear 4 (Ice) + 7' , 
	'7840c0' => 'Seed Spear 4 (Ice) + 8' , 
	'7848c0' => 'Seed Spear 4 (Ice) + 9' , 
	'7850c0' => 'Seed Spear 4 (Ice) + 10' , 
	'7858c0' => 'Seed Spear 4 (Ice) + 11' , 
	'7860c0' => 'Seed Spear 4 (Ice) + 12' , 
	'7868c0' => 'Seed Spear 4 (Ice) + 13' , 
	'7870c0' => 'Seed Spear 4 (Ice) + 14' , 
	'7878c0' => 'Seed Spear 4 (Ice) + 15' ,

	'7900c0' => 'Seed Spear 4 (Wind)' , 
	'7908c0' => 'Seed Spear 4 (Wind) + 1' , 
	'7910c0' => 'Seed Spear 4 (Wind) + 2' , 
	'7918c0' => 'Seed Spear 4 (Wind) + 3' , 
	'7920c0' => 'Seed Spear 4 (Wind) + 4' , 
	'7928c0' => 'Seed Spear 4 (Wind) + 5' , 
	'7930c0' => 'Seed Spear 4 (Wind) + 6' , 
	'7938c0' => 'Seed Spear 4 (Wind) + 7' , 
	'7940c0' => 'Seed Spear 4 (Wind) + 8' , 
	'7948c0' => 'Seed Spear 4 (Wind) + 9' , 
	'7950c0' => 'Seed Spear 4 (Wind) + 10' , 
	'7958c0' => 'Seed Spear 4 (Wind) + 11' , 
	'7960c0' => 'Seed Spear 4 (Wind) + 12' , 
	'7968c0' => 'Seed Spear 4 (Wind) + 13' , 
	'7970c0' => 'Seed Spear 4 (Wind) + 14' , 
	'7978c0' => 'Seed Spear 4 (Wind) + 15' ,

	'7a00c0' => 'Seed Spear 4 (Lightning)' , 
	'7a08c0' => 'Seed Spear 4 (Lightning) + 1' , 
	'7a10c0' => 'Seed Spear 4 (Lightning) + 2' , 
	'7a18c0' => 'Seed Spear 4 (Lightning) + 3' , 
	'7a20c0' => 'Seed Spear 4 (Lightning) + 4' , 
	'7a28c0' => 'Seed Spear 4 (Lightning) + 5' , 
	'7a30c0' => 'Seed Spear 4 (Lightning) + 6' , 
	'7a38c0' => 'Seed Spear 4 (Lightning) + 7' , 
	'7a40c0' => 'Seed Spear 4 (Lightning) + 8' , 
	'7a48c0' => 'Seed Spear 4 (Lightning) + 9' , 
	'7a50c0' => 'Seed Spear 4 (Lightning) + 10' , 
	'7a58c0' => 'Seed Spear 4 (Lightning) + 11' , 
	'7a60c0' => 'Seed Spear 4 (Lightning) + 12' , 
	'7a68c0' => 'Seed Spear 4 (Lightning) + 13' , 
	'7a70c0' => 'Seed Spear 4 (Lightning) + 14' , 
	'7a78c0' => 'Seed Spear 4 (Lightning) + 15' ,

	'7b00c0' => 'Seed Spear 4 (Ground)' , 
	'7b08c0' => 'Seed Spear 4 (Ground) + 1' , 
	'7b10c0' => 'Seed Spear 4 (Ground) + 2' , 
	'7b18c0' => 'Seed Spear 4 (Ground) + 3' , 
	'7b20c0' => 'Seed Spear 4 (Ground) + 4' , 
	'7b28c0' => 'Seed Spear 4 (Ground) + 5' , 
	'7b30c0' => 'Seed Spear 4 (Ground) + 6' , 
	'7b38c0' => 'Seed Spear 4 (Ground) + 7' , 
	'7b40c0' => 'Seed Spear 4 (Ground) + 8' , 
	'7b48c0' => 'Seed Spear 4 (Ground) + 9' , 
	'7b50c0' => 'Seed Spear 4 (Ground) + 10' , 
	'7b58c0' => 'Seed Spear 4 (Ground) + 11' , 
	'7b60c0' => 'Seed Spear 4 (Ground) + 12' , 
	'7b68c0' => 'Seed Spear 4 (Ground) + 13' , 
	'7b70c0' => 'Seed Spear 4 (Ground) + 14' , 
	'7b78c0' => 'Seed Spear 4 (Ground) + 15' ,

	'7c00c0' => 'Seed Spear 5 (Fire)' , 
	'7c08c0' => 'Seed Spear 5 (Fire) + 1' , 
	'7c10c0' => 'Seed Spear 5 (Fire) + 2' , 
	'7c18c0' => 'Seed Spear 5 (Fire) + 3' , 
	'7c20c0' => 'Seed Spear 5 (Fire) + 4' , 
	'7c28c0' => 'Seed Spear 5 (Fire) + 5' , 
	'7c30c0' => 'Seed Spear 5 (Fire) + 6' , 
	'7c38c0' => 'Seed Spear 5 (Fire) + 7' , 
	'7c40c0' => 'Seed Spear 5 (Fire) + 8' , 
	'7c48c0' => 'Seed Spear 5 (Fire) + 9' , 
	'7c50c0' => 'Seed Spear 5 (Fire) + 10' , 
	'7c58c0' => 'Seed Spear 5 (Fire) + 11' , 
	'7c60c0' => 'Seed Spear 5 (Fire) + 12' , 
	'7c68c0' => 'Seed Spear 5 (Fire) + 13' , 
	'7c70c0' => 'Seed Spear 5 (Fire) + 14' , 
	'7c78c0' => 'Seed Spear 5 (Fire) + 15' ,

	'7d00c0' => 'Seed Spear 5 (Water)' , 
	'7d08c0' => 'Seed Spear 5 (Water) + 1' , 
	'7d10c0' => 'Seed Spear 5 (Water) + 2' , 
	'7d18c0' => 'Seed Spear 5 (Water) + 3' , 
	'7d20c0' => 'Seed Spear 5 (Water) + 4' , 
	'7d28c0' => 'Seed Spear 5 (Water) + 5' , 
	'7d30c0' => 'Seed Spear 5 (Water) + 6' , 
	'7d38c0' => 'Seed Spear 5 (Water) + 7' , 
	'7d40c0' => 'Seed Spear 5 (Water) + 8' , 
	'7d48c0' => 'Seed Spear 5 (Water) + 9' , 
	'7d50c0' => 'Seed Spear 5 (Water) + 10' , 
	'7d58c0' => 'Seed Spear 5 (Water) + 11' , 
	'7d60c0' => 'Seed Spear 5 (Water) + 12' , 
	'7d68c0' => 'Seed Spear 5 (Water) + 13' , 
	'7d70c0' => 'Seed Spear 5 (Water) + 14' , 
	'7d78c0' => 'Seed Spear 5 (Water) + 15' ,

	'7e00c0' => 'Seed Spear 5 (Ice)' , 
	'7e08c0' => 'Seed Spear 5 (Ice) + 1' , 
	'7e10c0' => 'Seed Spear 5 (Ice) + 2' , 
	'7e18c0' => 'Seed Spear 5 (Ice) + 3' , 
	'7e20c0' => 'Seed Spear 5 (Ice) + 4' , 
	'7e28c0' => 'Seed Spear 5 (Ice) + 5' , 
	'7e30c0' => 'Seed Spear 5 (Ice) + 6' , 
	'7e38c0' => 'Seed Spear 5 (Ice) + 7' , 
	'7e40c0' => 'Seed Spear 5 (Ice) + 8' , 
	'7e48c0' => 'Seed Spear 5 (Ice) + 9' , 
	'7e50c0' => 'Seed Spear 5 (Ice) + 10' , 
	'7e58c0' => 'Seed Spear 5 (Ice) + 11' , 
	'7e60c0' => 'Seed Spear 5 (Ice) + 12' , 
	'7e68c0' => 'Seed Spear 5 (Ice) + 13' , 
	'7e70c0' => 'Seed Spear 5 (Ice) + 14' , 
	'7e78c0' => 'Seed Spear 5 (Ice) + 15' ,

	'7f00c0' => 'Seed Spear 5 (Wind)' , 
	'7f08c0' => 'Seed Spear 5 (Wind) + 1' , 
	'7f10c0' => 'Seed Spear 5 (Wind) + 2' , 
	'7f18c0' => 'Seed Spear 5 (Wind) + 3' , 
	'7f20c0' => 'Seed Spear 5 (Wind) + 4' , 
	'7f28c0' => 'Seed Spear 5 (Wind) + 5' , 
	'7f30c0' => 'Seed Spear 5 (Wind) + 6' , 
	'7f38c0' => 'Seed Spear 5 (Wind) + 7' , 
	'7f40c0' => 'Seed Spear 5 (Wind) + 8' , 
	'7f48c0' => 'Seed Spear 5 (Wind) + 9' , 
	'7f50c0' => 'Seed Spear 5 (Wind) + 10' , 
	'7f58c0' => 'Seed Spear 5 (Wind) + 11' , 
	'7f60c0' => 'Seed Spear 5 (Wind) + 12' , 
	'7f68c0' => 'Seed Spear 5 (Wind) + 13' , 
	'7f70c0' => 'Seed Spear 5 (Wind) + 14' , 
	'7f78c0' => 'Seed Spear 5 (Wind) + 15' ,

	'8000c0' => 'Seed Spear 5 (Lightning)' , 
	'8008c0' => 'Seed Spear 5 (Lightning) + 1' , 
	'8010c0' => 'Seed Spear 5 (Lightning) + 2' , 
	'8018c0' => 'Seed Spear 5 (Lightning) + 3' , 
	'8020c0' => 'Seed Spear 5 (Lightning) + 4' , 
	'8028c0' => 'Seed Spear 5 (Lightning) + 5' , 
	'8030c0' => 'Seed Spear 5 (Lightning) + 6' , 
	'8038c0' => 'Seed Spear 5 (Lightning) + 7' , 
	'8040c0' => 'Seed Spear 5 (Lightning) + 8' , 
	'8048c0' => 'Seed Spear 5 (Lightning) + 9' , 
	'8050c0' => 'Seed Spear 5 (Lightning) + 10' , 
	'8058c0' => 'Seed Spear 5 (Lightning) + 11' , 
	'8060c0' => 'Seed Spear 5 (Lightning) + 12' , 
	'8068c0' => 'Seed Spear 5 (Lightning) + 13' , 
	'8070c0' => 'Seed Spear 5 (Lightning) + 14' , 
	'8078c0' => 'Seed Spear 5 (Lightning) + 15' ,

	'8100c0' => 'Seed Spear 5 (Ground)' , 
	'8108c0' => 'Seed Spear 5 (Ground) + 1' , 
	'8110c0' => 'Seed Spear 5 (Ground) + 2' , 
	'8118c0' => 'Seed Spear 5 (Ground) + 3' , 
	'8120c0' => 'Seed Spear 5 (Ground) + 4' , 
	'8128c0' => 'Seed Spear 5 (Ground) + 5' , 
	'8130c0' => 'Seed Spear 5 (Ground) + 6' , 
	'8138c0' => 'Seed Spear 5 (Ground) + 7' , 
	'8140c0' => 'Seed Spear 5 (Ground) + 8' , 
	'8148c0' => 'Seed Spear 5 (Ground) + 9' , 
	'8150c0' => 'Seed Spear 5 (Ground) + 10' , 
	'8158c0' => 'Seed Spear 5 (Ground) + 11' , 
	'8160c0' => 'Seed Spear 5 (Ground) + 12' , 
	'8168c0' => 'Seed Spear 5 (Ground) + 13' , 
	'8170c0' => 'Seed Spear 5 (Ground) + 14' , 
	'8178c0' => 'Seed Spear 5 (Ground) + 15' 
);



$seed_inserted_in_item = array(
	'01' => 'Fire' , 
	'02' => 'Fire' , 
	'03' => 'Fire' , 
	'04' => 'Fire' , 
	'05' => 'Fire' , 

	'33' => 'Fire' , 
	'34' => 'Fire' , 
	'35' => 'Fire' , 
	'36' => 'Fire' , 
	'37' => 'Fire' , 
	'38' => 'Fire' , 

	'65' => 'Fire' , 
	'66' => 'Fire' , 
	'67' => 'Fire' , 
	'68' => 'Fire' , 
	'69' => 'Fire' , 
	'6a' => 'Fire' ,

	'97' => 'Fire' , 
	'98' => 'Fire' , 
	'99' => 'Fire' , 
	'9a' => 'Fire' , 
	'9b' => 'Fire' , 
	'9c' => 'Fire' ,

	'c9' => 'Fire' , 
	'ca' => 'Fire' , 
	'cb' => 'Fire' , 
	'cc' => 'Fire' , 
	'cd' => 'Fire' , 
	'ce' => 'Fire' ,

	'0b' => 'Water' , 
	'0c' => 'Water' , 
	'0d' => 'Water' , 
	'0e' => 'Water' , 
	'0f' => 'Water' ,

	'3d' => 'Water' , 
	'3e' => 'Water' , 
	'3f' => 'Water' , 
	'40' => 'Water' , 
	'41' => 'Water' ,

	'6f' => 'Water' , 
	'70' => 'Water' , 
	'71' => 'Water' , 
	'72' => 'Water' , 
	'73' => 'Water' ,

	'd3' => 'Water' , 
	'd4' => 'Water' , 
	'd5' => 'Water' , 
	'd6' => 'Water' , 
	'd7' => 'Water' ,

	'11' => 'Ice' , 
	'12' => 'Ice' , 
	'13' => 'Ice' , 
	'14' => 'Ice' , 
	'15' => 'Ice' ,

	'43' => 'Ice' , 
	'44' => 'Ice' , 
	'45' => 'Ice' , 
	'46' => 'Ice' , 
	'47' => 'Ice' ,

	'a7' => 'Ice' , 
	'a8' => 'Ice' , 
	'a9' => 'Ice' , 
	'aa' => 'Ice' , 
	'ab' => 'Ice' ,

	'd9' => 'Ice' , 
	'da' => 'Ice' , 
	'db' => 'Ice' , 
	'dc' => 'Ice' , 
	'dd' => 'Ice' ,

	'16' => 'Wind' , 
	'17' => 'Wind' , 
	'18' => 'Wind' , 
	'19' => 'Wind' , 
	'1a' => 'Wind' ,
	'1b' => 'Wind' ,

	'48' => 'Wind' , 
	'49' => 'Wind' , 
	'4a' => 'Wind' , 
	'4b' => 'Wind' , 
	'4c' => 'Wind' ,
	'4d' => 'Wind' ,

	'7a' => 'Wind' , 
	'7b' => 'Wind' , 
	'7c' => 'Wind' , 
	'7d' => 'Wind' , 
	'7e' => 'Wind' ,
	'7f' => 'Wind' ,

	'ac' => 'Wind' , 
	'ad' => 'Wind' , 
	'ae' => 'Wind' , 
	'af' => 'Wind' , 
	'b0' => 'Wind' ,
	'b1' => 'Wind' ,

	'de' => 'Wind' , 
	'df' => 'Wind' , 
	'e0' => 'Wind' , 
	'e1' => 'Wind' , 
	'e2' => 'Wind' ,
	'e3' => 'Wind' ,




	'1e' => 'Lightning' , 
	'1f' => 'Lightning' , 
	'20' => 'Lightning' , 
	'21' => 'Lightning' , 

	'50' => 'Lightning' ,
	'51' => 'Lightning' ,
	'52' => 'Lightning' , 
	'53' => 'Lightning' , 

	'82' => 'Lightning' , 
	'83' => 'Lightning' , 
	'84' => 'Lightning' ,
	'85' => 'Lightning' ,

	'b4' => 'Lightning' , 
	'b5' => 'Lightning' , 
	'b6' => 'Lightning' , 
	'b7' => 'Lightning' , 

	'e6' => 'Lightning' ,
	'e7' => 'Lightning' ,
	'e8' => 'Lightning' , 
	'e9' => 'Lightning' ,

	'25' => 'Ground' , 
	'57' => 'Ground' , 
	'89' => 'Ground' ,
	'bb' => 'Ground' ,
	'ed' => 'Ground' ,

	'00' => 'Vacio',

	'fe' => 'Socket Vacio'
);

?>