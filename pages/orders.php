<?php
$order_id = Request::post_int( "delete" );

if( $order_id > 0 ) {
    if( ! CSRF::verify_token() ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } else {
        delete_order( $order_id, $db );
        FlashMessages::success( "Tilaus poistettu" );
    }

    header( "Location: /index.php?page=orders" );
    exit;
}

$orders = get_orders( $db );
?>

<h3>Tilaukset</h3>
<p><a class="button" href="/index.php?page=add_order">Lisää uusi tilaus</a></p>
<table class="table">
    <tr>
        <th>Yritys</th>
        <th>Kommentti</th>
        <th class="number">Loppusumma</th>
        <th>Toiminnot</th>
    </tr>
<?php
foreach( $orders as $order ) {
    echo '
        <tr>
            <td>' . htmlspecialchars( $order->company ) . '</td>
            <td>' . htmlspecialchars( $order->comment ) . '</td>
            <td class="number">' . number_format( get_order_total( $order->id, $db ), 2, ",", " " ) . ' €</td>
            <td>
                <a class="action" href="/index.php?page=view_order&id=' . intval( $order->id ) . '" title="Näytä"><img src="/assets/images/view.png" alt="Näytä" /></a>
                <form method="post" class="inline-form">
                    <input type="hidden" name="delete" value="' . intval( $order->id ) . '" />
                    ' . CSRF::hidden_field() . '
                    <button class="action action-delete" onclick="return confirm(\'Haluatko varmasti poistaa tilauksen?\')">Poista</button>
                </form>
                <a class="action" href="/index.php?page=edit_order&id=' . intval( $order->id ) . '" title="Muokkaa"><img src="/assets/images/edit.png" alt="Muokkaa" /></a>
            </td>
        </tr>
    ';
}
?>
</table>