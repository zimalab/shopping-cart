<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Vanilo\Contracts\Buyable;
use Vanilo\Product\Models\Product as BaseProduct;

/**
 * @property string $stock_alert_level
 */
class Product extends BaseProduct implements Buyable
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getId(): string|int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return (float) $this->price;
    }

    public function getOriginalPrice(): ?float
    {
        return $this->original_price;
    }

    public function hasAHigherOriginalPrice(): bool
    {
        return false;
    }

    public function addSale(\Carbon\Carbon $date, int|float $units = 1): void
    {
        // Not using
    }

    public function removeSale(int|float $units = 1): void
    {
        // Not using
    }

    public function morphTypeName(): string
    {
        return static::class;
    }

    public function hasImage(): bool
    {
        return $this->imageCount() > 0;
    }

    public function imageCount(): int
    {
        return $this->image ? 1 : 0;
    }

    public function getThumbnailUrl(): ?string
    {
        return $this->image;
    }

    public function getThumbnailUrls(): Collection
    {
        return new Collection([$this->image]);
    }

    public function getImageUrl(string $variant = ''): ?string
    {
        return $this->image;
    }

    public function getImageUrls(string $variant = ''): Collection
    {
        return new Collection([$this->image]);
    }
}
