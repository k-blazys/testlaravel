@extends('layouts.app')

@section('content')
    <h1>{{ __('admin.conferences') }}</h1>
    <a class="btn btn-primary mb-3" href="{{ route('admin.conferences.create') }}">
        {{ __('management.create') }}
    </a>

    @if (session('success'))
        <p class="alert alert-success">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alert alert-danger">{{ session('error') }}</p>
    @endif

    <ul class="list-group mb-3">
        @foreach ($conferences as $id => $conference)
            <li class="list-group-item">
                <strong>{{ $conference['title'] }}</strong> · {{ $conference['date'] }}

                <a class="btn btn-outline-primary btn-sm ms-2" href="{{ route('admin.conferences.edit', $id) }}">
                    {{ __('admin.edit') }}
                </a>

                @if ($conference['date'].' '.$conference['time'] >= $currentTime)
                    <form class="d-inline" method="POST" action="{{ route('admin.conferences.destroy', $id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">{{ __('management.delete') }}</button>
                    </form>
                @else
                    <span class="text-muted ms-2">{{ __('management.past') }}</span>
                @endif
            </li>
        @endforeach
    </ul>

    <a href="{{ route('admin.index') }}">{{ __('admin.dashboard') }}</a>
@endsection