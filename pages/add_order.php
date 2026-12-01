<?php


if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $company = trim( Request::post_string( "company" ) );
    $comment = trim( Request::post_string( "comment" ) );

    $order_rows = [];

    foreach( $_POST["description"] as $i => $description ) {
        $quantityt = floatval ($_POST["quantity"][$i] ?? 0);
        $unit_price = floatval( $_POST["unit_price"][$i]  ?? 0);

        $order_row = new OrderRow(
            description: $description,
            quantity: $quantityt,
            unit_price: $unit_price,
        );

        $order_rows[] = $order_row;
    }

    if( count( $order_rows) === 0 ) {
        FlashMessages::add( "Lisää vähintään yksi rivi" );
    }elseif( strlen( $company ) === 0 ) {
        FlashMessages::add( "Yritys puuttuu" );
    } elseif( strlen( $comment ) === 0 ) {
        FlashMessages::add( "Kommentti puuttuu" );
    } else {
        $order = new Order(
            company: $company,
            comment: $comment,
        );

        add_order( $order, $order_rows, $db );
        FlashMessages::add( "Tilaus lisätty" );
  
        header( "Location: /index.php?page=orders" );
        exit;
    }

}
?>

<h3>Lisää tilaus</h3>
<?php FlashMessages::show(); ?>

<form method='post'>
    Yritys: <input type="text" name="company" /><br />
    Kommentti: <input type="text" name="comment" /><br />

    <table border ="1" cellpadding="5">
        <tr>
            <th>Nimike</th>
            <th>Määrä</th>
            <th>Hinta</th>
        </tr>
        <tr class="order-row">
            <td><input type="text" name="description[]" /></td>
            <td><input type="text" name="quantity[]" size="5" /></td>
            <td><input type="text" name="unit_price[]" size="5" /></td>
        </tr>
        <tr>
            <td colspan="3"><button id="add-row">Lisää rivi</button></td>
        </tr>
    </table>

    <button> Lisää tilaus </button>
</form>

<script>
    const add_row = document.querySelector ( " #add-row" );

    add_row.addEventListener( "click", function( e ) {
        e.preventDefault();

        const rows = document.querySelectorAll( ".order-row" );
        const row = rows[rows.length - 1];

       row.insertAdjacentHTML( "afterend", row.outerHTML );
    } );
</script>