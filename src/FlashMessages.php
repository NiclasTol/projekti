<?php
class FlashMessages {
    public static function add( string $message) : void {
        if( ! isset( $_SESSION["messages"] ) || ! is_array( $_SESSION["messages"] ) ) {
            $_SESSION["messages"] = [];
        }

        $_SESSION["messages"][] = $message;
    }

    public static function show(): void {
          if( ! isset( $_SESSION["messages"] ) || ! is_array( $_SESSION["messages"] ) ) {
            $_SESSION["messages"] = [];
        }

        foreach ( $_SESSION["messages"] as $message)  {
            echo '<p class="flash-message">' . htmlspecialchars( $message ) . '</p>';
        }

        $_SESSION["messages"] = [];
        
    }
}