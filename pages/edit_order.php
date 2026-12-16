<?php
$order_id = Request::get_int( "id" );

$order = get_order( $order_id, $db );
$order_rows = get_order_rows( $order_id, $db );

if( ! $order ) {
     FlashMessages::error( "Tilausta ei löydy" );

    header( "Location: /index.php?page=orders" );
    exit;
}

if( $order->invoiced ) {
    FlashMessages::error( "Laskutettua tilausta ei voi muokata" );

    header( "Location: /index.php?page=orders" );
    exit;
}

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $order->company = trim( Request::post_string( "company" ) );
    $order->comment = trim( Request::post_string( "comment" ) );
    $order->person = trim( Request::post_string( "person" ) );
    $order->street_address = trim( Request::post_string( "street_address" ) );
    $order->postal_code = trim( Request::post_string( "postal_code" ) );
    $order->city = trim( Request::post_string( "city" ) );

    $order_rows = [];

    $descriptions = Request::post_array( "description" );
    $quantities = Request::post_array( "quantity" );
    $unit_prices = Request::post_array( "unit_price" );

    foreach( $descriptions as $i => $description ) {
        $quantity = parse_price( $quantities[$i] ?? "" );
        $unit_price = parse_price( $unit_prices[$i] ?? "" );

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

    if( ! CSRF::verify_token() ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } elseif( count( $order_rows ) === 0 ) {
        FlashMessages::error( "Lisää vähintään yksi rivi" );
    } elseif( strlen( $order->company ) === 0 ) {
        FlashMessages::error( "Yritys puuttuu" );
    } elseif( strlen( $order->comment ) === 0 ) {
        FlashMessages::error( "Kommentti puuttuu" );
    } elseif( strlen( $order->postal_code ) > 0 && ! ctype_digit( $order->postal_code ) ) {
        FlashMessages::error( "Postinumerossa saa olla vain numeroita" );
    } else {
        update_order( $order, $order_rows, $db );
        FlashMessages::success( "Tilaus tallennettu" );

        header( "Location: /index.php?page=orders" );
        exit;
    }
}
?>

<h3>Muokkaa tilausta</h3>
<?php FlashMessages::show(); ?>
<form method="post">
    <?php echo CSRF::hidden_field(); ?>
    <label>Yritys:</label> <input type="text" name="company" value="<?php echo htmlspecialchars( $order->company ); ?>" autofocus /><br />
    <label>Henkilö:</label> <input type="text" name="person" value="<?php echo htmlspecialchars( $order->person ); ?>" /><br />
    <label>Lähiosoite:</label> <input type="text" name="street_address" value="<?php echo htmlspecialchars( $order->street_address ); ?>" /><br />
    <label>Postinumero:</label> <input type="text" name="postal_code" value="<?php echo htmlspecialchars( $order->postal_code ); ?>" /><br />
    <label>Postitoimipaikka:</label> <input type="text" name="city" value="<?php echo htmlspecialchars( $order->city ); ?>" /><br />
    <label>Kommentti:</label> <textarea name="comment" rows="4"><?php echo htmlspecialchars( $order->comment ); ?></textarea><br />

    <table class="table">
        <tr>
            <th>Nimike</th>
            <th>Määrä</th>
            <th>Hinta</th>
            <th class="number">Yhteensä</th>
            <th>Poista</th>
        </tr>
        <?php
        foreach( $order_rows as $row ) {
            echo '
                <tr class="order-row">
                    <td><input type="text" name="description[]" value="' . htmlspecialchars( $row->description ) . '" /></td>
                    <td><input type="text" name="quantity[]" size="5" value="' . number_format( $row->quantity, 2, ",", "" ) . '" /></td>
                    <td><input type="text" name="unit_price[]" size="5" value="' . number_format( $row->unit_price, 2, ",", "" ) . '" /></td>
                    <td class="number row-total">' . number_format( $row->quantity * $row->unit_price, 2, ",", " " ) . '</td>
                    <td><a href="#" class="delete-row">Poista</a></td>
                </tr>
            ';
        }
        ?>
        <tr class="order-row">
            <td><input type="text" name="description[]" /></td>
            <td><input type="text" name="quantity[]" size="5" /></td>
            <td><input type="text" name="unit_price[]" size="5" /></td>
            <td class="number row-total">0,00</td>
            <td><a href="#" class="delete-row">Poista</a></td>
        </tr>
        <tr id="add-row-tr">
            <td colspan="5"><button id="add-row" class="button">Lisää rivi</button></td>
        </tr>
    </table>
    <p>Yhteensä: <strong><span id="order-total">0,00</span> €</strong></p>
    <button class="button">Tallenna muutokset</button>
</form>

<script src="/assets/js/orders.js"></script>