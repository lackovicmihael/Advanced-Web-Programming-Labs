// Add to app/Models/User.php, leave rest as is.

// Projekti u kojima je korisnik voditelj
public function projects()
{
    return $this->hasMany(Project::class);
}

// Projekti u kojima je korisnik član tima
public function memberProjects()
{
    return $this->belongsToMany(Project::class);
}