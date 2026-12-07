<div>
    <form action="{{ route('languages.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Name">
        <button type="submit">Submit</button>
    </form>
</div>
