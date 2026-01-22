@extends('base')

@section('title', 'Catalogue')

@section('content')
<table>
  <thead>
    <tr>
      <th>Distributor Name</th>
      <th>City</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    @foreach ($distributors as $distributor)
      <tr>
        <td class="py-1">
          {{ $distributor->name }}
        </td>
        <td class="py-1 pl-4">
          {{ $distributor->city }}
        </td>
        <td class="py-1 pl-4">
          [<a
            href="{{ route('distributors.edit', $distributor) }}"
            class="underline"
          >
            Edit
          </a>]
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<p class="mt-4">
  [<a
    href="{{ route('distributors.create') }}"
    class="underline"
  >
    Add
  </a>]
</p>
@endsection
