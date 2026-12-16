<?php
$settings = require( "settings.php" );

$db = new PDO(
    dsn: "mysql:dbname=" . $settings["dbname"],
    username: $settings["username"],
    password: $settings["password"],
);

function delete_user( int $user_id, PDO $db ): void {
    $stmt = $db->prepare( "DELETE FROM users WHERE id = :id" );

    $stmt->execute( [
        ":id" => $user_id,
    ] );
}

function get_orders( $db ) {
    $rows = $db->query( "SELECT * FROM orders ORDER BY id DESC" )->fetchAll();

    $orders = [];
    foreach( $rows as $row ) {
        $orders[] = new Order(
            company: $row["company"],
            comment: $row["comment"],
            invoiced: (bool) $row["invoiced"],
            invoice_id: $row["invoice_id"],
            invoice_number: (int) $row["invoice_number"],
            id: (int) $row["id"],
        );
    }
    return $orders;
}

/**
 * @return array<OrderRow>
 */
function get_order_rows( int $order_id, PDO $db ): array {
    $stmt = $db->prepare( "SELECT id, order_id, description, quantity, unit_price FROM order_rows WHERE order_id = :order_id" );

    $stmt->execute( [
        ":order_id" => $order_id,
    ] );

    $results = $stmt->fetchAll( PDO::FETCH_ASSOC );

    $order_rows = [];

    foreach( $results as $result ) {
        $order_row = new OrderRow(
            description: $result["description"],
            quantity: $result["quantity"],
            unit_price: $result["unit_price"],
            id: $result["id"],
            order_id: $result["order_id"],
        );

        $order_rows[] = $order_row;
    }

    return $order_rows;
}

function get_order_total( int $order_id, PDO $db ): float {
    $stmt = $db->prepare( "SELECT SUM( quantity * unit_price ) AS total FROM order_rows WHERE order_id = :order_id" );

    $stmt->execute( [
        ":order_id" => $order_id,
    ] );

    $result = $stmt->fetch( PDO::FETCH_ASSOC );

    return (float) ( $result["total"] ?? 0 );
}

function parse_price( string|float|int $value ): float {
    if( is_string( $value ) ) {
        $value = str_replace( ",", ".", trim( $value ) );
        $value = str_replace( " ", "", $value );
    }

    return floatval( $value );
}

/**
 * @param array<OrderRow> $order_rows
 */
function add_order( Order $order, array $order_rows, PDO $db ) {
    $stmt = $db->prepare(
        "INSERT INTO orders (
            company,
            comment,
            person,
            street_address,
            postal_code,
            city,
            user_id
        ) VALUES (
            :company,
            :comment,
            :person,
            :street_address,
            :postal_code,
            :city,
            :user_id
        )"
    );
    $stmt->execute( [
        ":company" => $order->company,
        ":comment" => $order->comment,
        ":person" => $order->person,
        ":street_address" => $order->street_address,
        ":postal_code" => $order->postal_code,
        ":city" => $order->city,
        ":user_id" => $order->user_id,
    ] );

    $id = (int) $db->lastInsertId();

    foreach( $order_rows as $row ) {
        $stmt = $db->prepare(
            "INSERT INTO order_rows (
                order_id,
                description,
                quantity,
                unit_price
            ) VALUES (
                :order_id,
                :description,
                :quantity,
                :unit_price
            )"
        );
        $stmt->execute( [
            ":order_id" => $id,
            ":description" => $row->description,
            ":quantity" => $row->quantity,
            ":unit_price" => $row->unit_price,
        ] );
    }
}

function user_id_exists( string $user_id, PDO $db ): bool {
    $stmt = $db->prepare( "SELECT id FROM users WHERE id = :id LIMIT 1" );

    $stmt->execute( [
        ":id" => $user_id,
    ] );

    $user = $stmt->fetch( PDO::FETCH_ASSOC );

    if( ! $user ) {
        return false;
    } else {
        return true;
    }
}

function get_current_user_id(): ?int {
    return $_SESSION["user_id"] ?? null;
}

function username_exists( string $username, PDO $db ): bool {
    $stmt = $db->prepare( "SELECT id FROM users WHERE username = :username LIMIT 1" );

    $stmt->execute( [
        ":username" => $username
    ] );

    $user = $stmt->fetch( PDO::FETCH_ASSOC );
    if( ! $user ) {
        return false;
    } else {
        return true;
    }
}

function add_user( User $user, PDO $db ): int {
    $stmt = $db->prepare( "
    INSERT INTO users (
    username,
    password
    ) VALUES (
     :username,
     :password
     )
" );
    $stmt->execute( [
        ":username" => $user->username,
        ":password" => password_hash( $user->password, PASSWORD_DEFAULT ),
    ] );

    return $db->lastInsertId();
}

/**
 * @return array<User>
 */
function get_users( PDO $db ): array {
    $stmt = $db->query( "SELECT id, username, password FROM users ORDER BY username" );

    $results = $stmt->fetchAll( PDO::FETCH_ASSOC );

    $users = [];

    foreach( $results as $result ) {
        $user = new User(
            username: $result["username"],
            password: $result["password"],
            id: $result["id"],
        );

        $users[] = $user;
    }

    return $users;
}

function authenticate_user( string $username, string $password, PDO $db ): ?int {
    $stmt = $db->prepare( "SELECT id, password FROM users WHERE username = :username LIMIT 1" );

    $stmt->execute( [
        ":username" => $username
    ] );

    $user = $stmt->fetch( PDO::FETCH_ASSOC );
    if( ! $user ) {
        return null;
    }
    if( ! password_verify( $password, $user["password"] ) ) {
        return null;
    }

    return $user["id"];
}

function get_user( int $user_id, PDO $db ): ?User {
    $stmt = $db->prepare( "SELECT id, username, password FROM users WHERE id = :id LIMIT 1" );
    $stmt->execute( [ ":id" => $user_id ] );
    $result = $stmt->fetch( PDO::FETCH_ASSOC );

    if( ! $result ) {
        return null;
    }

    return new User(
        username: $result["username"],
        password: $result["password"],
        id: $result["id"],
    );
}

function update_user( User $user, PDO $db ): void {
    $stmt = $db->prepare( "UPDATE users SET username = :username, password = :password WHERE id = :id" );
    $stmt->execute( [
        ":username" => $user->username,
        ":password" => $user->password,
        ":id" => $user->id,
    ] );
}

function get_order( int $order_id, PDO $db ): ?Order {
    $stmt = $db->prepare( "SELECT id, company, comment, person, street_address, postal_code, city, user_id, invoiced, invoice_id, invoice_number FROM orders WHERE id = :id LIMIT 1" );
    $stmt->execute( [ ":id" => $order_id ] );
    $result = $stmt->fetch( PDO::FETCH_ASSOC );

    if( ! $result ) {
        return null;
    }

    return new Order(
        company: $result["company"],
        comment: $result["comment"],
        person: $result["person"],
        street_address: $result["street_address"],
        postal_code: $result["postal_code"],
        city: $result["city"],
        user_id: $result["user_id"],
        invoiced: (bool) $result["invoiced"],
        invoice_id: $result["invoice_id"],
        invoice_number: (int) $result["invoice_number"],
        id: $result["id"],
    );
}

/**
 * @param array<OrderRow> $order_rows
 */
function update_order( Order $order, array $order_rows, PDO $db ): void {
    $stmt = $db->prepare(
        "UPDATE orders SET
            company = :company,
            comment = :comment,
            person = :person,
            street_address = :street_address,
            postal_code = :postal_code,
            city = :city
        WHERE id = :id"
    );
    $stmt->execute( [
        ":company" => $order->company,
        ":comment" => $order->comment,
        ":person" => $order->person,
        ":street_address" => $order->street_address,
        ":postal_code" => $order->postal_code,
        ":city" => $order->city,
        ":id" => $order->id,
    ] );

    $stmt = $db->prepare( "DELETE FROM order_rows WHERE order_id = :id" );
    $stmt->execute( [
        ":id" => $order->id,
    ] );

    foreach( $order_rows as $row ) {
        $stmt = $db->prepare(
            "INSERT INTO order_rows (
                order_id,
                description,
                quantity,
                unit_price
            ) VALUES (
                :order_id,
                :description,
                :quantity,
                :unit_price
            )"
        );
        $stmt->execute( [
            ":order_id" => $order->id,
            ":description" => $row->description,
            ":quantity" => $row->quantity,
            ":unit_price" => $row->unit_price,
        ] );
    }
}

function delete_order( int $order_id, PDO $db ): void {
    $stmt = $db->prepare( "DELETE FROM orders WHERE id = :id" );
    $stmt->execute( [ ":id" => $order_id ] );
}

function invoice_order( int $order_id, string $invoice_id, int $invoice_number, PDO $db ): void {
    $stmt = $db->prepare( "UPDATE orders SET invoiced = 1, invoice_id = :invoice_id, invoice_number = :invoice_number WHERE id = :id" );
    $stmt->execute( [
        ":invoice_id" => $invoice_id,
        ":invoice_number" => $invoice_number,
        ":id" => $order_id,
    ] );
}

/**
 * @param array<OrderRow> $order_rows
 */
function create_invoice( Order $order, array $order_rows ): ?array {
    $settings = require( "settings.php" );
    $rows = [];

    foreach( $order_rows as $row ) {
        $rows[] = [
            "name" => $row->description,
            "quantity" => $row->quantity,
            "unit_price" => $row->unit_price,
            "vat" => 25.5,
            "price_incl_vat" => false,
        ];
    }

    $ch = curl_init( "https://oma.laskuhari.fi/api/v1/invoices" );

    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, [
        "Content-type: application/json; charset=UTF-8",
        "Authorization: Bearer " . $settings["laskuhari_api_key"],
    ] );
    curl_setopt( $ch, CURLOPT_POST, true );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, json_encode( [
        "billing_address" => [
            "company" => $order->company,
            "person" => $order->person,
            "street_lines" => [ $order->street_address ],
            "postcode" => $order->postal_code,
            "city" => $order->city,
        ],
        "rows" => $rows,
    ] ) );

    $response = curl_exec( $ch );

    if( $response === false ) {
        return null;
    }

    $json = json_decode( $response, true );

    if( ! isset( $json["data"]["id"] ) ) {
        return null;
    }

    return $json["data"];
}


function get_invoice_pdf_url( string $invoice_id ): ?string {
    $settings = require( "settings.php" );

    $ch = curl_init( "https://oma.laskuhari.fi/api/v1/invoices/" . $invoice_id . "/pdf-link" );

    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $settings["laskuhari_api_key"],
    ] );

    $response = curl_exec( $ch );

    if( $response === false ) {
        return null;
    }

    $json = json_decode( $response, true );

    if( ! isset( $json["data"]["url"] ) ) {
        return null;
    }

    return $json["data"]["url"];
}