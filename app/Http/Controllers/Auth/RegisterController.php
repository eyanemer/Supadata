<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ambassador;
use App\Models\Team;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),'role'=>"admins"
            
        ]); 
  
    }
    public function addAmbassador(Request $req)
    {
        $user = new User();
        $user->name = $req->name;
        $user->email = $req->email;
        $user->photo = $req->photo;
        $user->password = Hash::make($req->password);
        $user->CompanyName = $req->CompanyName ?? null; 
        $user->CoverPhoto = $req->CoverPhoto ?? null; 
        $user->CompanyLogo = $req->CompanyLogo ?? null; 
        $user->Departement = $req->Departement ?? null; 
        $user->URLCompany = $req->URLCompany ?? null; 
        $user->Address = $req->Address ?? null; 
        $user->JobTitle = $req->JobTitle ?? null; 
        $user->Phone = $req->Phone ?? null; 
        $user->Color = $req->Color ?? null; 
        $user->police = $req->police ?? null; 
        $user->FacebookLink = $req->FacebookLink ?? null; 
        $user->InstagramLink = $req->InstagramLink ?? null; 
        $user->YoutubeLink = $req->YoutubeLink ?? null; 
        $user->SnapchatLink = $req->SnapchatLink ?? null; 
        $user->TikTokLink = $req->TikTokLink ?? null; 
        $user->XLink = $req->XLink ?? null; 
        $user->LinkedInLink = $req->LinkedInLink ?? null; 
        $user->SkypeLink = $req->SkypeLink ?? null; 
        $user->DiscordLink = $req->DiscordLink ?? null; 
        $user->TelegramLink = $req->TelegramLink ?? null; 
        $user->TwitchLink = $req->TwitchLink ?? null; 
        $user->YelpLink = $req->YelpLink ?? null; 
        $user->GithubLink = $req->GithubLink ?? null; 
        $user->GitlabLink = $req->GitlabLink ?? null; 
    
        if (empty($req->role)) {
            $user->role = $req->role;
        }
    
        $user->save();
    
        return redirect('/login');
    }
       
    public function addCompany(Request $req)
    {
        $user = new User();
        $user->name = $req->name;
        $user->email = $req->email;
        $user->photo = $req->photo;
        $user->password = Hash::make($req->password);
        $user->CompanyName = $req->CompanyName ?? null; 
        $user->CoverPhoto = $req->CoverPhoto ?? null; 
        $user->CompanyLogo = $req->CompanyLogo ?? null; 
        $user->Departement = $req->Departement ?? null; 
        $user->URLCompany = $req->URLCompany ?? null; 
        $user->Address = $req->Address ?? null; 
        $user->JobTitle = $req->JobTitle ?? null; 
        $user->Phone = $req->Phone ?? null; 
        $user->Color = $req->Color ?? null; 
        $user->police = $req->police ?? null; 
        $user->FacebookLink = $req->FacebookLink ?? null; 
        $user->InstagramLink = $req->InstagramLink ?? null; 
        $user->YoutubeLink = $req->YoutubeLink ?? null; 
        $user->SnapchatLink = $req->SnapchatLink ?? null; 
        $user->TikTokLink = $req->TikTokLink ?? null; 
        $user->XLink = $req->XLink ?? null; 
        $user->LinkedInLink = $req->LinkedInLink ?? null; 
        $user->SkypeLink = $req->SkypeLink ?? null; 
        $user->DiscordLink = $req->DiscordLink ?? null; 
        $user->TelegramLink = $req->TelegramLink ?? null; 
        $user->TwitchLink = $req->TwitchLink ?? null; 
        $user->YelpLink = $req->YelpLink ?? null; 
        $user->GithubLink = $req->GithubLink ?? null; 
        $user->GitlabLink = $req->GitlabLink ?? null; 
    
        if (!empty($req->role)) {
            $user->role = $req->role;
        }
    
        $user->save();
    
        return redirect('/login');
    }
       
        public function addTeam(Request $req)
{
    $user = new User();
    $user->name = $req->name;
    $user->email = $req->email;
    $user->photo = $req->photo;
    $user->password = Hash::make($req->password);
    $user->CompanyName = $req->CompanyName ?? null; 
    $user->CoverPhoto = $req->CoverPhoto ?? null; 
    $user->CompanyLogo = $req->CompanyLogo ?? null; 
    $user->Departement = $req->Departement ?? null; 
    $user->URLCompany = $req->URLCompany ?? null; 
    $user->Address = $req->Address ?? null; 
    $user->JobTitle = $req->JobTitle ?? null; 
    $user->Phone = $req->Phone ?? null; 
    $user->Color = $req->Color ?? null; 
    $user->police = $req->police ?? null; 
    $user->FacebookLink = $req->FacebookLink ?? null; 
    $user->InstagramLink = $req->InstagramLink ?? null; 
    $user->YoutubeLink = $req->YoutubeLink ?? null; 
    $user->SnapchatLink = $req->SnapchatLink ?? null; 
    $user->TikTokLink = $req->TikTokLink ?? null; 
    $user->XLink = $req->XLink ?? null; 
    $user->LinkedInLink = $req->LinkedInLink ?? null; 
    $user->SkypeLink = $req->SkypeLink ?? null; 
    $user->DiscordLink = $req->DiscordLink ?? null; 
    $user->TelegramLink = $req->TelegramLink ?? null; 
    $user->TwitchLink = $req->TwitchLink ?? null; 
    $user->YelpLink = $req->YelpLink ?? null; 
    $user->GithubLink = $req->GithubLink ?? null; 
    $user->GitlabLink = $req->GitlabLink ?? null; 

    if (!empty($req->role)) {
        $user->role = $req->role;
    }

    $user->save();

    return redirect('/login');
}
           
            
}