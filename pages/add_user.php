<?php
if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $username = trim( Request::post_string( "username" ) );
    $password = trim( Request::post_string( "password" ) );

    if( strlen( $username ) < 4 ) {
        FlashMessages::add("käyttäjänimi on liian lyhyt");
    } elseif( strlen( $password ) < 8 ) {
        FlashMessages::add("salasana on liian lyhyt");
    } elseif( username_exists( $username, $db ) ) {
        FlashMessages::add("Käyttäjänimi on jo käytössä");
    } else {
        $user = new User(
            username: $username,
            password: $password,

        );
            add_user( $user, $db );
            FlashMessages::add("käyttäjä lisätty", "success");
            
            header( "Location: /index.php?page=users" );
    exit;
   }
}
?>

<h3>Lisää käyttäjä</h3>
<?php FlashMessages::show()
 ?>
<form method='post'>
    
    Käyttäjänimi: <input type="text" name="username" value="<?php echo htmlspecialchars( $username ?? "" ); ?>" /><br />
    Salasana: <input type="password" name="password" /><br />
    <button> Lisää käyttäjä </button>

</form>