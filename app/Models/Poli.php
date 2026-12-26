<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $fillable = ['nama', 'kode', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];
    public function antreans() { return $this->hasMany(Antrean::class); }
}
