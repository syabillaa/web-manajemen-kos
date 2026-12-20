<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $guarded = [];

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->foto) {
                return null;
            }

            return str_starts_with($this->foto, 'images/')
                ? asset($this->foto)
                : asset('storage/'.$this->foto);
        });
    }
}
