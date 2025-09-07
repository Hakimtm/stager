<?php

namespace App\Http\Controllers;

use App\Models\Absence_recordModel;
use App\Models\AbsenceHistoriqueModel;
use App\Models\AbsenceLog;
use Illuminate\Http\Request;

class AbsenceHistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $query = AbsenceHistoriqueModel::with(['child', 'teacher', 'absence']);
    
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
    
            // نفصل الكلمات إذا أدخل المستخدم أكثر من كلمة (مثلاً: "نبيل واحي")
            $keywords = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);
    
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->where(function ($subQuery) use ($word) {
                        $subQuery->where('operation', 'like', "%$word%")
                            ->orWhere('absence_id', 'like', "%$word%")
                            ->orWhere('performed_at', 'like', "%$word%")
                            ->orWhereHas('child', function ($childQuery) use ($word) {
                                $childQuery->where('registration_number', 'like', "%$word%")
                                    ->orWhere('child_name', 'like', "%$word%")
                                    ->orWhere('child_surname', 'like', "%$word%");
                            })
                            ->orWhereHas('teacher', function ($teacherQuery) use ($word) {
                                $teacherQuery->where('first_name', 'like', "%$word%")
                                    ->orWhere('last_name', 'like', "%$word%");
                            })
                            ->orWhereHas('absence', function ($absenceQuery) use ($word) {
                                $absenceQuery->where('date', 'like', "%$word%")
                                    ->orWhere('warning', 'like', "%$word%");
                            });
                    });
                }
            });
        }
    
        $logs = $query->orderBy('performed_at', 'desc')->paginate(10);
    
        return view('absencehistorique.index', compact('logs'));
    }
    

    // وظائف أخرى مثل store, show, update, delete يمكن إضافتها حسب الحاجة
}
