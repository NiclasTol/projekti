<?php
class Order {
    public function __construct(
        public string $company,
        public string $comment,
        public string $person = "",
        public string $street_address = "",
        public string $postal_code = "",
        public string $city = "",
        public ?int $id = null,
    ) {}
}