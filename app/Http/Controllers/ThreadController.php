<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Thread;
use Illuminate\Http\Request;

class ThreadController extends Controller
{   //se necesita formulario para visualixar los datos y para editar
    public function edit(Thread $thread){
        $categories =  Category::get();
        /**Mostrar el formulario de edición de un "thread".
         Enviar el thread cargado + todas las categorías a la vista. */
       //compact('categories','thread')  que quiero editar y las categorias
       //el controlador trabaja con una vista importa las categorias y
       //trabaja con la pregunta que se quiere editar
        return view('thread.edit',compact('categories','thread'));
    }
}
