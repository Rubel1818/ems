@extends('section.layout')
@section('content')
    <form method="POST" action="{{ route('sections.destroy', $section->id) }}">
        @csrf
        @method('DELETE')

        <button type="submit" onclick="return confirm('Are you sure?')">
            Delete
        </button>
    </form>
@endsection
