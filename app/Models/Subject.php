<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use \TomatoPHP\FilamentLanguageSwitcher\Traits\InteractsWithLanguages;

class Subject extends Model
{
    use HasFactory, Notifiable, HasRoles, InteractsWithLanguages;

    protected $fillable = [
        'name',
        'description',
        'status',
    ];
}
