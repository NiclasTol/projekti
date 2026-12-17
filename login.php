<?php
$username = "";

if( $_SERVER["REQUEST_METHOD"] === "POST" ) {
    $username = trim( Request::post_string( "username" ) );
    $password = Request::post_string( "password" );

    if( strlen( $username ) === 0 ) {
        FlashMessages::error( "Käyttäjätunnus puuttuu" );
    } elseif( strlen( $password ) === 0 ) {
        FlashMessages::error( "Salasana puuttuu" );
    } else {
        $user_id = authenticate_user( $username, $password, $db );

        if( ! $user_id ) {
            FlashMessages::error( "Käyttäjätunnus tai salasana väärin" );
        } else {
            session_regenerate_id();

            $_SESSION["user_id"] = $user_id;
            $_SESSION["token"] = bin2hex( random_bytes( 32 ) );

            header( "Location: /" );
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="fi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kirjaudu sisään – Tilausjärjestelmä</title>
        <style>
            :root {
                --nav: #14233d;
                --blue: #2563eb;
                --ink: #17243a;
                --muted: #64748b;
                --line: #e2e8f0;
                --bg: #f4f6fa;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                min-height: 100dvh;
                display: grid;
                place-items: center;
                padding: 24px;
                background: var(--bg);
                color: var(--ink);
                font: 15px/1.5 system-ui, sans-serif;
            }

            .login-card {
                width: 100%;
                max-width: 440px;
                background: white;
                border: 1px solid var(--line);
                border-radius: 14px;
                overflow: hidden;
                box-shadow: 0 8px 32px #14233d0d;
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 24px 32px;
                background: var(--nav);
                color: white;
                font-size: 17px;
                font-weight: 750;
            }

            .logo {
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                border-radius: 11px;
                background: var(--blue);
                font-size: 23px;
            }

            .content {
                padding: 32px;
            }

            h1 {
                margin: 0;
                font-size: 28px;
                letter-spacing: -1px;
                line-height: 1.25;
            }

            .intro {
                margin: 8px 0 28px;
                color: var(--muted);
            }

            form {
                display: grid;
                gap: 20px;
            }

            .field {
                display: grid;
                gap: 8px;
            }

            label {
                font-weight: 600;
            }

            input,
            button {
                width: 100%;
                min-height: 46px;
                font: inherit;
                border-radius: 8px;
            }

            input {
                padding: 10px 12px;
                border: 1px solid #cbd5e1;
                background: white;
                color: var(--ink);
                font-size: 16px;
            }

            button {
                margin-top: 4px;
                padding: 12px 16px;
                border: 0;
                background: var(--blue);
                color: white;
                font-weight: 600;
                cursor: pointer;
            }

            button:hover {
                filter: brightness(.94);
            }

            input:focus-visible,
            button:focus-visible {
                outline: 3px solid #93c5fd;
                outline-offset: 2px;
            }

            .flash-message {
                padding: 12px 16px;
                margin-bottom: 20px;
                border-radius: 8px;
            }

            .flash-error {
                color: #be123c;
                background-color: #fff1f2;
                border: 1px solid #fecdd3;
            }

            .flash-success {
                color: #15803d;
                background-color: #f0fdf4;
                border: 1px solid #bbf7d0;
            }

            @media (max-width: 480px) {
                body {
                    padding: 16px;
                }

                .brand,
                .content {
                    padding: 24px;
                }
            }
        </style>
    </head>
    <body>
        <main class="login-card" aria-labelledby="login-title">
            <header class="brand">
                <span class="logo" aria-hidden="true">▤</span>
                <span>Tilausjärjestelmä</span>
            </header>

            <div class="content">
                <h1 id="login-title">Kirjaudu sisään</h1>
                <p class="intro">Kirjaudu sisään jatkaaksesi.</p>

                <?php FlashMessages::show(); ?>

                <form action="/" method="post">
                    <div class="field">
                        <label for="username">Käyttäjätunnus</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?php echo htmlspecialchars( $username ); ?>"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            autofocus
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="password">Salasana</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit">Kirjaudu</button>
                </form>
            </div>
        </main>
    </body>
</html>