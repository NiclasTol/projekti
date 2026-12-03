<?php

$user_id = Request::get_int( "delete" );

if( $user_id > 0 ) {

    if( $user_id === get_current_user_id()) {
        FlashMessages::add("Et voi poistaa itseäsi!");
    }  elseif( ! user_id_exists( $user_id, $db ) ) {
        FlashMessages::add("Käyttäjää ei löydy");
    } else {
        delete_user( $user_id, $db );
        FlashMessages::add("Käyttäjä poistettu");

        header( "Location: /index.php?page=users" );
    exit;
    }
}

$users = get_users( $db );
?>

<h3>Käyttäjät</h3>

<?php FlashMessages::show(); ?>

<p><a href="/index.php?page=add_user">Lisää uusi käyttäjä</a></p>
<table border="1" cellpadding="5">
    <tr>
        <th>Nimi</th>
        <th>Toiminnot</th>
    </tr>
    <?php 
foreach (  $users as $user ) {
    echo '
       <tr>
            <td>'. htmlspecialchars( $user->username ) . '</td>
         <td>
            <a href="/index.php?page=users&delete=' . intval( $user->id ) . '" onclick="return confirm(\'Haluatko varmasti poistaa käyttäjän?\')">Poista</a>
             / <a href="/index.php?page=edit_user&id=' . intval (  $user->id ) .  '">Muokkaa</a>
         </td>
     </tr>
     ';
}
?>
  
</table>

