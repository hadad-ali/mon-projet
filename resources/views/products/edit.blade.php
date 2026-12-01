@extends('layout')

@section('contenu')
    <h1>Modifier Produit</h1>
    <form action="/update/{{ $prod->id }}" method="POST">

        @method("put")
        <label for="">titre : </label>
        <input type="text" name="tt" value="{{ $prod->title }}"> <br>
        <label for="">prix : </label>
        <input type="number" name="pp" value="{{ $prod->price }}"> <br>
        {{-- <input type="hidden" name="id" value="{{ $prod->id }}"> <br> --}}

        <input type="submit" value="Enregistrer">
    </form>
@endsection
