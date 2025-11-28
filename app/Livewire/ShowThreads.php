<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Thread;

use Livewire\Component;

class ShowThreads extends Component
{
    public $search = '';
    public $category = '';

    //se va a buscar por un click
  //este método sirve para asignar valor a la propiedad
    public function filterByCategory($category){
      $this->category = $category;
    }
    public function render()
    {

        $categories = Category::get();//withCount contar registros
        //haz una consulta contando cuantas respuestas tengo
        $threads = Thread::query();
        $threads->where('title','like',"%$this->search%");

        if($this->category){//hace alusion al category definido con ''
           $threads->where('category_id',$this->category);
        }

        $threads->with('user','category');

        $threads->withCount('replies');
        $threads->latest(); //los muestra cronologicamente
        return view('livewire.show-threads',[
            'categories'=> $categories,
            'threads'=> $threads->get()
        ]);

    }
}
