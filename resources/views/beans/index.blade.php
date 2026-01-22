@extends('base')

@section('title', 'Catalogue')

@section('content')
<table class="w-full">
  <thead>
    <tr>
      <th>Bean</th>
      <th>Description</th>
      <th>Price/Unit</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($beans as $bean)
      <tr>
        <td class="py-1">
          {{ $bean->name }}
        </td>
        <td class="py-1 pl-4">
          {{ $bean->description }}
        </td>
        <td class="py-1 pl-4 text-center">
          ${{ $bean->price / 100 }}.00
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
