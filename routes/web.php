<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AmbassadorController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;




Route::get('/list-admin', function () {
    return view('list-admin');
});

Route::get('/list-ambassador', function () {
    return view('list-ambassador');
});
Route::get('/list-team', function () {
    return view('list-team');
});
Route::get('/list-company', function () {
    return view('list-company');
});


Route::get('/list-contact', function () {
    return view('list-contact');
});
Route::get('/list-notice', function () {
    return view('list-notice');
});




Route::get('/theme', function () {
    return view('theme');
});
Route::get('/ajouter-admin', function () {
    return view('ajouter-admin');
});
Route::get('/ajouter-team', function () {
    return view('ajouter-team');
});


Route::get('/ajouter-ambassador', function () {
    return view('ajouter-ambassador');
});
Route::get('/modifier-ambassador', function () {
    return view('modifier-ambassador');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/modifier-team', function () {
    return view('modifier-team');
});

Route::get('/ajouter-company', function () {
    return view('ajouter-company');
});

Route::get('/ajouter-contact', function () {
    return view('ajouter-contact');
});

Route::get('/modifier-contact', function () {
    return view('modifier-contact');
});
Route::get('/ajouter-notice', function () {
    return view('ajouter-notice');
});
Route::get('/modifier-notice', function () {
    return view('modifier-notice');
});




Route::get('/list-admin', [AdminController::class, 'getAdmin'])->name('list-admin');
Route::post('/ajouter-admin', [AdminController::class,'ajouterAdmin']);
route::get('/supprimer-admin/{id}',[AdminController::class,'deleteAdmin']);
Route::get('/modifier-admin/{id}', [AdminController::class,'getAdminId']);
Route::post('/updateAdmin',[AdminController::class,'updateAdmin']);


route::get('/list-company',[CompanyController::class,'getCompany']);
route::get('/supprimer-company/{id}',[CompanyController::class,'deleteCompany']);
Route::get('/modifier-company/{id}', [CompanyController::class,'getCompanyId']);
Route::post('/updateCompany',[CompanyController::class,'updateCompany']);
route::get('/carte/{id}',[CompanyController::class,'GetCardId']);

route::get('/list-ambassador',[AmbassadorController::class,'getAmbassador']);
route::get('/supprimer-ambassador/{id}',[AmbassadorController::class,'deleteAmbassador']);
Route::get('/modifier-ambassador/{id}', [AmbassadorController::class,'getAmbassadorId']);
Route::post('/updateAmbassador',[AmbassadorController::class,'updateAmbassador']);
route::get('/carte/{id}',[AmbassadorController::class,'GetCardId']);


Route::get('/list-team', [TeamController::class, 'getTeam'])->name('list-team');
route::get('/supprimer-team/{id}',[TeamController::class,'deleteTeam']);
Route::get('/modifier-team/{id}', [TeamController::class,'getTeamId']);
Route::post('/updateTeam',[TeamController::class,'updateTeam']);
//
Route::post('/ajouter-ambassador', [AmbassadorController::class,'ajouterAmbassador']);
Route::post('/ajouter-team', [TeamController::class,'ajouterTeam']);
Route::post('/ajouter-company', [CompanyController::class,'ajouterCompany']);
//



Route::get('/list-contact', [ContactController::class, 'getContact'])->name('list-contact');
Route::post('/ajouter-contact', [ContactController::class,'ajouterContact']);
route::get('/supprimer-contact/{id}',[ContactController::class,'deleteContact']);
// Route pour afficher les détails d'un contact
Route::get('/show-contact/{id}', [ContactController::class, 'showContact']);
//Route::post('/update-notification/{id}', [ContactController::class, 'updateNotification'])->name('updateNotification');
Route::get('/refreshNotif', [ContactController::class , 'refreshNotif']);






Route::get('/list-employee', [EmployeeController::class, 'getEmployee']);

Route::get('/supprimer-employee/{id}', [EmployeeController::class, 'deleteEmployee']);

Route::get('/modifier-employee/{id}', [EmployeeController::class, 'getEmployeeId']);
Route::post('/updateEmployee', [EmployeeController::class, 'updateEmployee']);

Route::post('/ajouter-employee', [EmployeeController::class, 'ajouterEmployee_'])->name('ajouter-employee');

Route::get('ajouter-employee/{teamId}', [EmployeeController::class, 'showAjouterEmployeeForm']);




route::get('/list-payment',[PaymentController::class,'getPayment']);
/* route::get('/supprimer-payment/{id}',[PaymentController::class,'deletePayment']);
Route::get('/modifier-payment/{id}', [PaymentController::class,'getPaymentId']);
Route::post('/updatePayment',[PaymentController::class,'updatePayment']); */




route::get('/list-notice',[NoticeController::class,'getNotice']);
route::get('/supprimer-notice/{id}',[NoticeController::class,'deleteNotice']);
Route::get('/modifier-notice/{id}', [NoticeController::class,'getNoticeId']);
Route::post('/updateNotice',[NoticeController::class,'updateNotice']);




Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return view('auth.login');
});


Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');

// Route for Handling Registration Form Submission
Route::post('/register', [RegisterController::class, 'register']);



Route::get('/searchEmployee',[EmployeeController::class,'searchEmployee']);



//route count
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
Route::put('/profile', [ProfileController::class, 'update']);
Route::post('/profile/edit-pic', [ProfileController::class, 'editProfilePic'])->name('profile.editPic');

//Route::get('/details-profile', [ProfileController::class, 'detailsProfile'])->name('details-profile');

Route::post('/ajouterAmbassador', [RegisterController::class, 'ajouterAmbassador']);

Route::post('/ajouterCompany', [RegisterController::class, 'ajouterCompany']);
Route::post('/ajouterTeam', [RegisterController::class, 'ajouterTeam']);

Route::get('/dashboard_', [UserController::class, 'getUser'])->name('dashboard');
Route::delete('/dashboard/{id}', [UserController::class, 'deleteUser'])->name('user.delete');
Route::get('/dashboard/edit/{id}', [UserController::class, 'getUserId'])->name('user.edit');
Route::post('/dashboard/ajoutUser', [UserController::class, 'ajoutUser'])->name('user.add');
Route::put('/dashboard/updateUser', [UserController::class, 'updateUser'])->name('user.update');

//





