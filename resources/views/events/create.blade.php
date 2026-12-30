<h1>Nieuw event</h1>

@foreach($errors->all() as $error)
    <p>{{ $error }}</p>
@endforeach

<form action="/events" method="POST">
    @csrf

    <p>Titel: <input type="text" name="title"></p>
    <p>Beschrijving: <textarea name="description"></textarea></p>
    <p>Stad: <input type="text" name="city"></p>
    <p>Datum en tijd: <input type="datetime-local" name="starts_at"></p>
    <p>Categorie:
        <select name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </p>

    <button type="submit">Opslaan</button>
</form>
