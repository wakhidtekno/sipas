<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Korelasi extends Model
{
    use LogsActivity;

    protected $fillable = [
        'surat_id', 'surat_korelasi_id',
    ];

    public function surat()
    {
        return $this->belongsTo('App\Surat');
    }
    public function surat_korelasi()
    {
        return $this->belongsTo('App\Surat');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('korelasi')->logFillable('true');

    }
}
