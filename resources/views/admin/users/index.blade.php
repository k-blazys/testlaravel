@extends('layouts.app')

@section('content')
    <h1>{{ __('admin.users') }}</h1>

    @if (session('success'))
        <p class="alert alert-success">{{ session('success') }}</p>
    @endif

    <ul class="list-group mb-3">
        @foreach ($users as $id => $user)
            <li class="list-group-item">
                <strong>{{ $user['first_name'] }} {{ $user['last_name'] }}</strong>
                · {{ $user['email'] }}
                <a class="ms-2" href="{{ route('admin.users.edit', $id) }}">{{ __('admin.edit') }}</a>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('admin.index') }}">{{ __('admin.dashboard') }}</a>
@endsection