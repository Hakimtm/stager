<?php

use App\Http\Controllers\Absence_recordController;
use App\Http\Controllers\AbsenceHistoriqueController;
use App\Http\Controllers\AccontUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AffichageController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CVController;
use App\Http\Controllers\GroupeControllr;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListfinalController;
use App\Http\Controllers\LoginChildController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PaimentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SubjectsController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\PayementMoisController;
use App\Http\Middleware\login;
use App\Models\PayementMoisModel;
use Illuminate\Support\Facades\Route;


Route::get('/laravel', function () {
    return view('welcome');
});


Route::get('/',[HomeController::class,'index']);
Route::resource('/home',HomeController::class);
Route::resource('/registration',RegistrationController::class);
Route::resource('/contact',ContactController::class);
Route::resource('/loginchild',LoginChildController::class);
Route::resource('/accountuser',AccontUserController::class);
Route::resource('/admin',AdminController::class);//->middleware(login::class);;
Route::resource('/Childs',ChildController::class);//->middleware(login::class);;
Route::get('/affichageListRegister',[AffichageController::class,'affichageListRegistred'])->name('affichageListRegistred');
Route::get('/affichageparents',[AffichageController::class,'parentChilds'])->name('parentChilds');
Route::get('/parent_childs/{id}', [AffichageController::class, 'parentChilds'])->name('parentChilds');
Route::get('/search-surname', [AffichageController::class, 'searchBySurname'])->name('searchBySurname');
Route::get('/searchBySurnameListFinal', [AffichageController::class, 'searchBySurnameListFinal'])->name('searchBySurnameListFinal');

Route::get('/affichageListProvisional',[AffichageController::class,'affichageListProvisional'])->name('affichageListProvisional');

//----------------------
Route::get('/waiting-list', [AffichageController::class, 'showWaitingList'])->name('showWaitingList');
Route::get('/recherch',[AffichageController::class,'RehcerchNumChildes'])->name('RehcerchNumChildes');
// Route::post('/waiting-list/{id}/paid', [AffichageController::class, 'markAsPaid'])->name('showWaitingList');

//-----------------
Route::resource('listfinal',ListfinalController::class);
Route::resource('teachers', TeacherController::class);//->middleware(login::class);
Route::get('Groupes', [AffichageController::class, 'Groupes'])->name('Groupes');
Route::resource('payement',PaimentController::class);
Route::resource('Historique',HistoriqueController::class);

//Payement 

 
Route::get('/paiements', [PayementMoisController::class, 'afficherPaiements'])->name('paiementsAffichage');
Route::get('/transferer-paiement/{child_id}', [PayementMoisController::class, 'transfererPaiement']);
Route::get('/retourner-apres-2minutes', [PayementMoisController::class, 'retournerApresDeuxMinutes']);


//---------------------Editeacher------------------------------------
Route::get('editeacher/{id}',[AdminController::class,'editeacher'])->name('editeacher');//subjects
Route::post('postediteacher/{id}', [AdminController::class, 'postediteacher'])->name('postediteacher');

//---------------------------Subjects-----------------------------------------
Route::resource('subjects', SubjectsController::class);

//---------------------------Notes-----------------------------------------
Route::resource('notes', NoteController::class);
Route::get('filterNote',[NoteController::class,'filterNote'])->name('filterNote');

//--------------------------------------------------------------
Route::get('listnote',[AdminController::class,'listnote'])->name('listnote');
Route::get('filterlistNote',[AdminController::class,'filterlistNote'])->name('filterlistNote');

//--------------------
Route::get('NotesChild',[AdminController::class,'NotesChild'])->name('NotesChild');
Route::get('filterNotesChild',[AdminController::class,'filterNotesChild'])->name('filterNotesChild');

//---------------------------Notes-----------------------------------------
Route::get('notemanagemetAdmin', [AdminController::class,'notemanagemetAdmin'])->name('notemanagemetAdmin');
Route::get('filternotemanagemetAdmin',[AdminController::class,'filternotemanagemetAdmin'])->name('filternotemanagemetAdmin');

//---------------------------Absences-----------------------------------------

Route::resource('absences', Absence_recordController::class);
Route::resource('groups',GroupController::class);
Route::get('/affichagegroup', [GroupController::class, 'AffichageGroupes'])->name('groupes.index');

//----------------------------Activite----------------------------------------

Route::get('Activite',[AffichageController::class,'Activite'])->name('Activite');

//----------------------------StudentLife----------------------------------------

Route::get('StudentLife',[AffichageController::class,'StudentLife'])->name('StudentLife');

Route::get('HistoriquePayement', [AffichageController::class, 'RehcerchNumChildesPayement'])->name('RehcerchNumChildesPayement');

Route::get('recherch_group', [AffichageController::class, 'recherchgroup'])->name('recherch.group');

Route::resource('absencehistorique', AbsenceHistoriqueController::class);


Route::get('/payments.affichage', [PayementMoisController::class, 'showUnpaidChildren'])->name(name: 'payments.affichage');
Route::post('/pay-month/{id}', [PayementMoisController::class, 'markAsPaid'])->name('payment.markAsPaid');

// route (web.php)
Route::post('/generate-monthly-payments', [PayementMoisController::class, 'generateMonthlyPayments']);
Route::get('/CountunPaid',[PayementMoisController::class,'CountunPaid'])->name('CountunPaid');
Route::post('/paiement/payer-mois/{enfant_id}', [PayementMoisController::class, 'payerMois'])->name('paiement.payerMois');
Route::get('/paiement/recherche', [PayementMoisController::class, 'rechercher'])->name('paiement.rechercher');

Route::get('/details-unpaid/{child_id}', [PayementMoisController::class, 'showUnpaidDetails'])->name('details.unpaid');
Route::post('/payer-mois/{id}', [PayementMoisController::class, 'payerMoisUnique'])->name('payer.mois.unique');


Route::middleware(['testMiddleware'])->group(function () {
    Route::get('/test', function () {
        return 'You passed the middleware!';
    });
});


















