<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'address',
        'start_date',
        'end_date',
        'budget',
        'status',
    ];

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
    public function paymentSchedules()
    {
        return $this->hasMany(PaymentSchedule::class);
    }
    public function clientPayments()
    {
        return $this->hasMany(ClientPayment::class);
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('site_photos')
             ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
             ->withResponsiveImages()   // optional
             ->registerMediaConversions(function () {
                 $this->addMediaConversion('thumb')
                      ->width(150)
                      ->height(150)
                      ->nonQueued();
             });
    }
}