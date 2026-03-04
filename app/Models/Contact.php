<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = ['fname', 'lname', 'email', 'message', 'status', 'cat_id'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }
}
