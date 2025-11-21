<?php

namespace App\Livewire;

use App\Models\Thread;
use Livewire\Component;

class ShowThread extends Component
{
    //la búsqueda de $thread se hace automaticamente es implicita
    public Thread $thread;
    public $body = '';
    public function postReply(){
        //validate
        $this->validate(['body'=> 'required']);
        //create
        //al usuario autenticado se registre esa relacuion
        auth()->user()->replies()->create([
           'thread_id' => $this->thread->id,
            'body' => $this->body
        ]);
        //refresh
        $this->body = '';

    }
    public function render()
    {
        return view('livewire.show-thread',[
            'replies' => $this->thread
                ->replies()
                ->whereNull('reply_id')
                ->get()     //envia a todas las respuestas que pertenezca a esta pregunta
        ]);
    }
}
