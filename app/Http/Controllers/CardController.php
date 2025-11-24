<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Card;

class CardController extends Controller
{
    public function getCard(){
        $card = Card::all();
        
        return view('list-card',['data'=>$card]);
      }
      public function ajouterCard(Request $req){
        $card =new Card; 
        $card->ProfilePicture =$req->ProfilePicture;
        $card->CompanyLogo =$req->CompanyLogo;
        $card->CoverPhoto =$req->CoverPhoto;
        $card->JobTitle =$req->JobTitle;
        $card->Departement =$req->Departement;
        $card->CompanyName =$req->CompanyName;
        $card->Phone=$req->Phone;
        $card->URLCompany=$req->URLCompany;
        $card->Mail=$req->Mail;
        $card->Address=$req->Address;
        $card->password=$req->password;
        $card->Color=$req->Color;
        $card->police=$req->police;
        $card->FBLink=$req->FBLink;
        $card->InstagramLink=$req->InstagramLink;
        $card->XLink=$req->XLink;
        $card->LinkedInLink=$req->LinkedInLink;
        $card->GithubLink=$req->GithubLink;
        $card->GitlabLink=$req->GitlabLink;
        $card->save();
        return redirect('/list-card');
      }  
      public function deleteCard($id){
        $card = Card::find($id);
        $card->delete();
        return redirect('/list-card');
      }
      public function updateCard(Request $req){
        $card =new Card; 
        $card->ProfilePicture =$req->ProfilePicture;
        $card->CompanyLogo =$req->CompanyLogo;
        $card->CoverPhoto =$req->CoverPhoto;
        $card->JobTitle =$req->JobTitle;
        $card->Departement =$req->Departement;
        $card->CompanyName =$req->CompanyName;
        $card->Phone=$req->Phone;
        $card->URLCompany=$req->URLCompany;
        $card->Mail=$req->Mail;
        $card->Address=$req->Address;
        $card->password=$req->password;
        $card->Color=$req->Color;
        $card->police=$req->police;
        $card->FBLink=$req->FBLink;
        $card->InstagramLink=$req->InstagramLink;
        $card->XLink=$req->XLink;
        $card->LinkedInLink=$req->LinkedInLink;
        $card->GithubLink=$req->GithubLink;
        $card->GitlabLink=$req->GitlabLink;
        $card->save();
        return redirect('/list-card');
      }
      public function getCardId($id){
        $card = Card::find($id);
        return view('modifier-card',['data'=>$card]);
  
      }
}
