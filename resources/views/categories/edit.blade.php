<x-app-layout>
    <div class="container">
        <h1>Editar Categoría</h1>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="name">Nombre de la Categoría:</label>
                <input type="text" name="name" value="{{ $category->name }}" required>
            </div>
            <button type="submit">Actualizar</button>
        </form>
    </div>
</x-app-layout>
