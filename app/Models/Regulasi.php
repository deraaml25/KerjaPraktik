<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regulasi extends Model
{
    protected $fillable = [
        'no_regulasi',
        'judul',
        'deskripsi',
        'tipe',
        'file_path',
        'file_catatan_dinas',
        'file_pdf',
        'status',
        'desa_id',
        'catatan_revisi',
        'tgl_diajukan',
        'tgl_disahkan',
    ];

    protected $casts = [
        'tgl_diajukan' => 'date',
        'tgl_disahkan' => 'date',
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    public function getTipeLabelAttribute()
    {
        return match ($this->tipe) {
            'sk_kades' => 'SK Kades',
            'perkades' => 'Perkades',
            'perdes' => 'Perdes',
            default => ucfirst(str_replace('_', ' ', $this->tipe)),
        };
    }
}
