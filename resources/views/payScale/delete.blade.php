<form method="POST" action="/pay-scales/{{ $payScale->id }}">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
