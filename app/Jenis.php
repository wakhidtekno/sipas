<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jenis extends Model
{
    use LogsActivity;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'kode', 'nama', 'keterangan',
    ];

    public function surat()
    {
        return $this->hasMany('App\Surat');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('jenis surat')->logFillable('true')->logOnlyDirty('true');

    }
}
