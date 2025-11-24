<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use  Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{ 
    public function show()
    {
        // Récupérer l'utilisateur authentifié
        $user = Auth::user();

        // Retourner la vue avec les données de l'utilisateur
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Ajout de la validation pour la photo
        ]);

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];

        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        // Vérifiez si une photo a été téléchargée
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoPath = $photo->store('photos', 'public'); // Stockez la photo dans le dossier 'photos' du stockage public
            $user->photo = $photoPath;
        }

        $user->save();

        return redirect('dashboard')->with('success', 'Profile updated successfully.');
    }
    public function editProfilePic(Request $request)
{
    $request->validate([
        'photo' => 'required|image|max:2048' // max size 2MB
    ]);

    $user = Auth::user();

    // Supprimer l'ancienne photo de profil si elle existe
    if ($user->profile_pic) {
        Storage::delete($user->profile_pic);
    }

    // Enregistrer la nouvelle photo de profil
    $imagePath = $request->file('photo')->store('photo', 'public');

    // Mettre à jour le chemin de la photo de profil dans la base de données
    $user->update(['photo' => $imagePath]);

    return redirect('/dashboard')->with('success', 'Profile picture updated successfully');
    
}
/*public function detailsProfile()
{
    // Récupérer les données du profil à afficher
    $user = Auth::user(); // Ou tout autre moyen de récupérer les données du profil
    
    // Passer les données à la vue et charger la vue
    return view('details-profile', compact('user'));
}
*/
}
