<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Compagnie;
use App\Models\CompagnieBank;
use App\Models\CompagnieNotification;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function pay()
    {
        $pageTitle = 'Mon compte';
        $pg = 'now';
        $emptyMessage = "Transaction vide";
        $compagnies = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $compagnie = Compagnie::where('id', $compagnies->id)->with('transactions', function ($query) {
            $query->orderByDESC('created_at')->get();
        })->first();
        $bank = CompagnieBank::where('compagnie_id', $compagnies->id)->first();

        return view('personal.payment.pay', compact('pageTitle', 'pg',  'compagnie', 'bank', 'emptyMessage'));
    }

    public function storePayment(Request $request)
    {

        /*
         * Code :
         *      -1 : Somme sur CinetPay insuffisante
         *      -2 : Echec lors de la transaction vers CinetPay
         *      -3 : Pas de methode de paiement trouvé
         */

        //verify auth
        if (Auth::guard('personal')->user()->role_as != 'accounting') {
            $notify[] = ['error', 'Connectez vous s\'il vous plait'];
            return redirect()->intended(route('personal.login'))->withNotify($notify);
        }

        $request->validate([
            "methodd" => "required|string",
            "amount" => "required|integer",
        ]);


        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);


        if ($compagnie->balance != $request->amount) {
            $notify[] = ['error', 'Erreur de transaction.'];
            return redirect()->route('personal.dashboard')->withNotify($notify);
        }

        if ($request->methodd != 'bank' && $request->methodd != 'mobile_money') {
            $notify[] = ['error', 'Erreur de transaction. Code : -3'];
            return redirect()->route('personal.dashboard')->withNotify($notify);
        }

        $notifi = 'http://127.0.0.1:8000/notify';
        $transaction = 'MOBILE' . rand(000000000000000000, 999999999999999999);

        if ($request->methodd == 'mobile_money') {
            //login cinetPay
            $loginCinetPay = $this->loginCinetPay();
            $token = $loginCinetPay['data']['token'];

            //verify amount account cinetPay
            $amountCinetPay = $this->amountCinetPay($token);
            $amount = $amountCinetPay['data']['countryBalance']['CI']['available'];

            if ($amount < $compagnie->balance) {
                $notify[] = ['error', 'Erreur de transaction. Code : -1'];
                return redirect()->route('personal.dashboard')->withNotify($notify);
            }

            //verify status payment mobile
            if ($compagnie->payment_status != 1) {
                $notify[] = ['error', 'Numéro de téléphone non prise en compte.'];
                return redirect()->route('personal.dashboard')->withNotify($notify);
            }

            //transfert
            if ($compagnie->payment_method == 'WAVECI') {
                $transfertCinetPay = $this->transferPaymentCinetPay($token, $compagnie->payment_mobile, $compagnie->balance, $notifi, $transaction, $compagnie->payment_method);
            } else {
                $transfertCinetPay = $this->transferPaymentCinetPay($token, $compagnie->payment_mobile, $compagnie->balance, $notifi, $transaction);
            }

            //verify success transaction
            if ($transfertCinetPay['message'] != 'OPERATION_SUCCES') {
                $notify[] = ['error', 'Erreur de transaction. Code : -2'];
                return redirect()->route('personal.dashboard')->withNotify($notify);
            }

            $response = json_decode($transfertCinetPay, true);

            $dataResponse = $response['data'][0][0];

            //create transaction
            $transaction = new Transaction();
            $transaction->compagnie_id = $compagnie->id;
            $transaction->personal_id = Auth::guard('personal')->user()->id;
            $transaction->reference = $dataResponse['client_transaction_id'];
            $transaction->date_retrait = date('Y-m-d');
            $transaction->transaction_id = $dataResponse['transaction_id'];
            $transaction->amount = $dataResponse['amount'];
            $transaction->prefix = $dataResponse['prefix'];
            $transaction->phone = $dataResponse['phone'];
            $transaction->client_transaction_id = $dataResponse['client_transaction_id'];
            $transaction->notify_url = $dataResponse['notify_url'];
            $transaction->payment_method = $dataResponse['payment_method'] ?? null;
            $transaction->status = $dataResponse['status'];
            $transaction->status_admin = 1;
            $transaction->treatment_status = $dataResponse['treatment_status'];
            $transaction->lot = $dataResponse['lot'] ?? null;
            $transaction->save();

            //withdraw the sum
            $compagnie->balance = 0;
            $compagnie->save();

            //notify admin
            $adminNotification = new AdminNotification();
            $adminNotification->compagnie_id = $compagnie->id;
            $adminNotification->title = "Un retrait d'argent venant de la compagnie $compagnie->name vient d'être effectué. Montant : $request->amount XOF";
            $adminNotification->click_url = urlPath('admin.notifications');
            $adminNotification->save();

            //notify compagnie super
            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->personal_id = Auth::guard('personal')->user()->id;
            $compagnieNotification->title = "Un retrait d'argent venant du personal" . Auth::guard('personal')->user()->name . "vient d'être effectué au montant de : $request->amount XOF";
            $compagnieNotification->click_url = urlPath('compagnie.payment.pay');
            $compagnieNotification->save();

            $notify[] = ['success', 'Transaction effectuée avec succès.'];
            return redirect()->back()->withNotify($notify);
        }

        if ($request->methodd == 'bank') {

            $bank = CompagnieBank::where('compagnie_id', $compagnie->id)->first();

            //verify status payment mobile
            if ($bank->status != 1) {
                $notify[] = ['error', 'Compte non pris en charge.'];
                return redirect()->route('compagnie.dashboard')->withNotify($notify);
            }

            //create transaction
            $transaction = new Transaction();
            $transaction->compagnie_id = $compagnie->id;
            $transaction->personal_id = Auth::guard('personal')->user()->id;
            $transaction->reference = 'BANK-' . getTrx();
            $transaction->amount = $compagnie->balance;
            $transaction->client_transaction_id = $compagnie->id;
            $transaction->notify_url = $notifi;
            $transaction->payment_method = 'VIREMENT BANCAIRE';
            $transaction->status = 'verification';
            $transaction->status_admin = 0;
            $transaction->treatment_status = null;
            $transaction->lot =  null;
            $transaction->save();

            //withdraw the sum
            $compagnie->balance = 0;
            $compagnie->save();

            //notify admin
            $adminNotification = new AdminNotification();
            $adminNotification->compagnie_id = $compagnie->id;
            $adminNotification->click_url = urlPath('admin.compagnie.payment.bank.retrait', $transaction->id);
            $adminNotification->title = "Demande de rétrait par virement bancaire de la compagnie $compagnie->name . Montant du retrait  : $request->amount XOF";
            $adminNotification->save();

            //notify compagnie super
            $compagnieNotification = new CompagnieNotification();
            $compagnieNotification->compagnie_id = $compagnie->id;
            $compagnieNotification->personal_id = Auth::guard('personal')->user()->id;
            $compagnieNotification->title = "Demande de rétrait par virement bancaire du personal " . Auth::guard('personal')->user()->name . " en cours d'une somme de : $request->amount XOF";
            $compagnieNotification->save();

            $notify[] = ['success', 'Demande de retrait envoyé. Durer de traitement 72H.'];
            return redirect()->back()->withNotify($notify);
        }

        $notify[] = ['error', 'Erreur de transaction. Code : -3'];
        return redirect()->back()->withNotify($notify);
    }

    public function list()
    {
        $pageTitle = 'Liste des paiements';
        $pg = 'all';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $emptyMessage = "Liste vide";
        $payments = Payment::orderByDesc('created_at')
            ->where('compagnie_id', $compagnie->id)
            ->with('compagnie')
            ->with('user')
            ->paginate(getPaginate());
        $sum = Payment::where('compagnie_id', $compagnie->id)->sum('amount');

        return view('personal.payment.list', compact('pageTitle', 'pg',  'payments', 'emptyMessage', 'sum'));
    }

    public function today()
    {
        $pageTitle = "Paiements effectués aujourd'hui";
        $pg = 'now';
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $emptyMessage = "Liste vide";
        $payments = Payment::orderByDesc('created_at')
            ->where('date_payment', date('Y-m-d'))
            ->where('compagnie_id', $compagnie->id)
            ->with('compagnie')
            ->with('user')
            ->paginate(getPaginate());

        $sum = Payment::where('compagnie_id', $compagnie->id)->where('date_payment', date('Y-m-d'))->sum('amount');

        return view('personal.payment.list', compact('pageTitle', 'pg',  'payments', 'emptyMessage', 'sum'));
    }

    public function historyUser($id)
    {
        $pageTitle = "Paiements effectués";
        $emptyMessage = "Liste vide";
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);
        $payments = Payment::orderByDesc('created_at')
            ->where('user_id', $id)
            ->where('compagnie_id', $compagnie->id)
            ->with('compagnie')
            ->with('user')
            ->paginate(getPaginate());

        $sum = Payment::where('compagnie_id', $compagnie->id)->where('date_payment', date('Y-m-d'))->sum('amount');

        return view('personal.payment.view_user_payment', compact('pageTitle',  'payments', 'emptyMessage', 'sum'));
    }

    public function search(Request $request)
    {

        $pageTitle = "Recherche sur $request->search";
        $emptyMessage = "Liste vide";
        $compagnie = Compagnie::findOrFail(Auth::guard('personal')->user()->compagnie_id);

        $pg = $request->pg;

        if ($pg == 'all') {
            $payments = Payment::orderByDesc('created_at')
                ->where('compagnie_id', $compagnie->id)
                ->where('date_payment', $request->search)
                ->with('compagnie')
                ->with('user')
                ->paginate(getPaginate());
            $sum = Payment::where('compagnie_id', $compagnie->id)->sum('amount');
        }

        return view('personal.payment.list', compact('pageTitle', 'pg',  'payments', 'emptyMessage', 'sum'));
    }

    public  function pdfLoad(Request $request)
    {
        dd($request->all());
    }
}
