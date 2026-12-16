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

<div class="heading">
    <div>
        <h1><?php echo htmlspecialchars( $order->company ); ?></h1>
        <p>Tilaus #<?php echo intval( $order->id ); ?></p>
    </div>
    <div class="actions">
        <a class="button secondary" href="/index.php?page=orders">← Takaisin</a>
        <?php
        if( $order->invoiced ) {
            if( $order->invoice_number > 0 ) {
                echo '<a class="button secondary" href="/index.php?page=orders&download_invoice=' . intval( $order->id ) . '" target="_blank">↓ Lasku #' . intval( $order->invoice_number ) . '</a>';
            }
        } else {
            echo '
                <a class="button" href="/index.php?page=edit_order&id=' . intval( $order->id ) . '">Muokkaa tilausta</a>
                <form method="post" action="/index.php?page=orders" class="inline-form">
                    <input type="hidden" name="delete" value="' . intval( $order->id ) . '" />
                    ' . CSRF::hidden_field() . '
                    <button class="danger" onclick="return confirm(\'Haluatko varmasti poistaa tilauksen?\')">Poista tilaus</button>
                </form>
            ';
        }
        ?>
    </div>
</div>

<div class="card pad section">
    <h2>Asiakkaan tiedot</h2>
    <dl class="order-details">
        <div><dt>Numero</dt><dd><?php echo intval( $order->id ); ?></dd></div>
        <div><dt>Yritys</dt><dd><?php echo htmlspecialchars( $order->company ); ?></dd></div>
        <div><dt>Henkilö</dt><dd><?php echo htmlspecialchars( $order->person ); ?></dd></div>
        <div><dt>Lähiosoite</dt><dd><?php echo htmlspecialchars( $order->street_address ); ?></dd></div>
        <div><dt>Postinumero</dt><dd><?php echo htmlspecialchars( $order->postal_code ); ?></dd></div>
        <div><dt>Postitoimipaikka</dt><dd><?php echo htmlspecialchars( $order->city ); ?></dd></div>
        <div><dt>Tekijä</dt><dd><?php echo $creator ? htmlspecialchars( $creator->username ) : "Tuntematon"; ?></dd></div>
        <div><dt>Kommentti</dt><dd><?php echo htmlspecialchars( $order->comment ); ?></dd></div>
    </dl>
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
                    <th class="money">Määrä</th>
                    <th class="money">Hinta (€)</th>
                    <th class="money">Yhteensä</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;

                foreach( $order_rows as $row ) {
                    $row_total = $row->quantity * $row->unit_price;
                    $total = $total + $row_total;

                    echo '
                        <tr>
                            <td>' . htmlspecialchars( $row->description ) . '</td>
                            <td class="money">' . number_format( $row->quantity, 2, ",", " " ) . '</td>
                            <td class="money">' . number_format( $row->unit_price, 2, ",", " " ) . ' €</td>
                            <td class="money">' . number_format( $row_total, 2, ",", " " ) . ' €</td>
                        </tr>
                    ';
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="total">Yhteensä <strong><?php echo number_format( $total, 2, ",", " " ); ?> €</strong></div>
</div>