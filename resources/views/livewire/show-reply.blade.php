<div>
        <div class="rounded-md bg-gradient-to-r from-slate-800 to-slate-900 hover:to-slate-800  mb-4">
            <div class="p-4 flex gap-4"><!--se configura a nivel de estructura-->
                <div><!--se ve si una pregunta pertenece a un usuario-->
                    <img src="{{ $reply->user->avatar() }}" alt="{{ $reply->user->name }}" class="rounded-md">
                </div>
                <div class="w-full">

                    <p class="mb-2 text-blue-600 font-semibold text-xs">
                        {{ $reply->user->name }} <!--el nombre del usuario que creo la respuesta-->
                    </p>
                    <!--si se esta editando la respuesta desaparece sino aparace-->
                     @if($is_editing) <!--si es true se crea el formulario para editar una respuesta a una respuesta-->
                    <form wire:submit.prevent="updateReply"  class="mt-4"> <!--prevent para que la pagina no recarga-->
                        <!--con defer evitamos el bloqueo del renderizado de la pagina web mientras se hace la descraga de alguna informacion-->
                        <input
                            type="text"
                            placeholder="Escribe una respuesta"
                            class="bg-slate-800 border-1 border-slate-900 rounded-md w-full p-3 text-white/60 text-xs"
                            wire:model="body"
                        >
                    </form>
                     @else
                        <p class="text-white/60  text-xs"> {{ $reply->body }}</p>
                     @endif


                     @if($is_creating) <!--si es true se crea el formulario de crear una respuesta a una respuesta-->
                    <form wire:submit.prevent="postChild"  class="mt-4"> <!--prevent para que la pagina no recarga-->
                        <!--con defer evitamos el bloqueo del renderizado de la pagina web mientras se hace la descraga de alguna informacion-->
                        <input
                            type="text"
                            placeholder="Escribe una respuesta"
                            class="bg-slate-800 border-1 border-slate-900 rounded-md w-full p-3 text-white/60 text-xs"
                            wire:model="body"
                        >
                    </form>
                     @endif  <!---$toggle(  significa  es palanca , switch activador se cambia el valor de una variable booleana en js-->
                    <p class="mt-4 text-white/60 text-xs  flex gap-2 justify-end">
                        @if(is_null($reply->reply_id))<!--significa que es una repuesta principal-->
                        <a wire:click.prevent="$toggle('is_creating')" class="hover:text-white">Responder</a>
                        @endif

                        @can('update',$reply)
                        <a wire:click.prevent="$toggle('is_editing')"  class="hover:text-white">Editar</a>
                        @endcan
                    </p>
                </div>
            </div>
        </div>
       <!---Esta respuesta puede tener respuestas hijas-->
        @foreach($reply->replies as $item)
            <div class="ml-8">
                @livewire('show-reply',['reply' => $item],key('reply-'.$item->id))
            </div>
         @endforeach
</div>

