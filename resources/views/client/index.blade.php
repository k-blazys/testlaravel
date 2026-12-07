@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('conference.upcoming') }}</h1>

    @forelse ($conferences as $id => $conference)
        <article class="card card-body mb-3">
            <h2 class="h5">{{ $conference['title'] }}</h2>
            <p>{{ $conference['date'] }} · {{ $conference['time'] }}</p>
            <div>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('client.show', $id) }}">
                    {{ __('conference.view') }}
                </a>
                @include('client.registration')
            </div>
        </article>
    @empty
        <p>{{ __('conference.empty') }}</p>
    @endforelse
@endsection