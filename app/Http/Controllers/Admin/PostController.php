<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @returnIlluminate\Contracts\\View
     */
    public function index()
    {
        $pageTitle = 'Gestion des Compagnies';
        $emptyMessage = 'No data found! ';
        $posts = Post::all();
        return view('admin.post.list', compact('pageTitle', 'emptyMessage', 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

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
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'required|image',
        ]);

        $post = new Post();
        $post->title = $data['title'];
        $post->description = isset($data['description']) ? $data['description'] : null;

        if (!file_exists(public_path('assets/posts')))
        mkdir(public_path('assets/posts'), 0755, true);

        $filename = uniqid() . time() . '.' . $data['image']->getClientOriginalExtension();
        $path = public_path('assets/posts') . "/" . $filename;

        $image = \Image::make($data['image'])->save($path);

        $post->image = env('APP_ENV') == 'production' ? 'car/public/assets/posts/' . $filename : 'assets/posts/' . $filename;

        $post->save();

        $notify[] = ['success', 'Poste ajouté avec succès.'];
        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,  $post)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
        ]);

        $post = Post::find($post);
        $post->title = $data['title'];
        $post->description = isset($data['description']) ? $data['description'] : null;

        if(isset($data['image'])) {
            $filename = uniqid() . time() . '.' . $data['image']->getClientOriginalExtension();
            $path = public_path('assets/posts') . "/" . $filename;

            $image = \Image::make($data['image'])->save($path);

            $post->image = env('APP_ENV') == 'production' ? 'car/public/assets/posts/' . $filename : 'assets/posts/' . $filename;
        }
        $post->save();

        $notify[] = ['success', 'Poste modifié avec succès.'];
        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function destroy( $post)
    {
        $post = Post::find($post);
        $post->delete();

        $notify[] = ['success', 'Poste supprimé avec succès.'];
        return back()->withNotify($notify);
    }
}
