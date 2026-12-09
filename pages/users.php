<?php

$user_id = Request::get_int( "delete" );

if( $user_id > 0 ) {
    if( $user_id === get_current_user_id() ) {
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
                <a class="action action-delete" href="/index.php?page=users&delete=' . intval( $user->id ) . '" onclick="return confirm(\'Haluatko varmasti poistaa käyttäjän?\')" title="Poista"><img src="/assets/images/delete.png" alt="Poista" /></a>
                <a class="action" href="/index.php?page=edit_user&id=' . intval( $user->id ) . '" title="Muokkaa"><img src="/assets/images/edit.png" alt="Muokkaa" /></a>
            </td>
        </tr>
    ';
}
?>
</table>