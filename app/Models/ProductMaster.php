<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductMaster extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model
     * Explicitly define the table name in the MySql database.
     * 
     * @var string
     */
    protected $table = 'product_masters';

    /**
     * The attributes that are mass assignable
     * Define which fields are allowed to be filled via mass assignment
     * 
     * @var array <int, string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'unit',
        'description',
        'opening_amount',
        'opening_stock',
        'min_stock',
        'is_active',
    ];

    /**
     * The attributes that should be cast
     * 
     * @var array <string, string>
     */

    protected $casts = [
        'opening_stock' => 'decimal:4',
        'opening_amount' => 'decimal:2',
        'min_stock' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the category that owns the product
     * Many-To-One Relationship (N - 1)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo 
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

}
