<?php
$company = "";
$comment = "";
$person = "";
$street_address = "";
$postal_code = "";
$city = "";
$order_rows = [];

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $company = trim( Request::post_string( "company" ) );
    $comment = trim( Request::post_string( "comment" ) );
    $person = trim( Request::post_string( "person" ) );
    $street_address = trim( Request::post_string( "street_address" ) );
    $postal_code = trim( Request::post_string( "postal_code" ) );
    $city = trim( Request::post_string( "city" ) );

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
    } elseif( strlen( $company ) === 0 ) {
        FlashMessages::error( "Yritys puuttuu" );
    } elseif( strlen( $comment ) === 0 ) {
        FlashMessages::error( "Kommentti puuttuu" );
    } elseif( strlen( $postal_code ) > 0 && ! ctype_digit( $postal_code ) ) {
        FlashMessages::error( "Postinumerossa saa olla vain numeroita" );
    } else {
        $order = new Order(
            company: $company,
            comment: $comment,
            person: $person,
            street_address: $street_address,
            postal_code: $postal_code,
            city: $city,
            user_id: get_current_user_id(),
        );

        add_order( $order, $order_rows, $db );
        FlashMessages::success( "Tilaus lisätty" );

        header( "Location: /index.php?page=orders" );
        exit;
    }
}
?>

<div class="heading">
    <div>
        <h1>Lisää tilaus</h1>
        <p>Täytä asiakkaan tiedot ja tilausrivit.</p>
    </div>
    <a class="button secondary" href="/index.php?page=orders">← Takaisin</a>
</div>

<?php FlashMessages::show(); ?>

<form method="post">
    <?php echo CSRF::hidden_field(); ?>
    <div class="card pad section">
        <h2>Asiakkaan tiedot</h2>
        <div class="fields">
            <label>Yritys<input type="text" name="company" value="<?php echo htmlspecialchars( $company ); ?>" autofocus /></label>
            <label>Henkilö<input type="text" name="person" value="<?php echo htmlspecialchars( $person ); ?>" /></label>
            <label>Lähiosoite<input type="text" name="street_address" value="<?php echo htmlspecialchars( $street_address ); ?>" /></label>
            <label>Postinumero<input type="text" name="postal_code" inputmode="numeric" value="<?php echo htmlspecialchars( $postal_code ); ?>" /></label>
            <label>Postitoimipaikka<input type="text" name="city" value="<?php echo htmlspecialchars( $city ); ?>" /></label>
            <label class="wide">Kommentti<textarea name="comment" rows="3"><?php echo htmlspecialchars( $comment ); ?></textarea></label>
        </div>
    </div>

    <div class="card section">
        <div class="pad">
            <h2>Tilausrivit</h2>
        </div>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nimike</th>
                        <th>Määrä</th>
                        <th>Hinta (€)</th>
                        <th class="money">Yhteensä</th>
                        <th>Poista</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach( $order_rows as $row ) {
                        echo '
                            <tr class="order-row">
                                <td><input type="text" name="description[]" value="' . htmlspecialchars( $row->description ) . '" /></td>
                                <td><input type="text" name="quantity[]" value="' . number_format( $row->quantity, 2, ",", "" ) . '" /></td>
                                <td><input type="text" name="unit_price[]" value="' . number_format( $row->unit_price, 2, ",", "" ) . '" /></td>
                                <td class="money row-total">' . number_format( $row->quantity * $row->unit_price, 2, ",", " " ) . '</td>
                                <td><a href="#" class="button danger small delete-row">Poista</a></td>
                            </tr>
                        ';
                    }
                    ?>
                    <tr class="order-row">
                        <td><input type="text" name="description[]" /></td>
                        <td><input type="text" name="quantity[]" /></td>
                        <td><input type="text" name="unit_price[]" /></td>
                        <td class="money row-total">0,00</td>
                        <td><a href="#" class="button danger small delete-row">Poista</a></td>
                    </tr>
                    <tr id="add-row-tr">
                        <td colspan="5"><button id="add-row" class="secondary">＋ Lisää rivi</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="total">Yhteensä <strong><span id="order-total">0,00</span> €</strong></div>
    </div>

    <div class="form-actions">
        <a class="button secondary" href="/index.php?page=orders">Peruuta</a>
        <button>Lisää tilaus</button>
    </div>
</form>

<script src="/assets/js/orders.js"></script>