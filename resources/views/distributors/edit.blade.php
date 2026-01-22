@extends('base')

@section('title', 'Edit Distributor')

@section('content')
<form action="{{ route('distributors.update', $distributor) }}" method="post">
  @csrf
  @method('PUT')

  <table>
    <tbody>
      <x-form-text-field name="name" label="Distributor Name" :value="$distributor->name" />
      <x-form-text-field name="city" label="City" :value="$distributor->city" />
      <x-form-text-field name="state" label="State/Region" :value="$distributor->state" />
      <x-form-select-field
        name="country"
        label="Country"
        :options="[
          'australia' => 'Australia',
          'netherland' => 'The Netherland',
        ]"
      />
      <x-form-text-field name="phone" label="Phone" :value="$distributor->phone" />
      <x-form-text-field name="email" label="Email" :value="$distributor->email" />
    </tbody>
  </table>

  <button type="submit" class="mt-4 px-4 bg-neutral-200 hover:bg-neutral-300 border">Update</button>
</form>
@endsection
