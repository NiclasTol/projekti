<?php
require_once( __DIR__ . "/../autoload.php" );
require_once( __DIR__ . "/../db_connect.php" );
require_once( __DIR__ . "/../functions.php" );

session_start();

if( empty( $_SESSION["user_id"] ) ) {
    require( "../login.php" );
    exit;
}

if( Request::post_int( "logout" ) === 1 ) {
    if( ! CSRF::verify_token() ) {
        FlashMessages::error( "Virheellinen tunniste" );
    } else {
        unset( $_SESSION["user_id"] );
        session_regenerate_id( true );
    }

    header( "Location: /" );
    exit;
}

$page = Request::get_string( "page", "orders" );
$page = preg_replace( "/[^a-z0-9_]/", "", $page );
$page_file = __DIR__ . "/../pages/" . $page . ".php";

$current_user = get_user( get_current_user_id(), $db );
$username = $current_user ? $current_user->username : "";
$initial = mb_strtoupper( mb_substr( $username, 0, 1 ) );

$users_active = str_contains( $page, "user" );
$section = $users_active ? "Käyttäjät" : "Tilaukset";
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tilausjärjestelmä</title>
    <link rel="stylesheet" href="/assets/css/style.css" type="text/css" />
</head>
<body>
    <div class="shell">
        <aside>
            <div class="brand"><span class="logo">▤</span>Tilausjärjestelmä</div>
            <nav>
                <small>HALLINTA</small>
                <a href="/index.php?page=orders" class="<?php echo $users_active ? "" : "active"; ?>"><svg viewBox="0 0 24 24"><rect height="16" rx="2" width="16" x="4" y="4"></rect><path d="M8 9h8M8 13h8M8 17h5"></path></svg>Tilaukset</a>
                <a href="/index.php?page=users" class="<?php echo $users_active ? "active" : ""; ?>"><svg viewBox="0 0 24 24"><circle cx="10" cy="8" r="3"></circle><path d="M3 20v-2a7 7 0 0 1 14 0v2M17 5a3 3 0 0 1 0 6M21 20v-2a6 6 0 0 0-3-5"></path></svg>Käyttäjät</a>
            </nav>
            <div class="account">
                <form method="post">
                    <input type="hidden" name="logout" value="1" />
                    <?php echo CSRF::hidden_field(); ?>
                    <button class="logout" onclick="return confirm('Haluatko varmasti kirjautua ulos?')">↪ Kirjaudu ulos</button>
                </form>
            </div>
        </aside>
        <div>
            <header>
                <span>Hallinta / <strong><?php echo $section; ?></strong></span>
                <a class="avatar" href="/index.php?page=edit_user&id=<?php echo intval( get_current_user_id() ); ?>" title="Muokkaa omia tietoja"><?php echo htmlspecialchars( $initial ); ?></a>
            </header>
            <main>
                <?php
                FlashMessages::show();

                if( ! file_exists( $page_file ) ) {
                    echo "Sivua ei löydy!";
                } else {
                    require_once( $page_file );
                }
                ?>
            </main>
        </div>
    </div>
</body>
</html>