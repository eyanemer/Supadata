<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Team;

class EmployeeController extends Controller
{
    public function getEmployee()
    {
        $employees = user::where("role","employee")->get();
        $count = $employees->count();
        $message = "";

        return view('list-employee', ['data' => $employees, 'count' => $count, "msg" => $message]);
    }

    public function showAjouterEmployeeForm($teamId)
    {
        $team = user::findOrFail($teamId);
        return view('ajouter-employee', compact('team'));
    }
    
    
    public function ajouterEmployee_(Request $req){
        
        $employee= new user;
     
        $employee->profilePicture="userImage/avatar.jpg";
        $employee->CompanyLogo="userImage/avatar.jpg";
        $employee->CoverPhoto="userImage/logosup.jpg";


      
        $employee->JobTitle =$req->JobTitle;
        $employee->Name =$req->Name;
        $employee->Departement =$req->Departement;
        $employee->CompanyName =$req->CompanyName;
        $employee->Phone=$req->Phone;
        $employee->URLCompany=$req->URLCompany;
        $employee->email=$req->Mail;
        $employee->Address=$req->Address;
        $employee->password=$req->Password;
        $employee->Color=$req->Color;
        $employee->police=$req->police;
        $employee->FacebookLink=$req->FacebookLink;
        $employee->InstagramLink=$req->InstagramLink;
        $employee->YoutubeLink=$req->YoutubeLink;
        $employee->XLink=$req->XLink;
        $employee->SkypeLink=$req->SkypeLink;
        $employee->SnapchatLink=$req->SnapchatLink;
        $employee->TikTokLink=$req->TikTokLink;
        $employee->YelpLink=$req->YelpLink;
        $employee->twitchLink=$req->TwitchLink;
        $employee->DiscordLink=$req->DiscordLink;
        $employee->TelegramLink=$req->TelegramLink;
        $employee->LinkedInLink=$req->LinkedInLink;
        $employee->GithubLink=$req->GithubLink;
        $employee->GitlabLink=$req->GitlabLink;
        $employee->team_id = $req->team_id;
        $employee->role="employee";
        $employee->save();
        return redirect('/list-employee');
      }
    
     

        

    public function deleteEmployee($id)
    {
        $employee = user::find($id);
        $employee->delete();
        return redirect('/list-employee')->with('error', 'Deleted successfully.');
    }

    public function updateEmployee(Request $req)
    {
        $employee = user::find($req->id);
        $employee->update($req->all());

        if ($employee->save()) {
            return redirect('/list-employee')->with('success', 'Updated successfully.');
        } else {
            return redirect('/list-employee')->with('error', 'Update failed.');
        }
    }

    public function getEmployeeId($id)
    {
        $employee = user::find($id);
        return view('modifier-employee', ['data' => $employee]);
    }

    public function searchEmployee()
    {
        $q = request()->input('q');
        $employees = user::where('Name', 'like', "%$q%")
            ->orWhere('JobTitle', 'like', "%$q%")
            ->orWhere('Departement', 'like', "%$q%")
            ->orWhere('CompanyName', 'like', "%$q%")
            ->orWhere('Phone', 'like', "%$q%")
            ->orWhere('Address', 'like', "%$q%")
            ->paginate(6);
        $count = $employees->count();
        $message = "not found";

        return view('list-employee', ['data' => $employees, 'count' => $count, 'msg' => $message]);
    }
}
