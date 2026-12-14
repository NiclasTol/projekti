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
$total = 0;

if( count( $orders ) === 0 ) {
    echo '
        <tr>
            <td colspan="4">Ei tilauksia</td>
        </tr>
    ';
}

foreach( $orders as $order ) {
    $order_total = get_order_total( $order->id, $db );
    $total += $order_total;

    echo '
        <tr>
            <td>' . htmlspecialchars( $order->company ) . '</td>
            <td>' . htmlspecialchars( $order->comment ) . '</td>
            <td class="number">' . number_format( $order_total, 2, ",", " " ) . ' €</td>
            <td>
                <a class="action action-view" href="/index.php?page=view_order&id=' . intval( $order->id ) . '">Näytä</a>
                <form method="post" class="inline-form">
                    <input type="hidden" name="delete" value="' . intval( $order->id ) . '" />
                    ' . CSRF::hidden_field() . '
                    <button class="action action-delete" onclick="return confirm(\'Haluatko varmasti poistaa tilauksen?\')">Poista</button>
                </form>
                <a class="action action-edit" href="/index.php?page=edit_order&id=' . intval( $order->id ) . '">Muokkaa</a>
            </td>
        </tr>
    ';
}

echo '
    <tr>
        <td colspan="2"><strong>Yhteensä</strong></td>
        <td class="number"><strong>' . number_format( $total, 2, ",", " " ) . ' €</strong></td>
        <td></td>
    </tr>
';
?>
</table>