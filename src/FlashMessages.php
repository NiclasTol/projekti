<?php
class FlashMessages {
    public static function add( string $message, string $type = "error" ): void {
        if( ! isset( $_SESSION["messages"] ) || ! is_array( $_SESSION["messages"] ) ) {
            $_SESSION["messages"] = [];
        }

        if( $type !== "success" ) {
            $type = "error";
        }

        $_SESSION["messages"][] = [
            "message" => $message,
            "type" => $type,
        ];
    }

    public static function show(): void {
        if( ! isset( $_SESSION["messages"] ) || ! is_array( $_SESSION["messages"] ) ) {
            $_SESSION["messages"] = [];
        }

        foreach( $_SESSION["messages"] as $message ) {
            if( ! is_array( $message ) ) {
                $message = [
                    "message" => (string) $message,
                    "type" => "error",
                ];
            }

            echo '<p class="flash-message flash-' . $message["type"] . '">' . htmlspecialchars( $message["message"] ) . '</p>';
        }

        $_SESSION["messages"] = [];
    }
}