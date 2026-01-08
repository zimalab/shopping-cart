<?php

namespace App\Enums;

enum StockAlertLevel: string
{
    case LOW = 'low';
    case CRITICAL = 'critical';
    case EMPTY = 'empty';

    public static function fromStock(int $stock): ?self
    {
        return match (true) {
            $stock === 0 => self::EMPTY,
            $stock <= 5  => self::CRITICAL,
            $stock <= 10 => self::LOW,
            default      => null,
        };
    }

    public function threshold(): int
    {
        return match ($this) {
            self::EMPTY    => 0,
            self::CRITICAL => 5,
            self::LOW      => 10,
        };
    }

    public function subject(): string
    {
        return match ($this) {
            self::LOW      => 'Low stock warning',
            self::CRITICAL => 'Critical stock level',
            self::EMPTY    => 'Product out of stock',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::LOW =>
            "Stock has dropped to {$this->threshold()} items or less.",

            self::CRITICAL =>
            "Stock has dropped to {$this->threshold()} items or less. Immediate restock recommended.",

            self::EMPTY =>
            "Product is completely out of stock.",
        };
    }
}
