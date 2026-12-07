@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('employee.all') }}</h1>

    <div class="list-group">
        @forelse ($conferences as $id => $conference)
            <a class="list-group-item list-group-item-action"
               href="{{ route('employee.show', $id) }}">
                <strong>{{ $conference['title'] }}</strong><br>
                {{ $conference['date'] }} · {{ $conference['time'] }}
            </a>
        @empty
            <p>{{ __('employee.empty') }}</p>
        @endforelse
    </div>
@endsection