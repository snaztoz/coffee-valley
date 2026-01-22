@extends('base')

@section('title', 'Home')

@section('content')
<h2 class="font-bold">Bean of the day</h2>
<p>{{ $bean->name }}</p>

<h2 class="mt-4 font-bold">Sale price</h2>
<p>${{ $bean->price / 100 }}.00</p>

<h2 class="mt-4 font-bold">Description</h2>
<p>{{ $bean->description }}</p>
@endsection
