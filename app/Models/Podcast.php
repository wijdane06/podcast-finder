<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Podcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'host_id',
        'title',
        'description',
        'category',
    ];

    public function host()
    {
        return $this->belongsTo(Host::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}