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

    @include('client.registration')

    <p class="mt-3"><a href="{{ route('client.index') }}">{{ __('conference.back') }}</a></p>
@endsection