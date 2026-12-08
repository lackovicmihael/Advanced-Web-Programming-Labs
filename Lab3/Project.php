// Replace app/Models/Project.php with this file.

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'naziv', 'opis', 'cijena', 'obavljeni_poslovi',
        'datum_pocetka', 'datum_zavrsetka',
    ];

    protected $casts = [
        'datum_pocetka' => 'date',
        'datum_zavrsetka' => 'date',
    ];

    // Voditelj projekta (jedan korisnik)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Članovi tima (više korisnika)
    public function members()
    {
        return $this->belongsToMany(User::class);
    }
}