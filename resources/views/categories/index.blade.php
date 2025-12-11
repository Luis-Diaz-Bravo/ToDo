<x-app-layout>
    <div class="container">
        <h1>Categorías</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Nueva Categoría</a>
        <ul>
            @foreach ($categories as $category)
            <li>
                <a href="{{ route('categories.edit', $category) }}">{{$category->name }}</a>
            </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
