<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function getContact(){
        $contact = Contact::all();
        
        return view('list-contact',['data'=>$contact]);
      }
      public function ajouterContact(Request $req){
        $contact =new Contact; 
        $contact->name =$req->name;
        $contact->email=$req->email;
        $contact->Subject =$req->Subject;
        $contact->Phone =$req->Phone;
        $contact->message =$req->message;
        $contact->save();
        return redirect('/list-contact');

      }
      public function deleteContact($id){
        $contact = Contact::find($id);
        
        if($contact) {
            $contact->delete();
            return redirect('/list-contact')->with('success', 'Deleted successfully.');
        } else {
            return redirect('/list-contact')->with('error', 'Contact not found.');
        }
    }
    
   
      


    
  public function showContact($id)
  {
      $contact = Contact::find($id);
  
      if (!$contact) {
          // Si le contact n'existe pas, redirigez ou retournez une réponse d'erreur
          // Par exemple, vous pouvez rediriger vers la liste des contacts avec un message d'erreur
          return redirect('/list-contact')->with('error', 'Contact not found');
      }
  
      // Marquer le contact comme vu en mettant à jour la colonne show1 à 1
      $contact->show1 = 1;
      $contact->save();
  
      // Afficher la vue "show contact" avec les données du contact
      return view('details-message', ['data' => $contact]);
    }
    public function refreshNotif() {
      $count = Contact::where('show1', 0)->count();
      return response()->json($count);
  } 

  
    }



