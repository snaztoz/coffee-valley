@extends('base')

@section('title', 'Create Distributor')

@section('content')

{{-- @if ($errors->any()) --}}
  <div class="py-2 px-4 bg-red-100 border border-red-200">
    <p>Foo</p>
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
{{-- @endif --}}

<form action="{{ route('distributors.store') }}" method="post" class="mt-4">
  @csrf

  <table>
    <tbody>
      <x-form-text-field name="name" label="Distributor Name" />
      <x-form-text-field name="city" label="City" />
      <x-form-text-field name="state" label="State/Region" />
      <x-form-select-field
        name="country"
        label="Country"
        :options="[
          'australia' => 'Australia',
          'netherland' => 'The Netherland',
        ]"
      />
      <x-form-text-field name="phone" label="Phone" />
      <x-form-text-field name="email" label="Email" />
    </tbody>
  </table>

  <button type="submit" class="mt-4 px-4 bg-neutral-200 hover:bg-neutral-300 border">Add</button>
</form>
@endsection
