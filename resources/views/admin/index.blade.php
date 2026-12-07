@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('admin.dashboard') }}</h1>
    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="{{ route('admin.users.index') }}">
            {{ __('admin.users') }}
        </a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.conferences.index') }}">
            {{ __('admin.conferences') }}
        </a>
    </div>
@endsection