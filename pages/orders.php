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
?>

<h3>Tilaukset</h3>
<p><a class="button" href="/index.php?page=add_order">Lisää uusi tilaus</a></p>
<table class="table">
    <tr>
        <th>Nro</th>
        <th>Yritys</th>
        <th>Kommentti</th>
        <th class="number">Loppusumma</th>
        <th>Toiminnot</th>
    </tr>
<?php
$total = 0;

if( count( $orders ) === 0 ) {
    echo '
        <tr>
            <td colspan="5">Ei tilauksia</td>
        </tr>
    ';
}

foreach( $orders as $order ) {
    $order_total = get_order_total( $order->id, $db );
    $total = $total + $order_total;

    $row_class = "";
    $buttons = "";

    if( $order->invoiced ) {
        $row_class = "invoiced";

        if( $order->invoice_number > 0 ) {
            $buttons = '<a class="action" href="/index.php?page=orders&download_invoice=' . intval( $order->id ) . '">Lataa lasku #' . intval( $order->invoice_number ) . '</a>';
        }
    } else {
        $buttons = '
            <a class="action" href="/index.php?page=edit_order&id=' . intval( $order->id ) . '">Muokkaa</a>
            <form method="post" class="inline-form">
                <input type="hidden" name="invoice" value="' . intval( $order->id ) . '" />
                ' . CSRF::hidden_field() . '
                <button class="action" onclick="return confirm(\'Haluatko varmasti laskuttaa tilauksen?\')">Laskuta</button>
            </form>
            <form method="post" class="inline-form">
                <input type="hidden" name="delete" value="' . intval( $order->id ) . '" />
                ' . CSRF::hidden_field() . '
                <button class="action action-delete" onclick="return confirm(\'Haluatko varmasti poistaa tilauksen?\')">Poista</button>
            </form>
        ';
    }

    echo '
        <tr class="' . $row_class . '">
            <td>' . intval( $order->id ) . '</td>
            <td>' . htmlspecialchars( $order->company ) . '</td>
            <td>' . htmlspecialchars( $order->comment ) . '</td>
            <td class="number">' . number_format( $order_total, 2, ",", " " ) . ' €</td>
            <td>
                <a class="action" href="/index.php?page=view_order&id=' . intval( $order->id ) . '">Näytä</a>
                ' . $buttons . '
            </td>
        </tr>
    ';
}

echo '
    <tr>
        <td colspan="3"><strong>Yhteensä</strong></td>
        <td class="number"><strong>' . number_format( $total, 2, ",", " " ) . ' €</strong></td>
        <td></td>
    </tr>
';
?>
</table>