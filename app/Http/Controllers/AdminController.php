<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin; // Import the Admin model
use App\Models\User;

class AdminController extends Controller
{
    public function getAdmin(){
        $admin = User::where('role', 'ambassadors')->get();
        
        return view('list-admin',['data'=>$admin]);
    }

    //  fct supp admin
    public function deleteAdmin($id){
        $admin = User::find($id);
        $admin->delete();
     
        return redirect('/list-admin')->with('error', 'Deleted successfully.');
    }

    // fct ajout admin
    public function ajouterAdmin(Request $req){
        $admin = new User();
        $admin->Name = $req->Name;
        $admin->Login = $req->Login;
        $admin->email = $req->email;
        $admin->password = $req->password;
        
        $admin->save();
        return redirect('/list-admin')->with('success', 'Added successfully.');
    }

    //fct m.à.j admin
    public function updateAdmin(Request $req)
    {
        $admin = Admin::find($req->id);

        if (!$admin) {
            return redirect('/list-admin')->with('error', 'Admin not found.');
        }

        $admin->Name = $req->Name;
        $admin->Login = $req->Login;
        $admin->email = $req->email;
        $admin->password = $req->password;

        if ($admin->save()) {
            return redirect('/list-admin')->with('success', 'Updated successfully.');
        } else {
            return redirect('/list-admin')->with('error', 'Update failed.');
        }
    }

    //récupération des informations d'un admin par son ID
    public function getAdminId($id){
        $admin = Admin::find($id);
        return view('modifier-admin',['data'=>$admin]);
    }  
}
