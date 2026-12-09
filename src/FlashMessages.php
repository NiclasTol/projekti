<?php
class FlashMessages {
    public static function success( string $message ): void {
        if( ! isset( $_SESSION["success"] ) || ! is_array( $_SESSION["success"] ) ) {
            $_SESSION["success"] = [];
        }

        $_SESSION["success"][] = $message;
    }

    public static function error( string $message ): void {
        if( ! isset( $_SESSION["error"] ) || ! is_array( $_SESSION["error"] ) ) {
            $_SESSION["error"] = [];
        }

        $_SESSION["error"][] = $message;
    }


    public static function show(): void {
        foreach( ["error", "success"] as $type ) {  
            if( ! isset( $_SESSION[$type] ) || ! is_array( $_SESSION[$type] ) ) {
                $_SESSION[$type] = [];
            }

            foreach( $_SESSION[$type] as $message ) {

                echo '<p class="flash-message flash-' . $type . '">' . htmlspecialchars( $message ) . '</p>';
            }

            $_SESSION[$type] = [];
            
        } 
    }
}