<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'title',
        'bio',
        'phone',
        'email',
        'address',
        'date_of_birth',
        'photo_path',
        'cv_path',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'github_url',
        'instagram_url',
        'youtube_url',
        'footer_text',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Relación: Un perfil pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor: nombre completo concatenado.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Accessor: fecha de nacimiento formateada en español.
     * Ejemplo: 26 Dic, 1996
     */
    public function getFormattedBirthDateAttribute(): string
    {
        if (!$this->date_of_birth) {
            return '';
        }

        $meses = [
            1  => 'Ene', 2  => 'Feb', 3  => 'Mar',
            4  => 'Abr', 5  => 'May', 6  => 'Jun',
            7  => 'Jul', 8  => 'Ago', 9  => 'Sep',
            10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];

        return $this->date_of_birth->day . ' ' .
               $meses[$this->date_of_birth->month] . ', ' .
               $this->date_of_birth->year;
    }

    /**
     * Accessor: URL pública de la foto de perfil.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }
        return asset('images/LOGO.png');
    }

    /**
     * Accessor: URL pública del CV.
     */
    public function getCvUrlAttribute(): ?string
    {
        if ($this->cv_path) {
            return asset('storage/' . $this->cv_path);
        }
        return null;
    }
}
