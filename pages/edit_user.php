<?php
$user = get_user( Request::get_int( "id" ), $db );

if( ! $user ) {
    FlashMessages::error( "Käyttäjää ei löydy" );

    header( "Location: /index.php?page=users" );
    exit;
}

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $username = trim( Request::post_string( "username" ) );
    $password = trim( Request::post_string( "password" ) );


    if( strlen( $username ) < 4 ) {
        FlashMessages::error( "Käyttäjänimi on liian lyhyt" ) ;
    } elseif( $username !== $user->username && username_exists( $username, $db ) ) {
        FlashMessages::error( "Käyttäjänimi on jo käytössä" );
    } elseif ( strlen( $password ) > 0 && strlen( $password ) <8 ) {
        FlashMessages::error ( "salasana on liian lyhyt" );
    } else {
        $password_hash = $user->password;

        if( strlen( $password ) >0 ) {
            $password_hash = password_hash( $password, PASSWORD_DEFAULT );
        }

        $user = new User(
            username: $username,
            password: $password_hash,
            id: $user->id,
        );

        update_user( $user, $db );
        FlashMessages::success( "Muutkoset tallennettu" );

        header( "Location: /index.php?page=users" );
        exit;
    }
}
?>

<h3>Muokkaa käyttäjää</h3>
<?php FlashMessages::show(); ?>
<form method="post">
    <label>Käyttäjänimi:</label> <input type="text" name="username" value="<?php echo htmlspecialchars( $user->username ); ?>" /><br />
    <label> salasana:</label> <input type="password" name="password" /><br />
    <button>Tallenna muutokset</button>
</form>