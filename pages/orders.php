<?php
$order_id = Request::post_int( "delete" );

if( $order_id > 0 ) {
    $order = get_order( $order_id, $db );

    if( ! CSRF::verify_token() ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } elseif( $order && $order->invoiced ) {
        FlashMessages::error( "Laskutettua tilausta ei voi poistaa" );
    } else {
        delete_order( $order_id, $db );
        FlashMessages::success( "Tilaus poistettu" );
    }

    header( "Location: /index.php?page=orders" );
    exit;
}

$invoice_order_id = Request::post_int( "invoice" );

if( $invoice_order_id > 0 ) {
    $order = get_order( $invoice_order_id, $db );

    if( ! CSRF::verify_token() ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } elseif( ! $order ) {
        FlashMessages::error( "Tilausta ei löydy" );
    } elseif( $order->invoiced ) {
        FlashMessages::error( "Tilaus on jo laskutettu" );
    } else {
        $order_rows = get_order_rows( $invoice_order_id, $db );
        $invoice = create_invoice( $order, $order_rows );

        if( ! $invoice ) {
            FlashMessages::error( "Laskun luonti epäonnistui" );
        } else {
            invoice_order( $invoice_order_id, $invoice["id"], (int) $invoice["number"], $db );
            FlashMessages::success( "Lasku #" . $invoice["number"] . " luotu" );
        }
    }

    header( "Location: /index.php?page=orders" );
    exit;
}

$download_order_id = Request::get_int( "download_invoice" );

if( $download_order_id > 0 ) {
    $order = get_order( $download_order_id, $db );

    if( ! $order || $order->invoice_id === "" ) {
        FlashMessages::error( "Laskua ei löydy" );
    } else {
        $url = get_invoice_pdf_url( $order->invoice_id );

        if( ! $url ) {
            FlashMessages::error( "Laskun lataus epäonnistui" );
        } else {
            header( "Location: " . $url );
            exit;
        }
    }

    header( "Location: /index.php?page=orders" );
    exit;
}

$orders = get_orders( $db );

$total = 0;
$invoice_count = 0;

foreach( $orders as $order ) {
    $total = $total + get_order_total( $order->id, $db );

    if( $order->invoiced ) {
        $invoice_count = $invoice_count + 1;
    }
}
?>

<div class="heading">
    <div>
        <h1>Tilaukset</h1>
        <p>Hallinnoi tilauksia ja laskuja yhdessä paikassa.</p>
    </div>
    <a class="button" href="/index.php?page=add_order">＋ Lisää uusi tilaus</a>
</div>

<div class="stats">
    <div class="stat"><span>Tilauksia yhteensä</span><strong><?php echo count( $orders ); ?></strong></div>
    <div class="stat"><span>Tilausten arvo</span><strong><?php echo number_format( $total, 2, ",", " " ); ?> €</strong></div>
    <div class="stat"><span>Laskuja</span><strong><?php echo $invoice_count; ?></strong></div>
</div>

<div class="card">
    <div class="toolbar">
        <h2>Kaikki tilaukset</h2>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Nro</th>
                    <th>Yritys</th>
                    <th class="hide-mobile">Kommentti</th>
                    <th class="money">Loppusumma</th>
                    <th>Toiminnot</th>
                </tr>
            </thead>
            <tbody>
<?php
if( count( $orders ) === 0 ) {
    echo '
                <tr>
                    <td colspan="5">Ei tilauksia</td>
                </tr>
    ';
}

foreach( $orders as $order ) {
    $order_total = get_order_total( $order->id, $db );

    $row_class = "";
    $buttons = "";

    if( $order->invoiced ) {
        $row_class = "invoiced";

        if( $order->invoice_number > 0 ) {
            $buttons = '<a class="button secondary small" href="/index.php?page=orders&download_invoice=' . intval( $order->id ) . '" target="_blank">↓ Lasku #' . intval( $order->invoice_number ) . '</a>';
        }
    } else {
        $buttons = '
            <a class="button secondary small" href="/index.php?page=edit_order&id=' . intval( $order->id ) . '">Muokkaa</a>
            <form method="post" class="inline-form">
                <input type="hidden" name="invoice" value="' . intval( $order->id ) . '" />
                ' . CSRF::hidden_field() . '
                <button class="small" onclick="return confirm(\'Haluatko varmasti laskuttaa tilauksen?\')">Laskuta</button>
            </form>
            <form method="post" class="inline-form">
                <input type="hidden" name="delete" value="' . intval( $order->id ) . '" />
                ' . CSRF::hidden_field() . '
                <button class="danger small" onclick="return confirm(\'Haluatko varmasti poistaa tilauksen?\')">Poista</button>
            </form>
        ';
    }

    echo '
                <tr class="' . $row_class . '">
                    <td>' . intval( $order->id ) . '</td>
                    <td><b>' . htmlspecialchars( $order->company ) . '</b></td>
                    <td class="hide-mobile">' . htmlspecialchars( $order->comment ) . '</td>
                    <td class="money">' . number_format( $order_total, 2, ",", " " ) . ' €</td>
                    <td>
                        <div class="actions">
                            <a class="button secondary small" href="/index.php?page=view_order&id=' . intval( $order->id ) . '">Näytä</a>
                            ' . $buttons . '
                        </div>
                    </td>
                </tr>
    ';
}
?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2"><b>Yhteensä</b></td>
                    <td class="hide-mobile"></td>
                    <td class="money"><b><?php echo number_format( $total, 2, ",", " " ); ?> €</b></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="foot">Näytetään <?php echo count( $orders ); ?> tilausta</div>
</div>