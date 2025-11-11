<?php

namespace App;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;
class Claim extends Model
{
    protected $primaryKey = 'slug';
    public $incrementing = false;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'invoice_date' => 'date',
    ];

    protected $fillable = [
        'user_id',
        'raiser_id',
        'provider_id',
        'Invoice',
        'Amount',
        'serviceType',
        'providerType',
        'attachment',
        'invoice_date',
        'slug',
        'claimraisedby',
        'batchno',
        'file_uploaded',
        'encounter',
        'status',
    ];
    public function users()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

}
