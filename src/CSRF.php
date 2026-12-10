<?php
class CSRF {
    public static function hidden_field(): string {
        $token = $_SESSION["token"] ?? "";

        return '<input type="hidden" name="token" value="' . htmlspecialchars( $token ) . '" />';
    }

    public static function verify_token(): bool {
        $session_token = $_SESSION["token"] ?? "";

        if( $session_token === "" ) {
            return false;
        }

        return Request::post_string( "token" ) === $session_token;
    }
}