<?php
$order_id = Request::get_int( "id" );

$order = get_order( $order_id, $db );

if( ! $order ) {
    FlashMessages:: error( "Tilausta ei löydy" );

    header ( "Location: /index.php?page=orders" );
    exit;
}
$order_rows = get_order_rows( $order_id, $db );

?>
<h3>Tilauksen tiedot</h3>

<table>
    <tr>
        <td>Yritys</td>
        <td><?php echo htmlspecialchars( $order->company ); ?></td>
    </tr>
    <tr>
        <td>Kommentti</td>
        <td><?php echo htmlspecialchars( $order->comment ); ?></td>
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
        foreach( $order_rows as $row ) {
            echo '<tr class="order-row">
            <td>' . htmlspecialchars( $row->description ) . '</td>
            <td class="number">' . number_format( $row->quantity, 2, ",", " " ) . '</td>
            <td class="number">' . number_format( $row->unit_price, 2, ",", " " ) . ' €</td>
            <td class="number">' . number_format( $row->quantity * $row->unit_price, 2, ",", " " ) . ' €</td>
        </tr>';
        }
        ?>

    </table>