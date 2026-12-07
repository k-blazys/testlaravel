@extends('layouts.app')

@section('content')
    <h1>{{ __('management.create') }}</h1>

    <form method="POST" action="{{ route('admin.conferences.store') }}" novalidate>
        @csrf
        @include('admin.conferences.fields')
    </form>
@endsection