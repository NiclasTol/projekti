<?php
$username = "";

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $username = trim( Request::post_string( "username" ) );
    $password = trim( Request::post_string( "password" ) );

    if( ! CSRF::verify_token() ) {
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

<div class="heading">
    <div>
        <h1>Lisää käyttäjä</h1>
        <p>Käyttäjän tiedot</p>
    </div>
</div>

<?php FlashMessages::show(); ?>

<form method="post" class="card pad narrow">
    <?php echo CSRF::hidden_field(); ?>
    <label>Käyttäjänimi<input type="text" name="username" value="<?php echo htmlspecialchars( $username ); ?>" autofocus /></label>
    <label>Salasana<input type="password" name="password" /></label>
    <div class="form-actions">
        <a class="button secondary" href="/index.php?page=users">Peruuta</a>
        <button>Lisää käyttäjä</button>
    </div>
</form>