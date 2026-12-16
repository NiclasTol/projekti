<?php
$user_id = Request::post_int( "delete" );

if( $user_id > 0 ) {
    if( ! CSRF::verify_token() ) {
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

<div class="heading">
    <div>
        <h1>Käyttäjät</h1>
        <p>Hallinnoi järjestelmän käyttäjiä.</p>
    </div>
    <a class="button" href="/index.php?page=add_user">＋ Lisää uusi käyttäjä</a>
</div>

<?php FlashMessages::show(); ?>

<div class="card">
    <div class="toolbar">
        <h2>Kaikki käyttäjät</h2>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Nimi</th>
                    <th>Toiminnot</th>
                </tr>
            </thead>
            <tbody>
<?php
foreach( $users as $user ) {
    $user_initial = mb_strtoupper( mb_substr( $user->username, 0, 1 ) );

    echo '
                <tr>
                    <td><span class="avatar">' . htmlspecialchars( $user_initial ) . '</span> <b>' . htmlspecialchars( $user->username ) . '</b></td>
                    <td>
                        <div class="actions">
                            <a class="button secondary small" href="/index.php?page=edit_user&id=' . intval( $user->id ) . '">Muokkaa</a>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="delete" value="' . intval( $user->id ) . '" />
                                ' . CSRF::hidden_field() . '
                                <button class="danger small" onclick="return confirm(\'Haluatko varmasti poistaa käyttäjän?\')">Poista</button>
                            </form>
                        </div>
                    </td>
                </tr>
    ';
}
?>
            </tbody>
        </table>
    </div>
</div>