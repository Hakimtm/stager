<?php

namespace App\Http\Controllers;

use App\Models\ChildsModel;
use App\Models\GroupModel;
use App\Models\ListFinalModel;
use App\Models\paiement_mensuelModel;
use App\Models\ParentsModel;
use App\Models\PaymentModel;
use App\Models\WaitingList;
use Illuminate\Http\Request;

class AffichageController extends Controller
{

    //---------------affichageListRegistred---------------------------------------------------------
    public function affichageListRegistred(){
        $table=ChildsModel::all();
        return view ('admin.ListRegistred.index',compact('table'));
    }

    //---------------parentChilds---------------------------------------------------------

    public function parentChilds($id)
    {
            $parent = ChildsModel::find($id);
            return view('admin.parents.index', compact('parent'));
    }

        //---------------searchBySurname---------------------------------------------------------

        public function searchBySurname(Request $request)
{
    $searchTerm = $request->input('surname');

    if ($searchTerm) {
        // تقسيم المصطلح المدخل إلى جزئين (الاسم و اللقب)
        $searchParts = explode(' ', $searchTerm);
        
        // تنفيذ البحث باستخدام 'like' لكل جزء
        $query = ChildsModel::query();

        foreach ($searchParts as $part) {
            $query->where(function($q) use ($part) {
                $q->where('child_surname', 'like', '%' . $part . '%')
                  ->orWhere('child_name', 'like', '%' . $part . '%');
            });
        }

        $table = $query->get();
        
        return view('admin.ListRegistred.index', compact('table'));
    } else {
        $table = ChildsModel::all();
        return view('admin.ListRegistred.index', compact('table'));
    }
}


    public function showWaitingList()
    {
        // تنظيف الأسماء التي تجاوزت 15 أيام
        $expired = WaitingList::where('paid', false)
            ->where('added_at', '<=', now())
            ->get();
    
        foreach ($expired as $entry) {
            $entry->delete();
        }
    
        $levels = ['1ère Année', '2ème Année', '3ème Année', '4ème Année', '5ème Année', '6ème Année'];
        $waitingList = collect();
    
        foreach ($levels as $level) {
            $list = WaitingList::whereHas('registration', function ($query) use ($level) {
                    $query->where('Educational_level', $level);
                })
                ->with('registration')
                ->orderBy('added_at', 'asc')
                ->take(60)
                ->get();
    
            $waitingList = $waitingList->merge($list);
        }
    
        $waitingList = $waitingList->sortBy(function ($item) use ($levels) {
            return array_search($item->registration->niveau, $levels);
        })->values(); 
    
        return view('admin.Provisional.index', ['waitingList' => $waitingList]);
    }
    
// public function RehcerchNumChildes(Request $request)
// {

    
//     $recherch = $request->input('namechild');
//     if ($recherch) {
//         $waitingList = WaitingList::whereHas('registration', function ($query) use ($recherch) {
//             $query->where('child_name', 'LIKE', '%' . $recherch . '%');
//         })->get();

    
//     } else {
//         $waitingList = WaitingList::all();
//     }
//     return view('admin.Provisional.index', compact('waitingList'));
// }

public function RehcerchNumChildes(Request $request)
{
    $recherch = $request->input('namechild');
    
    if ($recherch) {
        // تقسيم المصطلح المدخل إلى جزئين (الاسم والنسب)
        $searchParts = explode(' ', $recherch);

        $waitingList = WaitingList::whereHas('registration', function ($query) use ($searchParts) {
            foreach ($searchParts as $part) {
                $query->where(function($q) use ($part) {
                    $q->where('child_name', 'LIKE', '%' . $part . '%')
                      ->orWhere('child_surname', 'LIKE', '%' . $part . '%');
                });
            }
        })->get();
    } else {
        $waitingList = WaitingList::all();
    }

    return view('admin.Provisional.index', compact('waitingList'));
}


// public function Login (){
//     return view ('teachers.login');
// }


    public function AffichageGroupes(Request $request){
    $table=GroupModel::where('Educational_level',$request->input('level'))->get;
    return view('groups.create',compact('table'));

}

public function Activite(){
    return view('Activite.index');
}

public function StudentLife(){
    return view('StudientLife.index');
}

public function searchBySurnameListFinal(Request $request)
{
    $searchTerm = $request->input('surname');

    if ($searchTerm) {
        $table = ChildsModel::where('child_surname', 'like', '%' . $searchTerm . '%')
                            ->orwhere('child_name', 'like', '%' . $searchTerm . '%')
                            ->get();

        return view('admin.listfinal.index', compact('table'));
    } else {
        $table = ChildsModel::all();
        return view('admin.listfinal.index', compact('table'));
    }
}

public function RehcerchNumChildesPayement(Request $request)
{
    $recherch = $request->input('registration_number');

    if ($recherch) {
        $table = paiement_mensuelModel::where('registration_number', 'like', '%' . $recherch . '%')->get();
    } else {
        $table = paiement_mensuelModel::all();
    }
    return view('payement.index', compact('table'));
    
}


public function recherchgroup(Request $request)
{
    $level = $request->input('level');
    $group = $request->input('group');

    $query = GroupModel::query();

    if ($level) {
        $query->where('Educational_level', 'like', '%' . $level . '%');
    }

    if ($group) {
        $query->where('group', 'like', '%' . $group . '%');
    }

    $table = $query->get();

    return view('groups.index', compact('table'));
}
}

