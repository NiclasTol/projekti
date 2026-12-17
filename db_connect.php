<?php
$settings = require( "settings.php" );

$db = new PDO(
    dsn: "mysql:dbname=" . $settings["dbname"],
    username: $settings["username"],
    password: $settings["password"],
);