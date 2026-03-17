<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $keyType = 'string'; // tipe primary key string
    public $incrementing = false; // bukan auto increment

    protected $fillable = [
        'nama', 'email', 'no_hp', 'alamat'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                // ambil ID terakhir, misal KSR-003
                $last = self::latest('id')->first();
                $number = $last ? intval(substr($last->id, 4)) + 1 : 1;
                $model->id = 'KSR-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}