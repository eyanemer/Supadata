<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function getUser(){
        $user = User::all();

        return view('dashboard',['data'=>$user]);
    }
    public function deleteUser($id){
        $user=user::find($id);
        $user->delete();
        return redirect('/dashboard')->with('destroy','Deleted successfully');
    }
    public function getUserId($id){
        $user = user::find($id);
        return view('modifier-user',['data'=>$user]);
    }
    public function ajoutUser(Request $req){
        $user = new User;
        $user->role = $req->role;
        $user->Profil_Pic = $req->Profil_Pic;
        $user->name = $req->name;
        
        $user->email = $req->email;
        $user->password = $req->password;
       
        $user->Profil_Pic = $req->Profil_Pic;
        $user->Company_logo = $req->Company_logo;
        $user->Cover_photo = $req->Cover_photo;

        $user->Job = $req->Job;
        $user->Department = $req->Department;
        $user->Company = $req->Company;
        $user->Telephone = $req->Telephone;
        $user->URL = $req->URL;
        $user->Adresse = $req->Adresse;
        $user->Color = $req->Color;
        $user->Police = $req->Police;
        $user->Facebook= $req->Facebook;
        $user->X = $req->X;
        $user->Instagram= $req->Instagram;
        $user->LinkedIn = $req->LinkedIn;
        $user->Youtube = $req->Youtube;
        $user->Snapchat = $req->Snapchat;
        $user->Tiktok = $req->Tiktok;
        $user->Twitch = $req->Twitch;
        $user->Yelp = $req->Yelp;
        $user->WhatAapp = $req->WhatAapp;
        $user->Signal = $req->Signal;
        $user->Discord = $req->Discord;
        $user->Skype = $req->Skype;
        $user->Telegram = $req->Telegram;
        $user->Github = $req->Github;
        $user->Gitlab = $req->Gitlab;

        $user->save();

        return redirect('/dashboard')->with('success', 'User added successfully!');

    }
    public function updateUser(Request $req){
        $user = User::find($req->id);
        $user->Profil_Pic = $req->Profil_Pic;
        $user->name= $req->name;
        
        $user->email = $req->email;
        $user->password = $req->password;
        $user->Company_logo = $req->Company_logo;
        $user->Cover_photo = $req->Cover_photo;

        $user->Job = $req->Job;
        $user->Department = $req->Department;
        $user->Company = $req->Company;
        $user->Telephone = $req->Telephone;
        $user->URL = $req->URL;
        $user->Adresse = $req->Adresse;
        $user->Color = $req->Color;
        $user->Police = $req->Police;
        $user->Facebook= $req->Facebook;
        $user->X = $req->X;
        $user->Instagram= $req->Instagram;
        $user->LinkedIn = $req->LinkedIn;
        $user->Youtube = $req->Youtube;
        $user->Snapchat = $req->Snapchat;
        $user->Tiktok = $req->Tiktok;
        $user->Twitch = $req->Twitch;
        $user->Yelp = $req->Yelp;
        $user->WhatAapp = $req->WhatAapp;
        $user->Signal = $req->Signal;
        $user->Discord = $req->Discord;
        $user->Skype = $req->Skype;
        $user->Telegram = $req->Telegram;
        $user->Github = $req->Github;
        $user->Gitlab = $req->Gitlab;

        $user->save();

        return redirect('/dashboard')->with('success', 'Updated successfully!');;

    }
  
    

    
 
   
     
}