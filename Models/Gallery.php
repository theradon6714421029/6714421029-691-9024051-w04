<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model {
    protected $table = 'gallery';
    protected $fillable = ['name'];

    public function images() {
        return $this->hasMany(GalleryImage::class, 'gallery_id');
    }
}
