<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Is extends Model
{
    use HasFactory;

    protected $table = 'isler';

    protected $fillable = [
        'is_no',
        'musteri_id',
        'musteri_referans_no',
        'sistem_id_no',
        'kayit_tarihi',
        'user_id',
    ];

    public function musteri()
    {
        return $this->belongsTo(Musteri::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function teklifler()
    {
        return $this->hasMany(Teklif::class, 'is_id');
    }

    public function teknikdata()
    {
        return $this->hasMany(TeknikData::class, 'is_id');
    }

    public function files()
    {
        return $this->hasMany(File::class, 'is_id');
    }

    /**
     * Scope for searching work orders
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('is_no', 'like', "%{$search}%")
              ->orWhere('musteri_referans_no', 'like', "%{$search}%")
              ->orWhere('sistem_id_no', 'like', "%{$search}%")
              ->orWhereHas('musteri', function ($subQuery) use ($search) {
                  $subQuery->where('ad', 'like', "%{$search}%");
              });
        });
    }
}