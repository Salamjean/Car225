<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compagnie;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function index($type = 'all')
    {
        if ($type == 'all')
            $payments = Payment::orderByDESC('created_at')->paginate(getPaginate());
        elseif ($type == 'month')
            $payments = Payment::where('created_at', '>=', Carbon::now()->startOfMonth())->orderByDESC('created_at')->paginate(getPaginate());
        elseif ($type == 'reject')
            $payments = Payment::where('status', '!=', 'ACCEPTED')->orderByDESC('created_at')->paginate(getPaginate());

        $pageTitle = 'Liste des paiments';

        return view('admin.payment.index', ['payments' => $payments, 'pageTitle' => $pageTitle, 'companies' => Compagnie::all()]);
    }

    public function search(Request $request)
    {

        if(count($request->all()) == 0) return redirect()->route('admin.payment.index', 'all');

        if($request->company)
            Session::flash('company', $request->company);
        if ($request->operator)
            Session::flash('operator', $request->operator);
        if ($request->date_beging)
            Session::flash('date_beging', $request->date_beging);
        if ($request->date_end)
            Session::flash('date_end', $request->date_end);

        $query = Payment::query();

        if ($request->company)
            $query->where('compagnie_id', $request->company);

        if ($request->operator)
            $query->where('payment_method', $request->operator);

        if ($request->date_beging)
            $query->where('date_payment', '>=', $request->date_beging);

        if ($request->date_end)
            $query->where('date_payment', '<=', $request->date_end);

        $results = $query->orderByDESC('created_at')->paginate(getPaginate());

        $pageTitle = 'Liste des paiments';

        return view('admin.payment.index', ['payments' => $results, 'pageTitle' =>$pageTitle, 'companies' => Compagnie::all()]);
    }
}
