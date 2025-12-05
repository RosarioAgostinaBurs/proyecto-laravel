<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class BlogsController extends Controller
{
    public function index() 
    {
        $blogs = Blog::all(); 

        return view('blogs.index', [
            'blogs' => $blogs,
        ]);
    }


    public function show(int $id) 
    {
        $blog = Blog::findOrFail($id);

        return view('blogs.show', [
            'blog' => $blog
        ]);
    }


    public function create() 
    {
        return view('blogs.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'titulo' => ['required', 'min:3', 'max:100'],
            'contenido' => ['required', 'min:10']
        ],[
            'titulo.required' => 'El titulo es obligatorio.',
            'titulo.min' => 'El titulo debe tener al menos :min caracteres.',
            'titulo.max' => 'El titulo debe tener como máximo :max caracteres.',
            'contenido.required' => 'El contenido de la noticia es obligatorio.',
            'contenido.min' => 'El contenido de la noticia debe tener al menos :min caracteres.'
        ]);

        $data = $request->only(['titulo', 'contenido', 'cover_description']);

        $data['autor'] = Auth::user()->name;
        $data['fecha_publicacion'] = now();

        if($request->hasFile('cover')) 
        {
            $data ['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $blog = Blog::create($data);

        return to_route('blogs.index')->with('feedback.message', 'La noticia ' . $data['titulo'] . ' se agregó con éxito.');
    }


    public function edit(int $id) 
    {

        return view('blogs.edit', [
            'blog' => Blog::findOrFail($id),
        ]);
    }


    public function update(Request $request, int $id)
    {

        $request->validate([
            'titulo' => ['required', 'min:3', 'max:100'],
            'contenido' => ['required', 'min:10']
        ],[
            'titulo.required' => 'El titulo es obligatorio.',
            'titulo.min' => 'El titulo debe tener al menos :min caracteres.',
            'titulo.max' => 'El titulo debe tener como máximo :max caracteres.',
            'contenido.required' => 'El contenido de la noticia es obligatorio.',
            'contenido.min' => 'El contenido de la noticia debe tener al menos :min caracteres.'
        ]);

        $data = $request->only(['titulo', 'contenido', 'cover_description']);

        $blog = Blog::findOrFail($id);

        $oldCover = null;
        if($request->hasFile('cover')) 
        {
            $data['cover'] = $request->file('cover')->store('covers');
            $oldCover = $blog->cover;
        }

        $blog->update($data);

        if($oldCover !== null && Storage::exists($oldCover))
        {
            Storage::delete($oldCover);
        }

        return to_route('blogs.index')->with('feedback.message', 'La noticia ' . $data['titulo'] . ' se editó con éxito.');
    }


    public function delete(int $id) 
    {
        return view('blogs.delete', [
            'blog' => Blog::findOrFail($id),
        ]);
    }


    public function destroy(int $id) 
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        if($blog->cover !== null && Storage::exists($blog->cover))
        {
            Storage::delete($blog->cover);
        }

        return to_route('blogs.index')->with('feedback.message', 'La noticia ' . $blog->titulo . ' se eliminó con éxito.');
    }
}
