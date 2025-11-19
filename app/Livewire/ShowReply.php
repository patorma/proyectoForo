<?php

namespace App\Livewire;

use App\Models\Reply;
use Livewire\Component;

class ShowReply extends Component
{
    public Reply $reply;//esperamos una respuesta

    public function render()
    {
        return view('livewire.show-reply');
    }
}
