<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AmbassadorController extends Controller
{
  public function getAmbassador()
  {
    $ambassador = User::where('role', 'ambassadors')->get();

    return view('list-ambassador', ['data' => $ambassador]);
  }

  public function ajouterAmbassador(Request $req)
  {
    $ambassador= new user;
    
    $ambassador->profilePicture="avatar.jpg";
    $ambassador->CompanyLogo="avatar.jpg";
    $ambassador->CoverPhoto="logosup.jpg";


    $ambassador->CompanyName = $req->CompanyName;
    $ambassador->name = $req->name;
    $ambassador->email = $req->email;
    $ambassador->Address = $req->Address;
    $ambassador->phone = $req->phone;
    $ambassador->password = $req->password;
    $ambassador->Color = $req->Color;
    $ambassador->police = $req->police;
    $ambassador->FacebookLink = $req->FacebookLink;
    $ambassador->InstagramLink = $req->InstagramLink;
    $ambassador->XLink = $req->XLink;
    $ambassador->SkypeLink = $req->SkypeLink;
    $ambassador->YelpLink = $req->YelpLink;
    $ambassador->twitchLink = $req->TwitchLink;
    $ambassador->DiscordLink = $req->DiscordLink;
    $ambassador->TelegramLink = $req->TelegramLink;
    $ambassador->LinkedInLink = $req->LinkedInLink;
    $ambassador->GithubLink = $req->GithubLink;
    $ambassador->GitlabLink = $req->GitlabLink;
    if ($ambassador->save()) {
      return redirect('/list-ambassador')->with('success', 'Add successfully.');
    } else {
      return redirect('/list-ambassador')->with('error', 'Failed to add ambassador.');
    }
  }
  public function deleteAmbassador($id)
  {
    $ambassador = User::find($id);
    $ambassador->delete();
    return redirect('/list-ambassador')->with('success', 'Deleted successfully.');
  }

  public function updateAmbassador(Request $req)
  {
    $ambassador = User::find($req->id);
    $ambassador->ProfilePicture = $req->ProfilePicture;
    $ambassador->CompanyLogo = $req->CompanyLogo;
    $ambassador->CoverPhoto = $req->CoverPhoto;
    $ambassador->CompanyName = $req->CompanyName;
    $ambassador->name = $req->name;
    $ambassador->email = $req->email;
    $ambassador->Address = $req->Address;
    $ambassador->password = $req->password;
    $ambassador->Color = $req->Color;
    $ambassador->police = $req->police;
    $ambassador->FacebookLink = $req->FacebookLink;
    $ambassador->InstagramLink = $req->InstagramLink;
    $ambassador->XLink = $req->XLink;
    $ambassador->SkypeLink = $req->SkypeLink;
    $ambassador->YelpLink = $req->YelpLink;
    $ambassador->twitchLink = $req->TwitchLink;
    $ambassador->DiscordLink = $req->DiscordLink;
    $ambassador->TelegramLink = $req->TelegramLink;
    $ambassador->LinkedInLink = $req->LinkedInLink;
    $ambassador->GithubLink = $req->GithubLink;
    $ambassador->GitlabLink = $req->GitlabLink;


    if ($ambassador->save()) {
      session()->flash('success', 'Add successfully.');
      // Ajout de code de débogage pour vérifier si le message est défini
      dd(session('success')); // Vérifie si le message est correctement défini dans la session
      return redirect('/list-ambassador');
    } else {
      return redirect('/list-ambassador')->with('error', 'Failed to add ambassador.');
    }
  }
  public function GetCardId($id)
  {
    $ambassador = User::find($id);
    return view('/carte', ['data' => $ambassador]);
  }
}
