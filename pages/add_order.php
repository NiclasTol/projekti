<?php
$company = "";
$comment = "";
$order_rows = [];

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $company = trim( Request::post_string( "company" ) );
    $comment = trim( Request::post_string( "comment" ) );

    $order_rows = [];

    $descriptions = Request::post_array( "description" );
    $quantities = Request::post_array( "quantity" );
    $unit_prices = Request::post_array( "unit_price" );

    foreach( $descriptions as $i => $description ) {
        $quantity = floatval( str_replace( ",", ".", $quantities[$i] ?? "" ) );
        $unit_price = floatval( str_replace( ",", ".", $unit_prices[$i] ?? "" ) );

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
    } elseif( strlen( $company ) === 0 ) {
        FlashMessages::error( "Yritys puuttuu" );
    } elseif( strlen( $comment ) === 0 ) {
        FlashMessages::error( "Kommentti puuttuu" );
    } else {
        $order = new Order(
            company: $company,
            comment: $comment,
        );

        add_order( $order, $order_rows, $db );
        FlashMessages::success( "Tilaus lisätty" );

        header( "Location: /index.php?page=orders" );
        exit;
    }
}
?>

<h3>Lisää tilaus</h3>
<?php FlashMessages::show(); ?>

<form method='post'>
    <?php echo CSRF::hidden_field(); ?>
    <label>Yritys:</label> <input type="text" name="company" value="<?php echo htmlspecialchars( $company ); ?>" /><br />
    <label>Kommentti:</label> <input type="text" name="comment" value="<?php echo htmlspecialchars( $comment ); ?>" /><br />

    <table class="table">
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
                    <td><input type="text" name="quantity[]" size="5" value="' . number_format( $row->quantity, 2, ",", "" ) . '" /></td>
                    <td><input type="text" name="unit_price[]" size="5" value="' . number_format( $row->unit_price, 2, ",", "" ) . '" /></td>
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
    <button>Lisää tilaus</button>
</form>

<script src="/assets/js/orders.js"></script>