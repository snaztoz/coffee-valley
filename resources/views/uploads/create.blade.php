@extends('base')

@section('title', 'Upload')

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

<form action="{{ route('uploads.store') }}" method="post" enctype="multipart/form-data" class="mt-4">
  @csrf

  <table>
    <tbody>
      <x-form-text-field name="title" label="Title" />
      <x-form-file-field name="file" label="Document File" />
      <x-form-text-field name="author" label="Author" />
    </tbody>
  </table>

  <button type="submit" class="mt-4 px-4 bg-neutral-200 hover:bg-neutral-300 border">Upload</button>
</form>
@endsection
