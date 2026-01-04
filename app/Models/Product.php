<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use CrudTrait;
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'image',
        'is_active',
        'material',
        'description',
    ];

    /**
     * MUTATOR IMAGE (INI WAJIB)
     */
    public function setImageAttribute($value)
    {
        if ($value instanceof \Illuminate\Http\UploadedFile) {

            // nama file unik
            $filename = time().'_'.$value->getClientOriginalName();

            // simpan ke storage/app/public/products
            $path = $value->storeAs('products', $filename, 'public');

            // simpan ke DB (TANPA storage/)
            $this->attributes['image'] = $path;
        }
    }
}
