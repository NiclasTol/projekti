<?php
$orders = get_orders( $db );
if ( isset( $_GET["delete"] ) ) {
    delete_order( intval( $_GET["delete"] ), $db );

    header( "location: /index.php?page=orders" );
    exit;
}

$orders = get_orders( $db );
?>

<h3>Tilaukset</h3>
<p><a href="/index.php?page=add_order">Lisää uusi tilaus</a></p>
<table border="1" cellpadding="5">
    <tr>
        <th>Yritys</th>
        <th>Kommentti</th>
        <th>Toiminnot</th>
    </tr>
    <?php
foreach (  $orders as $order ) {
    echo '
       <tr>
            <td>'. htmlspecialchars( $order->company ) . '</td>
            <td>'. htmlspecialchars( $order->comment ) . '</td>
             <td>
                <a href="/index.php?page=view_order&id=' . intval( $order->id ) . '">Näytä</a> /
                <a href="/index.php?page=orders&delete=' . intval( $order->id ) . '">Poista</a> /
                <a href="/index.php?page=edit_order&id=' . intval( $order->id ) . '">Muokkaa</a>
            </td>
            
       </tr>
     ';
}
?>

</table>