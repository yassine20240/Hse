
@foreach ($category->subcategories as $sub)
    <div>
        <a href="{{ route('subcategory.show', $sub->id) }}">
            {{ $sub->name }}
        </a>
    </div>
@endforeach

