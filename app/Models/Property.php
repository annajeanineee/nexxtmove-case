<?php

namespace App\Models;

use App\Enums\PropertyStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'price_cents',
        'status',
        'description',
        'street',
        'house_number',
        'house_number_addition',
        'postal_code',
        'city',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'price_cents' => 'integer',
        'status' => PropertyStatus::class,
    ];

    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): string => '€ '.number_format($this->price_cents / 100, 2, ',', '.')
        );
    }

    protected function fullAddress(): Attribute
    {
        return Attribute::make(
            get: fn (): string => collect([
                collect([$this->street, $this->house_number, $this->house_number_addition])
                    ->filter()
                    ->implode(' '),
                $this->postal_code,
                $this->city,
            ])
                ->filter()
                ->implode(', ')
        );
    }

    #[Scope]
    protected function search(Builder $query, ?string $search): void
    {
        $query->when(
            $search,
            fn ($q, $searchTerm) => $q->whereAny(['title', 'street'], 'like', "%{$searchTerm}%")
        );
    }

    #[Scope]
    protected function city(Builder $query, ?string $city): void
    {
        $query->when($city, fn ($q, $value) => $q->where('city', $value));
    }

    #[Scope]
    protected function status(Builder $query, ?string $status): void
    {
        $query->when($status, fn ($q, $value) => $q->where('status', $value));
    }

    #[Scope]
    protected function priceRange(Builder $query, ?int $minPrice, ?int $maxPrice): void
    {
        $query->when($minPrice, fn ($q, $min) => $q->where('price_cents', '>=', $min))
            ->when($maxPrice, fn ($q, $max) => $q->where('price_cents', '<=', $max));
    }
}
