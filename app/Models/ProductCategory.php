<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use HasFactory, SoftDeletes;
    /**
     * The table associated with the model
     * Explicitly define the table name in the MySql database.
     * 
     * @var string
     */
    protected $table = 'product_categories';

    /**
     * The attributes that are mass assignable
     * Define which fields are allowed to be filled via mass assignment
     * 
     * @var array
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    /**
     * The attributes that should be cast
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all of the products for the category
     * One-To-Many Relationship [1 - N]
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(ProductMaster::class, 'category_id');
    }
}
