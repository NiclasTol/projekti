<?php

$user_id = Request::post_int( "delete" );

if( $user_id > 0 ) {
    if( Request::post_string( "token" ) !== $_SESSION["token"] ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } elseif( $user_id === get_current_user_id() ) {
        FlashMessages::error( "Et voi poistaa itseäsi!" );
    } elseif( ! user_id_exists( $user_id, $db ) ) {
        FlashMessages::error( "Käyttäjää ei löydy" );
    } else {
        delete_user( $user_id, $db );
        FlashMessages::success( "Käyttäjä poistettu" );

        header( "Location: /index.php?page=users" );
        exit;
    }
}

$users = get_users( $db );
?>

<h3>Käyttäjät</h3>

<?php FlashMessages::show(); ?>

<p><a class="button" href="/index.php?page=add_user">Lisää uusi käyttäjä</a></p>
<table class="table">
    <tr>
        <th>Nimi</th>
        <th>Toiminnot</th>
    </tr>
<?php
foreach( $users as $user ) {
    echo '
        <tr>
            <td>' . htmlspecialchars( $user->username ) . '</td>
            <td>
                <form method="post" class="inline-form">
                    <input type="hidden" name="delete" value="' . intval( $user->id ) . '" />
                    <input type="hidden" name="token" value="' . htmlspecialchars( $_SESSION["token"] ) . '" />
                    <button class="action action-delete" onclick="return confirm(\'Haluatko varmasti poistaa käyttäjän?\')">Poista</button>
                </form>
                <a class="action action-edit" href="/index.php?page=edit_user&id=' . intval( $user->id ) . '">Muokkaa</a>
            </td>
        </tr>
    ';
}
?>
</table>