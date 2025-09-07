<?php

namespace App\Http\Controllers;

use App\Models\ChildsModel;
use App\Models\ListFinalModel;
use App\Models\paiement_mensuelModel;
use App\Models\PayementMoisModel;
use App\Models\PaymentHistory;
use App\Models\PaymentModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayementMoisController extends Controller
{
    /**
     * Afficher toutes les confirmations.
     */
    public function afficherPaiements()
{
    $paiements = PayementMoisModel::all();
    return view('payement.affichage', compact('paiements'));
}

    public function index()
    {
        $confirmations = PayementMoisModel::with('student')->get();
        return view('confirmations.index', compact('confirmations'));
    }

    /**
     * Afficher le formulaire de création d'une confirmation.
     */
    public function create()
    {
        $students = ChildsModel::all();
        return view('confirmations.create', compact('students'));
    }

    /**
     * Enregistrer une nouvelle confirmation.
     */
    public function store(Request $request)
    {
        $table=PaymentModel::all();
        PayementMoisModel::create([
            'child_id'  =>  $table->child_id,
            'child_name'  =>  $table->child_name,
            'child_surname'  =>  $table->child_surname,
            'registration_number'  => $table->Educational_level,
            'Month'  =>  $table->Month,
            'Paiement'  =>  $table->Paiement,
            'status'  =>  "paid",
        ]);

        return redirect()->route('listfinal.index')->with('success', 'PayementMoisModel ajoutée avec succès.');
    }

    /**
     * Afficher une confirmation spécifique.
     */
    public function show($id)
    {
        $confirmation = PayementMoisModel::with('student')->findOrFail($id);
        return view('confirmations.show', compact('confirmation'));
    }

    /**
     * Afficher le formulaire d'édition d'une confirmation.
     */
    public function edit($id)
    {
        $confirmation = PayementMoisModel::findOrFail($id);
        $students = ChildsModel::all();
        return view('confirmations.edit', compact('confirmation', 'students'));
    }

    /**
     * Mettre à jour une confirmation.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'child_id' => 'required|exists:students,id',
            'Month' => 'required|string',
            'status' => 'required|string',
        ]);

        $confirmation = PayementMoisModel::findOrFail($id);
        $confirmation->update($request->all());

        return redirect()->route('listfinal.index')->with('success', 'PayementMoisModel mise à jour avec succès.');
    }

    /**
     * Supprimer une confirmation.
     */
    public function destroy($id)
    {
        $confirmation = PayementMoisModel::findOrFail($id);
        $confirmation->delete();

        return redirect()->route('listfinal.index')->with('success', 'PayementMoisModel supprimée avec succès.');
    }
    public function showUnpaidChildren(Request $request)
    {
        $month = $request->input('month') ?? now()->format('Y-m');
        $children = paiement_mensuelModel::where('Month', $month)->get();

        return view('payement.affichage', [
            'children' => $children,
            'selectedMonth' => $month,
        ]);

    }

    public function markAsPaid($id)
    {
        $payment = paiement_mensuelModel::findOrFail($id);
        $payment->status = 'paid';
        $payment->Paiement = 1;
        $payment->mois_traite = now();
        $payment->save();
        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    public function generateMonthlyPayments()
    {
        $currentMonth = Carbon::now()->format('Y-m');
    
        $children = ListFinalModel::all(); // جلب جميع الأطفال
    
        foreach ($children as $child) {
            $alreadyExists = paiement_mensuelModel::where('child_id', $child->id)
                                ->where('Month', $currentMonth)
                                ->exists();
    

            if (!$alreadyExists) {
            paiement_mensuelModel::create([
                'child_id' => $child->id,
                'child_name' => $child->child_name,
                'child_surname' => $child->child_surname,
                'parent_name' => $child->parents_name,
                'parent_surname' => $child->parents_surname,
                'image' => $child->imager,
                'phone' => $child->parents_phone,
                'registration_number'=>$child->registration_number,
                'Month' => $currentMonth,
                'mois_traite' => null, // ✅
                'Paiement' => 0, 
                'status' => 'unpaid',
                'created_at' => now(), 
            ]);
        }

        }
    
        return redirect()->back()->with('success', 'Paiements du mois en cours créés.');    }
    



public function CountunPfaid(){
    // $table=paiement_mensuelModel::all();
        $children = ListFinalModel::all(); // جلب جميع التلاميذ من قاعدة البيانات
        $unpaidCounts = []; // مصفوفة لحفظ عدد الدفعات غير المؤداة لكل تلميذ
    
        foreach ($children as $child) {
            // نحسب عدد الدفعات غير المؤداة لهذا التلميذ فقط
            $unpaidCount = paiement_mensuelModel::where('status', 'unpaid')
                ->where('child_id', $child->child_id)
                ->count();
    
            // نحفظ النتيجة في المصفوفة مع معرف التلميذ كمفتاح
            $unpaidCounts[$child->child_id] = $unpaidCount;
        }
    $table=paiement_mensuelModel::where('status','unpaid')->get();
        // نرسل المعطيات إلى الواجهة
        return view('payement.test', compact('children', 'unpaidCounts','table'));
    }
public function CountunPaid()
{
    $children = ListFinalModel::all();
    $unpaidCounts = [];
    foreach ($children as $child) {
        $unpaidCount = paiement_mensuelModel::where('status', 'unpaid')
            ->where('child_id', $child->child_id)
            ->count();

        $unpaidCounts[$child->child_id] = $unpaidCount;
    }
  
    return view('payement.test', compact('children', 'unpaidCounts'));
}

public function payerMois($enfant_id)
{
    $paiement = paiement_mensuelModel::where('child_id', $enfant_id)
        ->where('status', 'unpaid')
        ->orderBy('Month') // Assurez-vous d’avoir une colonne 'mois' ou équivalent
        ->first();

    if ($paiement) {
        $paiement->status = 'paid';
        $paiement->save();

        return back()->with('success', 'Le mois a été payé avec succès.');
    }

    return back()->with('success', 'Aucun mois impayé trouvé.');
}



public function rechercher(Request $request)
{
    $query = $request->input('query');

    $children = ListFinalModel::where('child_name', 'like', '%' . $query . '%')
        ->orWhere('child_id', $query)
        ->get();

    $unpaidCounts = [];

    foreach ($children as $child) {
        $unpaidCount = paiement_mensuelModel::where('status', 'unpaid')
            ->where('child_id', $child->child_id)
            ->count();

        $unpaidCounts[$child->child_id] = $unpaidCount;
    }

    return view('payement.test', compact('children', 'unpaidCounts'));
}



public function showUnpaidDetails($child_id)
{
    $child = ListFinalModel::where('child_id', $child_id)->first();
    
    $unpaidMonths = paiement_mensuelModel::where('child_id', $child_id)
        ->where('status', 'unpaid')
        ->orderBy('Month') // تأكد باللي عندك كولون 'Month'
        ->get();

    return view('payement.details', compact('child', 'unpaidMonths'));
}


public function payerMoisUnique($id)
{
    $paiement = paiement_mensuelModel::find($id);

    if ($paiement && $paiement->status === 'unpaid') {
        $paiement->status = 'paid';
        $paiement->save();

        return back()->with('success', 'تم تسديد الشهر بنجاح.');
    }

    return back()->with('error', 'هذا الشهر تم تسديده من قبل أو غير موجود.');
}

          /**
                 * إعادة المدفوعات بعد مرور دقيقتين بدون دفع.
                //  */
                // public function retournerApresDeuxMinutes()
                // {
                //     $today = now();
                //     $currentMonth = $today->format('Y-m');
                //     $lastDayOfMonth = $today->copy()->endOfMonth();
                //     $daysRemaining = $today->diffInDays($lastDayOfMonth, false);
                
                //     if ($daysRemaining > 3) {
                //         return response()->json([
                //             'message' => '? ???? ?????? ?????? ??? ??? ?? 3 ???? ???????.',
                //             'non_paid_months' => 0
                //         ]);
                //     }
                
                //     $paiements = PaymentModel::where('created_at', '<=', now())
                //                              ->where('status', 'paid')
                //                              ->get();
                
                //     $nonPayesCount = 0;
                //     $nonPaidSummary = [];
                
                //     foreach ($paiements as $paiement) {
                //         $dejaTraite = PayementMoisModel::where('child_id', $paiement->child_id)
                //                                        ->where('mois_traite', $currentMonth)
                //                                        ->exists();
                
                //         if ($dejaTraite) {
                //             continue;
                //         }
                
                //         $hasPaidCurrentMonth = PaymentModel::where('child_id', $paiement->child_id)
                //                                            ->where('status', 'paid')
                //                                            ->whereMonth('created_at', $today->month)
                //                                            ->whereYear('created_at', $today->year)
                //                                            ->exists();
                
                //         if ($hasPaidCurrentMonth) {
                //             continue;
                //         }
                
                //         PayementMoisModel::create([
                //             'child_id' => $paiement->child_id,
                //             'child_name' => $paiement->child_name,
                //             'child_surname' => $paiement->child_surname,
                //             'parent_name' => $paiement->parent_name,
                //             'parent_surname' => $paiement->parent_surname,
                //             'image' => $paiement->image,
                //             'phone' => $paiement->phone,
                //             'Month' => $currentMonth,
                //             'mois_traite' => $currentMonth,
                //             'registration_number' => $paiement->registration_number,
                //             'Paiement' => 0,
                //             'status' => 'unpaid',
                //             'created_at' => now(),
                //             'updated_at' => now(),
                //         ]);
                
                //         $paiement->update(['status' => 'unpaid']);
                //         $nonPayesCount++;
                
                //         // ????? ?????? ??? ???
                //         if (!isset($nonPaidSummary[$paiement->child_id])) {
                //             $nonPaidSummary[$paiement->child_id] = [
                //                 'child_name' => $paiement->child_name . ' ' . $paiement->child_surname,
                //                 'non_paid_months' => 1
                //             ];
                //         } else {
                //             $nonPaidSummary[$paiement->child_id]['non_paid_months']++;
                //         }
                //     }
                
                   
                //     return response()->json([
                //         'message' => '? ???? ????. ??? ?????? ????? ????????.',
                //         'non_paid_months' => $nonPayesCount,
                //         'details_per_child' => array_values($nonPaidSummary)
                //     ]);
                // }
                
            
            
            
                //                 /**
                //  * تحويل المدفوعات من جدول شهري إلى جدول الدفع المباشر.
                //  */
                // public function transfererPaiement($child_id)
                // {
                //     $paiement = PayementMoisModel::where('child_id', $child_id)->first();
                
                //     if ($paiement) {
                //         // إنشاء سجل جديد في جدول المدفوعات
                //         $newPayment = PaymentModel::create([
                //             'child_id' => $paiement->child_id,
                //             'child_name' => $paiement->child_name,
                //             'child_surname' => $paiement->child_surname,
                //             'parent_name' => $paiement->parent_name,
                //             'parent_surname' => $paiement->parent_surname,
                //             'image' => $paiement->image,
                //             'phone' => $paiement->phone,
                //             'Month' => $paiement->Month,
                //             'registration_number'=>$paiement->registration_number,
                //             'Paiement' => 2000,
                //             'status' => 'paid',
                //             'created_at' => now(),
                //             'updated_at' => now(),
                //         ]);
                
                //         // حذف الطفل من جدول الشهر
                //         $paiement->delete();
                
                //         // تسجيل العملية فـ history
                //         PaymentHistory::create([
                //             'child_id' => $newPayment->child_id,
                //             'child_name' => $newPayment->child_name,
                //             'child_surname' => $newPayment->child_surname,
                //             'month' => $newPayment->Month,
                //             'amount_paid' => $newPayment->Paiement ?? 0,
                //             'registration_number'=>$newPayment->registration_number,
                //             'created_at' => now(),
                //             'updated_at' => now(),
                //         ]);
                //     }
                
                //     return redirect()->route('paiementsAffichage');
                // }
             }
                














