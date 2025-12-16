<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MtrModel extends Model
{
    protected $table = 'mtr_model';
    protected $fillable = ['nama_model', 'cc'];

    public function kendaraan()
    {
        return $this->hasMany(MtrKendaraan::class, 'model_id');
    }
}
