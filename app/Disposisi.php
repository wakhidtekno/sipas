<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disposisi extends Model
{
    use LogsActivity;
    protected $fillable = ['dari','kepada','tanggal','isi','catatan','surat_id'];

    public function surat()
    {
        return $this->hasMany('App\Surat');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('Disposisi')->logFillable('true');

    }

}
