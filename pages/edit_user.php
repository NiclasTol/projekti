<?php
$message = "";
$user = get_user( intval( $_GET["id"] ?? 0 ), $db );

if( ! $user ) {
    echo "Käyttäjää ei löydy";
    return;
}

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $username = trim( Request::post_string( "username" ) );

    if( strlen( $username ) < 4 ) {
        $message = "Käyttäjänimi on liian lyhyt";
    } elseif( $username !== $user->username && username_exists( $username, $db ) ) {
        $message = "Käyttäjänimi on jo käytössä";
    } else {
        $user = new User(
            username: $username,
            password: $user->password,
            id: $user->id,
        );

        update_user( $user, $db );
        $message = "Muutokset tallennettu";
    }
}
?>

<h3>Muokkaa käyttäjää</h3>
<?php echo $message; ?>
<form method="post">
    Käyttäjänimi: <input type="text" name="username" value="<?php echo htmlspecialchars( $user->username ); ?>" /><br />
    <button>Tallenna muutokset</button>
</form>