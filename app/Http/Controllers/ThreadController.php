<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Thread;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ThreadController extends Controller

{
    //se debe incluir desde laravel 11 para usar en laravel authorize
     use AuthorizesRequests;
    //se necesita formulario para visualixar los datos y para editar
    //el metodo de editar mediante un formulario
    public function edit(Thread $thread){
        $this->authorize('update',$thread);
        $categories =  Category::get();
        /**Mostrar el formulario de edición de un "thread".
         Enviar el thread cargado + todas las categorías a la vista. */
       //compact('categories','thread')  que quiero editar y las categorias
       //el controlador trabaja con una vista importa las categorias y
       //trabaja con la pregunta que se quiere editar
        return view('thread.edit',compact('categories','thread'));
    }
    public function update(Request $request,Thread $thread){

        $this->authorize('update',$thread);
        //primero se valida
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'body' => 'required',
        ]);
        //actualiza a la pregunta que estoy recibiendo
        $thread->update($request->all());
        //se va a lq vista
        return redirect()->route('thread',$thread);
    }
    public function create(Thread $thread){
        $categories =  Category::get();

        return view('thread.create',compact('categories','thread'));
    }
    public function store(Request $request){
       //primero se valida
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'body' => 'required',
        ]);
        //actualiza a la pregunta que estoy recibiendo
        auth()->user()->threads()->create($request->all());
        //se va a lq vista
        return redirect()->route('dashboard');
    }
}
