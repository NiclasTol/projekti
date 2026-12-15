<?php
class Order {
    public function __construct(
        public string $company,
        public string $comment,
        public string $person = "",
        public string $street_address = "",
        public string $postal_code = "",
        public string $city = "",
        public int $user_id = 0,
        public bool $invoiced = false,
        public string $invoice_id = "",
        public int $invoice_number = 0,
        public ?int $id = null,
    ) {}
}