<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'no_telp',
        'status_aktif'
    ];

    public function peminjaman()
    {
        return $this->hasMany(peminjaman::class, 'id_anggota');
    }
}
