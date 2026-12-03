<?php
$order_id = Request::get_int( "id" );

$order = get_order( $order_id, $db );
$order_rows = get_order_rows( $order_id, $db );

?>
<h3>Tilauksen tiedot</h3>

Yritys: <?php echo htmlspecialchars( $order->company ); ?><br />
Kommentti: <?php echo htmlspecialchars( $order->comment ); ?><br />

  <table border ="1" cellpadding="5">
        <tr>
            <th>Nimike</th>
            <th>Määrä</th>
            <th>Hinta</th>
            <th>Yhteensä</th>
        </tr>
        <?php
        foreach( $order_rows as $row ) {
            echo '<tr class="order-row">
            <td>' . htmlspecialchars( $row->description ) . '</td>
            <td>' . $row->quantity  . '</td>
            <td>' . $row->unit_price  . '</td>
            <td>' . number_format( $row->quantity * $row->unit_price, 2, ",", " " ) . ' €</td>
        </tr>';
        }
        ?>

    </table>