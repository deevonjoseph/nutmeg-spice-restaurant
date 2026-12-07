<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A single dish or drink that appears on the menu.
 */
#[Fillable(['category_id', 'name', 'description', 'price', 'image', 'is_available', 'position'])]
class MenuItem extends Model
{
    /** @use HasFactory<\Database\Factories\MenuItemFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * price is stored as a decimal in MySQL so it never suffers from binary
     * rounding, and is presented as a float for formatting. is_available is a
     * tinyint(1) in the database, so it is cast to a real boolean.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    /**
     * The menu section this dish belongs to.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Format the price the way it is printed on the menu, in EC dollars.
     *
     * Whole prices print without cents (EC$28) and anything with cents keeps
     * them (EC$19.50), so a dish never appears to cost more than it does.
     */
    public function formattedPrice(): string
    {
        $price = (float) $this->price;

        return 'EC$'.number_format($price, fmod($price, 1.0) === 0.0 ? 0 : 2);
    }
}
