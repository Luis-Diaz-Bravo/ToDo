<x-app-layout>
    <div class="container">
        <h1>Nueva Categoría</h1>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div>
                <label for="name">Nombre de la Categoría:</label>
                <input type="text" name="name" required>
            </div>
            <button type="submit">Guardar</button>
        </form>
    </div>
</x-app-layout>
