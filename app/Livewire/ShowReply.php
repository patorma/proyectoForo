<?php

namespace App\Livewire;

use App\Models\Reply;
use Livewire\Component;

class ShowReply extends Component
{  //propiedades
    public Reply $reply;//esperamos una respuesta
    public $body = '';
    public $is_creating = false;
    public $is_editing = false;
    //métodos que se activaran si una variable cambia dinamicamente
       public function updatedIsCreating(){

        $this->is_editing = false;
        $this->body = '';
    }
    public function updatedIsEditing(){

        $this->authorize('update',$this->reply);
        $this->is_creating = false;
        $this->body = $this->reply->body;
    }
   //método de actualización 
    public function updateReply(){

        $this->authorize('update',$this->reply);
        //validate validar que no este vacio
        $this->validate(['body'=> 'required']);
        //update
        $this->reply->update(['body' => $this->body ]);
        //refresh
        $this->is_editing = false;

    }
    public function postChild(){
        // se evita multiples niveles de respuesta
        //revisa el nivel de jerarquia
        if(! is_null($this->reply->reply_id)) return;
        //validate validar que no este vacio
        $this->validate(['body'=> 'required']);
        //create
        //al usuario autenticado se registre esa relacuion
        //se crea incluyendoa  la respuesta padre
        //se crea con el id del usuario autenticado
        auth()->user()->replies()->create([
            'reply_id' => $this->reply->id,
            'thread_id' => $this->reply->thread->id,
            'body' => $this->body
        ]);
        //refresh
        $this->is_creating = false;
        $this->body = '';

    }

    public function render()
    {
        return view('livewire.show-reply');
    }
}
