<?php
require_once( __DIR__ . "/../autoload.php" );
require_once( __DIR__ . "/../functions.php" );

session_start();

if( empty(  $_SESSION ["user_id"] ) ){
    require ( "../login.php");
    exit;
}
if( Request::post_int( "logout" ) === 1 ) {
    if( ! CSRF::verify_token() ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } else {
        unset( $_SESSION["user_id"] );
        session_regenerate_id( true );
    }

    header( "Location: /" );
    exit;
}


?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tilausjärjestelmä</title>
    <link rel="stylesheet" href="/assets/css/style.css" type="text/css" />
</head>
<body>

<div class="wrapper">
    <h1 id="logo">Tilausjärjestelmä!</h1>

    <ul id="menu">
        <li><a href="/">Etusivu</a></li>
        <li><a href="/index.php?page=users">Käyttäjät</a></li>
        <li><a href="/index.php?page=orders">Tilaukset</a></li>
        <li>
            <form method="post" class="inline-form">
                <input type="hidden" name="logout" value="1" />
                <?php echo CSRF::hidden_field(); ?>
                <button onclick="return confirm('Haluatko varmasti kirjautua ulos?')">Kirjaudu ulos</button>
            </form>
        </li>
    </ul>

    <div class="content">
        <?php
        FlashMessages::show();

        $page = Request::get_string( "page", "home" );
        $page = preg_replace( "/[^a-z0-9_]/", "", $page );
        $page_file = __DIR__ . "/../pages/" . $page . ".php";


        if( ! file_exists( $page_file ) ) {
            echo "Sivua ei löydy!";
        } else {
            require_once( $page_file );
        }

        ?>
    </div>
</div>
</body>
</html>
