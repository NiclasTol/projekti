<?php

$order_id = Request::get_int( "id" );

$order = get_order($order_id,  $db );
$order_rows = get_order_rows( $order_id, $db );

if( ! $order ) {
    echo "Tilausta ei löydy";
    return;
}

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $order->company = trim( Request::post_string( "company" ) );
    $order->comment = trim( Request::post_string( "comment" ) );

    $order_rows = [];

    $descriptions = Request::post_array( "description" );
    $quantities = Request::post_array( "quantity" );
    $unit_prices = Request::post_array( "unit_price" );

    foreach( $descriptions as $i => $description ) {
        $quantity = floatval( $quantities[$i] ?? 0 );
        $unit_price = floatval( $unit_prices[$i] ?? 0 );

        if( $description === "" && $quantity == 0 && $unit_price == 0 ) {
            continue;
        }

        $order_row = new OrderRow(
            description: $description,
            quantity: $quantity,
            unit_price: $unit_price,
        );

        $order_rows[] = $order_row;
    }

    if( count( $order_rows) === 0 ) {
        FlashMessages::add( "Lisää vähintään yksi rivi" );
    }elseif( strlen( $order->company ) === 0 ) {
        FlashMessages::add( "Yritys puuttuu" );
    } elseif( strlen( $order->comment ) === 0 ) {
        FlashMessages::add( "Kommentti puuttuu" );
    } else {
        update_order( $order, $order_rows, $db );
        FlashMessages::add( "Tilaus tallennettu" );
  
        header( "Location: /index.php?page=orders" );
        exit;
    }

}
?>

<h3>Muokkaa tilausta</h3>
<?php FlashMessages::show() ?>
<form method="post">
    Yritys: <input type="text" name="company" value="<?php echo htmlspecialchars( $order->company ); ?>" /><br />
    Kommentti: <input type="text" name="comment" value="<?php echo htmlspecialchars( $order->comment ); ?>" /><br />
  

    <table border ="1" cellpadding="5">
        <tr>
            <th>Nimike</th>
            <th>Määrä</th>
            <th>Hinta</th>
            <th>Poista</th>
        </tr>
        <?php
        foreach( $order_rows as $row ) {
            echo '
            <tr class="order-row">
            <td><input type="text" name="description[]" value="' . htmlspecialchars( $row->description ) . '" /></td>
            <td><input type="text" name="quantity[]" size="5" value="' . $row->quantity .  '" /></td>
            <td><input type="text" name="unit_price[]" size="5" value="' . $row->unit_price . '" /></td>
            <td><a href="#" class="delete-row">Poista</a></td>
             </tr>
            ';
        }

        ?>
        <tr class="order-row">
            <td><input type="text" name="description[]" /></td>
            <td><input type="text" name="quantity[]" size="5" /></td>
            <td><input type="text" name="unit_price[]" size="5" /></td>
            <td><a href="#" class="delete-row">Poista</a></td>
        </tr>
        <tr id="add-row-tr">
            <td colspan="4"><button id="add-row">Lisää rivi</button></td>
        </tr>
    </table>
    <button>Tallenna muutokset</button>
</form>

<script src="/assets/js/orders.js"></script>