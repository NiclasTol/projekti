<?php
if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    if( Request::post_string( "token" ) !== $_SESSION["token"] ) {}
    $username = trim( Request::post_string( "username" ) );
    $password = trim( Request::post_string( "password" ) );


    if( Request::post_string( "token" ) !== $_SESSION["token"] ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } elseif( strlen( $username ) < 4 ) {
        FlashMessages::error( "Käyttäjänimi on liian lyhyt" );
    } elseif( strlen( $password ) < 8 ) {
        FlashMessages::error( "Salasana on liian lyhyt" );
    } elseif( username_exists( $username, $db ) ) {
        FlashMessages::error( "Käyttäjänimi on jo käytössä" );
    } else {
        $user = new User(
            username: $username,
            password: $password,
        );
        add_user( $user, $db );
        FlashMessages::success( "Käyttäjä lisätty" );
        header( "Location: /index.php?page=users" );
        exit;
    }
}
?>

<h3>Lisää käyttäjä</h3>
<?php FlashMessages::show(); ?>
<form method="post">
    <label>Käyttäjänimi:</label> <input type="text" name="username" value="<?php echo htmlspecialchars( $username ?? "" ); ?>" /><br />
    <label>Salasana:</label> <input type="password" name="password" /><br />
    <input type="hidden" name="token" value="<?php echo htmlspecialchars( $_SESSION["token"] ); ?>" />
    <button>Lisää käyttäjä</button>
</form>