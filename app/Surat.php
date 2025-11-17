<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surat extends Model
{
    use LogsActivity;
    use SoftDeletes;

    protected $fillable = ['nomor_surat','dari','kepada','perihal','lampiran','tanggal_surat','tanggal_diterima','file','uraian','tembusan','tipe','jangkauan','visibility','jenis_id','sifat_id','status_id','user_id'];
    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function jenis()
    {
        return $this->belongsTo('App\Jenis');
    }
    public function status()
    {
        return $this->belongsTo('App\Status');
    }
    public function sifat()
    {
        return $this->belongsTo('App\Sifat');
    }
    public function korelasi()
    {
        return $this->hasMany('App\Korelasi');
    }
    public function disposisi()
    {
        return $this->hasMany('App\Disposisi');
    }
    public function getTanggalSuratAtAttribute($value)
    {
        return date("d-m-Y", strtotime($value));
    }
    public function getDeletedAtAttribute($value)
    {
        return date("Y-m-d H:i:s", strtotime($value));
    }
    public function getFileAttribute($value)
    {
        return 'storage/'.$value;
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('surat')->logFillable('true');

    }
}
