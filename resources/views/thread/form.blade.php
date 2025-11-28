<div><!--capitalize para que la primera letra categoria este con mayuscula-->
    <select name="category_id"
        class="bg-slate-800 border-1 border-slate-900 rounded-md w-full p-3 text-white/60 text-xs capitalize mb-4">
        <option value="">Seleccionar categoria</option>

        @foreach ($categories as $category)
            <option
                value="{{ $category->id }}"

                @if (old('category_id',$thread->category_id) == $category->id)
                selected
                @endif>{{ $category->name }}
            </option>
        @endforeach
    </select>
    <input
        type="text"
        name="title"
        placeholder="Titulo"
        class="bg-slate-800 border-1 border-slate-900 rounded-md w-full p-3 text-white/60 text-xs mb-4"
        value="{{ old('title',$thread->title) }}"
    ><!-- old() trabaja con lo que recuperes,que se llama body y si no tienes nada coloca el valor que vas a editar-->
    <textarea
        name="body"
        rows="10"
        placeholder="Descripción del problema"
        class="bg-slate-800 border-1 border-slate-900 rounded-md w-full p-3 text-white/60 text-xs mb-4"
    >{{ old('body',$thread->body) }}</textarea>
</div>
