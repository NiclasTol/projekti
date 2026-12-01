<?php

class OrderRow {
    public function __construct(
        public string $description,
        public float $quantity,
        public float $unit_price,
        public ?int $id = null,
        public ?int $order_id = null,
    ) {}
}