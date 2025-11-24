<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\User;


class TeamController extends Controller
{
    //
    public function getTeam(){

      $team = User::where('role', 'teams')->get();
    return view('list-team', ['data' => $team]);
  }
      

      public function deleteTeam($id){
        $team = User::find($id);
        $team->delete();
        return redirect('/list-team')->with('error', 'Deleted successfully.');
      }

      public function ajouterTeam(Request $req){
        $team =new User;
       

        $team->profilePicture="userImage/avatar.jpg";
        $team->CompanyLogo="userImage/avatar.jpg";
        $team->CoverPhoto="userImage/logosup.jpg";

      $team->CompanyName =$req->CompanyName;

   
        $team->Departement =$req->Departement;
        $team->URLCompany =$req->URLCompany;
        $team->email =$req->email;
        $team->Address =$req->Address;
        $team->role ="teams";

        $team->password =$req->password;
        $team->save();
        return redirect('/list-team');
      }
      public function updateTeam(Request $req)
      {
          $team = User::find($req->id);
      
          if (!$team) {
              return redirect('/list-team')->with('error', 'Team not found.');
          }
          $team->CompanyName = $req->CompanyName;
          $team->CoverPhoto =$req->CoverPhoto;
          $team->CompanyLogo =$req->CompanyLogo;
          $team->CoverPhoto =$req->CoverPhoto;
          $team->Departement =$req->Departement;
          $team->URLCompany =$req->URLCompany;
          $team->email =$req->Mail;
          $team->Address =$req->Address;
          $team->password =$req->password;
          if ($team->save()) {
            return redirect('/list-team')->with('success', 'Updated successfully.');
        } else {
            return redirect('/list-team')->with('error', 'Update failed.');
        }
    }
    public function getTeamId($id){
        $team = User::find($id);
        return view('modifier-team',['data'=>$team]);
  
      }
      
    

}