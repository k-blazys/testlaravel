@extends('layouts.app')

@section('content')
    <h1>{{ __('management.edit') }}</h1>

    <form method="POST" action="{{ route('admin.conferences.update', $id) }}" novalidate>
        @csrf
        @method('PUT')
        @include('admin.conferences.fields')
    </form>
@endsection