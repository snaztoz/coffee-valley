@extends('base')

@section('title', 'Login')

@section('content')
@if ($errors->any())
  <div class="py-2 px-4 bg-red-100 border border-red-200">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="/login" method="post" class="mt-4">
  @csrf

  <table>
    <tbody>
      <x-form-text-field name="identifier" label="User ID" />
      <x-form-text-field name="password" label="Password" type="password" />
    </tbody>
  </table>

  <button type="submit" class="mt-4 px-4 bg-neutral-200 hover:bg-neutral-300 border">Login</button>
</form>
@endsection
