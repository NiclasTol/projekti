<?php
$message = "";
$order = get_order( intval( $_GET["id"] ?? 0 ), $db );

if( ! $order ) {
    echo "Tilausta ei löydy";
    return;
}

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $company = trim( Request::post_string( "company" ) );
    $comment = trim( Request::post_string( "comment" ) );

    if( strlen( $company ) === 0 ) {
        $message = "Yritys puuttuu";
    } elseif( strlen( $comment ) === 0 ) {
        $message = "Kommentti puuttuu";
    } else {
        $order = new Order(
            company: $company,
            comment: $comment,
            id: $order->id,
        );

        update_order( $order, $db );
        $message = "Muutokset tallennettu";
    }
}
?>

<h3>Muokkaa tilausta</h3>
<?php echo $message; ?>
<form method="post">
    Yritys: <input type="text" name="company" value="<?php echo htmlspecialchars( $order->company ); ?>" /><br />
    Kommentti: <input type="text" name="comment" value="<?php echo htmlspecialchars( $order->comment ); ?>" /><br />
    <button>Tallenna muutokset</button>
</form>