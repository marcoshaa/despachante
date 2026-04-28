<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $fillable = ['type', 'label', 'price', 'cost', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public static function forType(string $type): ?self
    {
        return static::where('type', $type)->where('active', true)->first();
    }

    public function margin(): int
    {
        return $this->price - $this->cost;
    }

    public function marginPercent(): float
    {
        if ($this->cost === 0) return 0;
        return round(($this->margin() / $this->cost) * 100, 1);
    }

    public function priceFormatted(): string
    {
        return 'R$ ' . number_format($this->price / 100, 2, ',', '.');
    }
}
