<?php
function build_header_seo( )
{
    require( "seo_config.php" );
    global $core;
    global $core_run_script;
    global $head_keywords;
    global $head_description;
    if ( empty( $head_keywords ) ) // si la variable esta vacia, se define
    {
        $meta_keywords = $core_seo['meta_keywords'];
    }
    else
    {
        $meta_keywords = $head_keywords.",".$core_seo['meta_keywords'];
    }
	
	
    if ( empty( $head_description ) )
    {
        $meta_description = $core_seo['meta_description'];
    }
    else
    {
        $meta_description = $head_description;
    }
	
	
    if ( !isset( $_GET[LOAD_GET_PAGE] ) )
    {
        echo "<!-- no cache headers -->\n<meta http-equiv=\"Pragma\" content=\"no-cache\" />\n<meta http-equiv=\"Expires\" content=\"-1\" />\n<meta http-equiv=\"Cache-Control\" content=\"no-cache\" />\n<!-- end no cache headers -->\n<link rel=\"canonical\" href=\"".$core['config']['website_url']."/\" />\n";
    }
    else
    {
        echo "<base href=\"".$core['config']['website_url']."/\" /><!--[if IE]></base><![endif]-->\n<link rel=\"canonical\" href=\"".$core['config']['website_url']."/".$core_run_script."\" />\n";
    }
    echo "<meta name=\"author\" content=\"PHPCore\" />\n<meta name=\"generator\" content=\"BricourtCore ".$core['version']."\" />\n<meta name=\"keywords\" content=\"".$meta_keywords."\" />\n<meta name=\"description\" content=\"".$meta_description."\" />\n";
}

function build_header_title( )
{
    global $core;
    global $page_title;
    global $menu_links_title;
    global $menu_links_translated;
    if ( isset( $page_title ) )
    {
        echo "".str_replace( $menu_links_title, $menu_links_translated, $page_title )." - ".$core['config']['websitetitle']."";
    }
    else
    {
        echo "".$core['config']['websitetitle']."";
    }
}

function build_footer( )
{
    global $core;
    echo "<div align=\"center\" class=\"footer_font\">\n<!-- Do not remove MMORPG Core copyright notice -->\n<a href=\"https://www.facebook.com/MuOnlineDeveloper\" target=\"_blank\">BricourtCore&#8482;</a> Engine Version ".$core['version']."<br>\nCopyright ©";
    if ( date( "Y" ) == "2009" )
    {
        echo "2022";
    }
    else
    {
        echo "2022 - ".date( "Y" )."";
    }
    echo ", Bricourt Core. All rights reserved.\n<!-- Do not remove MMORPG Core copyright notice -->";
    if ( !empty( $core['config']['copyright'] ) )
    {
        echo "\n<br>".stripslashes( $core['config']['copyright'] )."";
    }
    echo "\n</div>\n";
}


?>