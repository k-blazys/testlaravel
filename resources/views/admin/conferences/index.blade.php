@extends('layouts.app')

@section('content')
    <h1>{{ __('admin.conferences') }}</h1>
    <ul class="list-group mb-3">
        @foreach ($conferences as $conference)
            <li class="list-group-item">{{ $conference['title'] }} · {{ $conference['date'] }}</li>
        @endforeach
    </ul>
    <a href="{{ route('admin.index') }}">{{ __('admin.dashboard') }}</a>
@endsection