<?php

return array(
    /* Set base_url" the relative url that point to HybridAuth Endpoint */
    'base_url' => URL::route('login.social.home').'/auth',

    "providers" => array (
        /* OpenID providers*/
        "OpenID" => array (
            "enabled" => false
        ),

        "Yahoo" => array (
            /*  Application ID: NQkXd358  http://developer.apps.yahoo.com/projects/NQkXd358 */
            "enabled" => true,
            "keys"    => array (
                "key" => "dj0yJmk9ekxWcndPSzZSUkhEJmQ9WVdrOVRsRnJXR1F6TlRnbWNHbzlOekF6TkRBeE1EWXkmcz1jb25zdW1lcnNlY3JldCZ4PWU5",
                "secret" => "8e09e8df3f9e727814c410749c8d64b8f1ed867d" ),
        ),

        "AOL"  => array (
            "enabled" => false
        ),

        "Google" => array (
            /* https://code.google.com/apis/console/ */
            "enabled" => true,
            "keys"    => array ( "id" => "1040404376442.apps.googleusercontent.com", "secret" => "sHyMYAbTCVEWM-2wyAhIRlRP" ),
        ),

        "Facebook" => array (
            /* https://developers.facebook.com/apps */
            "enabled" => true,
            "keys"    => array ( "id" => "281296815365276", "secret" => "7e41e3444a6fc5fa85637ae263378131" ),
        ),

        "Twitter" => array (
            /* https://dev.twitter.com/apps */
            "enabled" => true,
            "keys"    => array ( "key" => "2PdJTd8Vhfcs9VC81KfC21Snz", "secret" => "2IrLR4zKIDbMSoQcbgFfd3WFYnd8WgAUxhPJV1XH5BNiTZAInE" )
        ),

        "Live" => array (
            /* Windows Live  https://manage.dev.live.com/ApplicationOverview.aspx */
            "enabled" => true,
            "keys"    => array ( "id" => "00000000440F6B90", "secret" => "uMzAUMRODInfwLC1pzDM3uTHYNi7IcZJ" )
        ),

        "MySpace" => array (
            /* http://www.developer.myspace.com/ */
            "enabled" => true,
            "keys"    => array ( "key" => "", "secret" => "" )
        ),

        "LinkedIn" => array (
            /* https://www.linkedin.com/secure/developer */
            "enabled" => true,
            "keys"    => array ( "key" => "jk18l0l9qgfw", "secret" => "YktVDwHBTH6zWHkk" )
        ),

        "Foursquare" => array (
            /* https://www.foursquare.com/oauth/ */
            "enabled" => true,
            "keys"    => array ( "id" => "N1KAQ4DX14SF5BV0ENZDR5BUT3XNT1LKR3P3X33CYMZPE2T2", "secret" => "RAX2PWH1EGBMYIN0DDGC0JCUJKSIL0PIYXNU32BFRNNTW1YR" )
        ),

        "Goodreads" => array (
            /* http://www.goodreads.com/api */
            "enabled" => true,
            "keys"    => array ( "key" => "ccwbHS3pjskWnJuC3pU7SQ", "secret" => "VpCwnFMNWMFFV0ZNOIgA367heW8bPFJgVvk3ueYpVI" )
        ),

        "Instagram" => array (
            /* http://instagram.com/developer/register/# */
            "enabled" => true,
            "keys"    => array ( "id" => "", "secret" => "" )
        )
    ),

    "debug_mode" => true,
    "debug_file" => app_path().'\logs\hybridauth.log',
);
