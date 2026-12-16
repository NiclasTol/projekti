<?php
$order_id = Request::get_int( "id" );

$order = get_order( $order_id, $db );

if( ! $order ) {
    FlashMessages::error( "Tilausta ei löydy" );

    header( "Location: /index.php?page=orders" );
    exit;
}

$order_rows = get_order_rows( $order_id, $db );
$creator = get_user( $order->user_id, $db );
?>
<h3>Tilauksen tiedot</h3>

<table>
    <tr>
        <td>Numero</td>
        <td><?php echo intval( $order->id ); ?></td>
    </tr>
    <tr>
        <td>Yritys</td>
        <td><?php echo htmlspecialchars( $order->company ); ?></td>
    </tr>
    <tr>
        <td>Kommentti</td>
        <td><?php echo htmlspecialchars( $order->comment ); ?></td>
    </tr>
    <tr>
        <td>Henkilö</td>
        <td><?php echo htmlspecialchars( $order->person ); ?></td>
    </tr>
    <tr>
        <td>Lähiosoite</td>
        <td><?php echo htmlspecialchars( $order->street_address ); ?></td>
    </tr>
    <tr>
        <td>Postinumero</td>
        <td><?php echo htmlspecialchars( $order->postal_code ); ?></td>
    </tr>
    <tr>
        <td>Postitoimipaikka</td>
        <td><?php echo htmlspecialchars( $order->city ); ?></td>
    </tr>
    <tr>
        <td>Tekijä</td>
        <td><?php echo $creator ? htmlspecialchars( $creator->username ) : "Tuntematon"; ?></td>
    </tr>
</table>

<table class="table">
    <tr>
        <th>Nimike</th>
        <th class="number">Määrä</th>
        <th class="number">Hinta</th>
        <th class="number">Yhteensä</th>
    </tr>
    <?php
    $total = 0;

    foreach( $order_rows as $row ) {
        $row_total = $row->quantity * $row->unit_price;
        $total += $row_total;

        echo '
            <tr class="order-row">
                <td>' . htmlspecialchars( $row->description ) . '</td>
                <td class="number">' . number_format( $row->quantity, 2, ",", " " ) . '</td>
                <td class="number">' . number_format( $row->unit_price, 2, ",", " " ) . ' €</td>
                <td class="number">' . number_format( $row_total, 2, ",", " " ) . ' €</td>
            </tr>
        ';
    }

    echo '
        <tr>
            <td colspan="3"><strong>Yhteensä</strong></td>
            <td class="number"><strong>' . number_format( $total, 2, ",", " " ) . ' €</strong></td>
        </tr>
    ';
    ?>
</table>