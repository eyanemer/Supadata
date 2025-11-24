<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambassador extends Model
{
    use HasFactory;

    protected $fillable = [
        'ProfilePicture',
        'CompanyLogo',
        'CoverPhoto',
        'JobTitle',
        'Departement',
        'CompanyName',
        'Phone',
        'URLCompany',
        'Mail',
        'Address',
        'Password',
        'Color',
        'police',
        'FacebookLink',
        'InstagramLink',
        'YoutubeLink',
        'SnapchatLink',
        'TikTokLink',
        'XLink',
        'LinkedInLink',
        'SkypeLink',
        'DiscordLink',
        'TelegramLink',
        'TwitchLink',
        'YelpLink',
        'GithubLink',
        'GitlabLink',
    ];

    // Définir les relations avec d'autres modèles ici
}
