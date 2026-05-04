<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Lapangan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'tb_lapangan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'type',
        'price_per_hour',
        'status',
        'description',
        'image_url'
    ];

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class, 'lapangan_id', 'id');
    }


    // Format price
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_hour, 0, ',', '.');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }
}
