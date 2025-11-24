<?php

namespace App\Http\Controllers;

use App\Models\Companion;
use Illuminate\Http\Request;

class CompanionController extends Controller
{

    private $activeTemplate;
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $companions = Companion::where('user_id', auth()->id())->get();
        $pageTitle = 'Travel Companions';
        return view($this->activeTemplate . 'user.companions', compact('pageTitle', 'companions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'nullable|email',
            'mobile' => 'nullable|min:10|max:10',

            'birth_date' => 'required|date',
            'civility' => 'required',
        ]);

        $user = auth()->user();

        $companion = new Companion();
        $companion->user_id = $user->id;
        $companion->alias = $data['firstname'] . ' ' . $data['lastname'] ;
        $companion->civility = $data['civility'];
        $companion->birth_date = $data['birth_date'];
        $companion->mobile = isset($data['mobile']) ? $data['mobile'] : null;


        $companion->firstname =  $data['firstname'];
        $companion->lastname =  $data['lastname'];
        $companion->email = isset($data['email']) ?  strtolower(trim($data['email'])) : null;
        $companion->save();

        $notify[] = ['success', 'Votre compagnon de voyage a été ajouté avec succès.'];
        return back()->withNotify($notify);

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'nullable|email',
            'mobile' => 'nullable|min:10|max:10',
            'birth_date' => 'required|date',
            'civility' => 'required',
        ]);

        $companion = Companion::find($id);
        $companion->alias = $data['firstname'] . ' ' . $data['lastname'];
        $companion->civility = $data['civility'];
        $companion->birth_date = $data['birth_date'];

        $companion->mobile = isset($data['mobile']) ? $data['mobile'] : null;
        $companion->firstname =  $data['firstname'];
        $companion->lastname =  $data['lastname'];
        $companion->email = isset($data['email']) ?  strtolower(trim($data['email'])) : null;
        $companion->save();

        $notify[] = ['success', 'Données de votre compagnon de voyage modifiées avec succès.'];
        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Companion::where('user_id', auth()->id())->where('id', $id)->delete();
        $notify[] = ['success', 'Données de votre compagnon de voyage supprimées avec succès.'];
        return back()->withNotify($notify);
    }
}
