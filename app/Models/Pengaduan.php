<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'status',
        'foto',
        'tanggapan',
        'ditanggapi_oleh',
        'tgl_tanggapan',
    ];

    protected $casts = [
        'tgl_tanggapan' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penanggapi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditanggapi_oleh');
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(function () {
            return $this->foto ? asset('uploads/'.$this->foto) : null;
        });
    }
}
