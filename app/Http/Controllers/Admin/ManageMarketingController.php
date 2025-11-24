<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bonus;
use App\Models\Coupon;
use App\Models\Compagnie;
use App\Models\Promotion;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Passenger;
use App\Models\PromotionItem;

class ManageMarketingController extends Controller
{
    public function allPromotions()
    {
        $pageTitle = 'Gestion des promotions';
        $emptyMessage = 'No data found! ';
        $compagnies = Compagnie::active()->get();
        $promotions = Promotion::paginate(getPaginate());
        $all_promotions = Promotion::count();
        //dd($promotions);
        return view('admin.marketing.promotions', compact('pageTitle', 'promotions', 'emptyMessage', 'compagnies', 'all_promotions'));
    }

    public function show($id)
    {
        $promotion = Promotion::find($id);
        $pageTitle = 'Détail';
        return view('admin.marketing.promotion_detail', compact('pageTitle', 'promotion'));
    }

    public function paymentPassenger($id, $comp)
    {
        $promotion = Promotion::find($id);
        $passengers = Passenger::wherePromotionId($id)->where('compagnie_id', $comp)->get();

        $pageTitle = 'Détail paiement';
        return view('admin.marketing.payment_passenger', ['passengers' => $passengers, 'promotion' => $promotion, 'pageTitle' => $pageTitle]);
    }

    public function makePromotion(Request $request)
    {

        $all_promotions = Promotion::where('status', '1')->count();

        if ($all_promotions < 1) {

            $request->validate([
                'name' => 'required|unique:promotions',
                'description' => 'nullable',
                'amount' => 'required|numeric',
                'amount_user_by_trip' => 'required|numeric',
                'compagnies'    => 'required|array|min:1'
            ]);
            $reference = "PROMO-" . Str::random(5);

            if (($request->amount < $request->amount_user_by_trip) || (($request->amount % $request->amount_user_by_trip) != 0))
                return back()->withNotify(['warning', 'Promotion active.']);


            $promotion = new Promotion();
            $promotion->reference    =  $reference;
            $promotion->name      =  $request->name;
            $promotion->amount      =  $request->amount;
            $promotion->amount_user_by_trip      =  $request->amount_user_by_trip;
            $promotion->description      =  $request->description ?? null;
            $promotion->compagnie_id = json_encode($request->compagnies);
            $promotion->status    =  '1';
            $promotion->save();

            foreach ($request->compagnies as $key => $company) {

                $item = new PromotionItem();
                $item->compagnie_id = $company;
                $item->promotion_id = $promotion->id;
                $item->total_amount = $request->amount;
                $item->amount_stay = $request->amount;
                $item->save();
            }

            $notify[] = ['success', 'Nouvelle promotion crée avec succès.'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['warning', 'Promotion active.'];
            return back()->withNotify($notify);
        }
    }
    public function promotionUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:promotions,name,' . $id,
            'description' => 'nullable',
            'amount' => 'required|numeric',
            'amount_user_by_trip' => 'required|numeric',
            'percent' => 'required|numeric|unique:promotions,percent,' . $id,
        ]);

        $promotion = Promotion::find($id);
        $promotion->name      =  $request->name;
        $promotion->amount      =  $request->amount;
        $promotion->amount_user_by_trip      =  $request->amount_user_by_trip;
        $promotion->description      =  $request->description ?? null;
        $promotion->compagnie_id = json_encode($request->compagniess);
        $promotion->save();

        $notify[] = ['success', 'Promotion modifiée avec succès.'];
        return back()->withNotify($notify);
    }
    public function promotionActiveDisabled(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $promotion = Promotion::findOrFail($request->id);
        if ($promotion->status == '2')
            return back()->withNotify(['error', 'Promotion terminée.']);

        $promotions = Promotion::all();

        foreach ($promotions as $prom) {
            $prom->status = '0';
            $prom->save();
        }

        $promotion->status = $promotion->status == '1' ? '0' : '1';
        $promotion->save();

        if ($promotion->status == 1) {
            $notify[] = ['success', 'Promotion active successfully.'];
        } else {
            $notify[] = ['success', 'Promotion disabled successfully.'];
        }

        return back()->withNotify($notify);
    }


    /***** Coupons ******/
    public function allCoupons()
    {
        $pageTitle = 'Gestion des codes promos';
        $emptyMessage = 'No data found! ';
        $coupons = Coupon::paginate(getPaginate());
        return view('admin.marketing.coupons', compact('coupons', 'emptyMessage', 'pageTitle'));
    }
    public function generateCoupon(Request $request)
    {
        $request->validate([
            'code' => 'unique:coupons',
            'titre' => 'required',
            'number' => 'required|numeric',
            'amount' => 'required|numeric',
            'date_begin' => 'required|date',
            'date_end' => 'required|date',
        ]);
        $code_promo = "CAR225" . Str::random(7);
        $code_promo = Str::upper($code_promo);
        $reference = "Ref-" . Str::random(5);

        $coupon = new Coupon();
        $coupon->reference      =  $reference;
        $coupon->titre      =  $request->titre;
        $coupon->code      =  $code_promo;
        $coupon->nb  =  $request->number;
        $coupon->amount  =  $request->amount;
        $coupon->start_from      =  $request->date_begin;
        $coupon->end_at  =  $request->date_end;
        $coupon->status    =  1;
        $coupon->save();

        $notify[] = ['success', 'Coupon ajouté avec succès.'];
        return back()->withNotify($notify);
    }
    public function couponUpdate(Request $request, $id)
    {
        $request->validate([
            'code' => 'unique:coupons',
            'titre' => 'required',
            'number' => 'required|numeric',
            'amount' => 'required|numeric',
            'date_begin' => 'required|date',
            'date_end' => 'required|date',
        ]);

        $code_promo = "CAR225" . Str::random(7);
        $code_promo = Str::upper($code_promo);

        $coupon = Coupon::find($id);
        $coupon->titre      =  $request->titre;
        $coupon->code      =  $code_promo;
        $coupon->nb  =  $request->number;
        $coupon->amount  =  $request->amount;
        $coupon->start_from      =  $request->date_begin;
        $coupon->end_at  =  $request->date_end;
        $coupon->save();

        $notify[] = ['success', 'Coupon modifié avec succès.'];
        return back()->withNotify($notify);
    }
    public function couponActiveDisabled(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $coupon = Coupon::find($request->id);
        $coupon->status = $coupon->status == 1 ? 0 : 1;
        $coupon->save();

        if ($coupon->status == 1) {
            $notify[] = ['success', 'Coupon active successfully.'];
        } else {
            $notify[] = ['success', 'Coupon disabled successfully.'];
        }

        return back()->withNotify($notify);
    }
    public function parrainage()
    {

        return view('admin.marketing.parrainage');
    }

    public function promotionCompagnie($id)
    {
        $promotion = Promotion::findOrFail($id);
    }

    public function kks()
    {
        $pageTitle = 'Bonus KKS';
        $kks = Bonus::all();
        return view('admin.marketing.kks', ['kks' => $kks, 'pageTitle' => $pageTitle]);
    }

    public function kksStore(Request $request)
    {

        $attrs = $request->validate(['amount' => 'required|integer']);


        $exist_bonus_active = Bonus::where('status', 'active')->first();
        if ($exist_bonus_active) {
            $exist_bonus_active->status =  'disable';
            $exist_bonus_active->save();
        }

        $bonus = new Bonus();
        $bonus->reference = "Bonus" . Str::random(5);;
        $bonus->amount = $attrs['amount'];
        $bonus->save();

        return back()->withNotify(['success' => 'Bonus enregistré avec succès.']);
    }

    public function kksActiveDisabled(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $bonus = Bonus::findOrFail($request->id);

        $bonuss = Bonus::all();

        foreach ($bonuss as $bonu) {
            $bonu->status = 'disable';
            $bonu->save();
        }

        $bonus->status = $bonus->status == 'active' ? 'disable' : 'active';
        $bonus->save();

        if ($bonus->status == 'active') {
            $notify[] = ['success', 'Promotion active successfully.'];
        } else {
            $notify[] = ['success', 'Promotion disabled successfully.'];
        }

        return back()->withNotify($notify);
    }

    public function kksUpdate(Request $request, $id)
    {

        $request->validate(['amount' => 'required']);

        $bonus = Bonus::find($id);
        $bonus -> amount = $request -> amount;
        $bonus -> save();

        return back()->withNotify([['success', 'Montant du bonus modifié avec succès.']]);
    }
}
