@extends('layouts.app')

@section('content')
    <h1>{{ $conference['title'] }}</h1>
    <p>{{ $conference['description'] }}</p>

    <dl>
        @foreach (['speakers', 'date', 'time', 'address'] as $field)
            <dt>{{ __('conference.'.$field) }}</dt>
            <dd>{{ $conference[$field] }}</dd>
        @endforeach
    </dl>

    <h2 class="h5">{{ __('employee.participants') }}</h2>
    <ul>
        @forelse ($participants as $name)
            <li>{{ $name }}</li>
        @empty
            <li>{{ __('employee.none') }}</li>
        @endforelse
    </ul>

    <a href="{{ route('employee.index') }}">{{ __('conference.back') }}</a>
@endsection