<?php
class Request {
    public static function post_string( string $param ): string {
        $value = $_POST[$param] ?? "";

        if( ! is_string( $value ) ) {
            return "";
        }

        return $value;
    }

    public static function get_string( string $name, string $default = "" ): string {
        $value = $_GET[$name] ?? $default;

        if( ! is_string( $value ) ) {
            return $default;
        }

        return $value;
    }

    public static function post_array( string $name ): array {
        $value = $_POST[$name] ?? [];

        if( ! is_array( $value ) ) {
            return [];
        }

        return $value;
    }

    public static function get_int( string $param ): int {
        return intval( $_GET[$param] ?? 0 );
    }

     public static function post_int( string $param ): int {
        return intval( $_POST[$param] ?? 0 );
    }

    public static function get_bool( string $name ): bool {
        $value = $_GET[$name] ?? "";

        if( ! is_string( $value ) ) {
            return false;
        }

        return filter_var( $value, FILTER_VALIDATE_BOOLEAN );
    }
}