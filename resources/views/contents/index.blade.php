<div>
    <h1> Content Management System</h1>
    <h2>Content</h2>
    <h1>Languages</h1>
    @foreach ($languages as $language)
        <tr>
            <td>{{ $language->name }}</td>
        </tr>
    @endforeach

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Language</th>
            <th>Translated ID</th>
        </tr>
        @foreach ($content as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->language_id }}</td>
                <td>{{ $item->translated_id }}</td>
            </tr>
        @endforeach
    </table>
</div>
