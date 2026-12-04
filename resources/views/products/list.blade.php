@extends('layout')
@section('title', 'liste des utilisateurs')

@section('contenu')
    <h1>liste des produits</h1>

    @if (session('success'))
        <p class="alert alert-success">
            {!! session('success') !!}
        </p>
    @endif


    <table class="table table-striped">
        <tr>
            <th>id</th>
            <th>title</th>
            <th>price</th>
            <th>actions</th>
        </tr>
        @foreach ($prods as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->title }}</td>
                <td>{{ $p->price }}</td>
                <td>
                    <a href="/products/edit/{{ $p->id }}">modifier</a>
                    
                    <form action="/products/delete/{{ $p->id }}" method="POST">
                        @csrf
                        @method("delete")
                        <button type="submit">supprimer </button>
                    </form>
                </td>
            </tr>
        @endforeach

    </table>
@endsection
