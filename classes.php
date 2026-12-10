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
$class = array(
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
                99 => '-----------');

if ($personaje_clase == 2) {
    $skill[0] = '260000';
    $skill[1] = '280000';
    $skill[2] = '2d0000';
    $skill[3] = 'e90000';
}

if ($personaje_clase == 17 || $personaje_clase == 18) {
    $skill[0] = 'e80000';
}

if ($personaje_clase == 33 || $personaje_clase == 34) {
    $skill[0] = '2e0000';
    $skill[1] = '330000';
    $skill[2] = '340000';
    $skill[3] = '4d0000';
    $skill[4] = 'ea0000';
    $skill[5] = 'eb0000';
}

if ($personaje_clase == 48 || $personaje_clase == 50) {
    $skill[0] = 'ed0000';
}

if ($personaje_clase == 64 || $personaje_clase == 66) {
    $skill[0] = '4a0000';
    $skill[1] = '4e0000';
}

$skill_name = array(
'260000' => 'Decay', 
'280000' => 'Nova',
'2d0000' => 'Mana Glaive',
'e80000' => 'Swash Of Destruction',
'e90000' => 'Horse Power',
'2e0000' => 'Starfall',
'330000' => 'Ice Arrow',
'340000' => 'Penetration',
'4d0000' => 'Non-Shade Arrow',
'ea0000' => 'Reduce Dmg Shield',
'eb0000' => 'Five Shots',
'ed0000' => 'Gigantic Storm',
'4a0000' => 'Fire Blast',
'4e0000' => 'Fire Tornado'
);

?>
