<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;

class CompanyController extends Controller
{
    public function getCompany(){
      $company = User::where('role', 'companies')->get();        
        
      return view('list-company', ['data' => $company]);      }

      
      public function ajouterCompany(Request $req){
        $company =new User; 


        $company->profilePicture="userImage/avatar.jpg";
        $company->CompanyLogo="userImage/avatar.jpg";
        $company->CoverPhoto="userImage/logosup.jpg";

        $company->JobTitle =$req->JobTitle;
        $company->Departement =$req->Departement;
        $company->CompanyName =$req->CompanyName;
        $company->Phone=$req->Phone;
        $company->URLCompany=$req->URLCompany;
        $company->email=$req->Mail;
        $company->Address=$req->Address;
        $company->password=$req->Password;
        $company->Color=$req->Color;
        $company->police=$req->police;
        $company->FacebookLink=$req->FacebookLink;
        $company->InstagramLink=$req->InstagramLink;
        $company->YoutubeLink=$req->YoutubeLink;
        $company->XLink=$req->XLink;
        $company->SkypeLink=$req->SkypeLink;
        $company->SnapchatLink=$req->SnapchatLink;
        $company->TikTokLink=$req->TikTokLink;
        $company->YelpLink=$req->YelpLink;
        $company->twitchLink=$req->TwitchLink;
        $company->DiscordLink=$req->DiscordLink;
        $company->TelegramLink=$req->TelegramLink;
        $company->LinkedInLink=$req->LinkedInLink;
        $company->GithubLink=$req->GithubLink;
        $company->GitlabLink=$req->GitlabLink;
        $company->role="companies";

        $company->save();
        return redirect('/list-company')->with('success', 'Add successfully.');      }  
      
      public function deleteCompany($id){
        $company = User::find($id);
        $company->delete();
      
        return redirect('/list-company')->with('error', 'deleted successfully.');
      }

      public function updateCompany(Request $req){
        $company = User::find($req->id);
    
        // Vérifier si $company est null avant d'accéder à ses propriétés
        if($company) {
            $company->ProfilePicture =$req->ProfilePicture;
            $company->CompanyLogo =$req->CompanyLogo;
            $company->CoverPhoto =$req->CoverPhoto;
            $company->JobTitle =$req->JobTitle;
            $company->Departement =$req->Departement;
            $company->CompanyName =$req->CompanyName;
            $company->Phone=$req->Phone;
            $company->URLCompany=$req->URLCompany;
            $company->Mail=$req->Mail;
            $company->Address=$req->Address;
            $company->password=$req->password;
            $company->Color=$req->Color;
            $company->police=$req->police;
            $company->FacebookLink=$req->FacebookLink;
            $company->InstagramLink=$req->InstagramLink;
    
            // Enregistrer les modifications uniquement si $company n'est pas nul
            $company->save();
        }
    
        return redirect('/list-company')->with('success', 'update successfully.');
    }
    
  
  
      
      public function getCompanyId($id){
        $company = User::find($id);
        return view('modifier-company',['data'=>$company]);
  
      }

      public function GetCardId($id){
        $company= User::find($id);
        return view('/carte',['data'=>$company]);
      }
}

