@extends('layouts.app')

@section('content')
    <h1>{{ __('site.title') }}</h1>
    <p>{{ __('site.student') }} · {{ __('site.group') }}</p>

    <div class="d-flex flex-wrap gap-2">
        @if (auth()->user()->hasRole('client'))
            <a class="btn btn-primary" href="{{ route('client.index') }}">{{ __('site.client') }}</a>
        @endif
        @if (auth()->user()->hasRole('employee'))
            <a class="btn btn-primary" href="{{ route('employee.index') }}">{{ __('site.employee') }}</a>
        @endif
        @if (auth()->user()->hasRole('admin'))
            <a class="btn btn-primary" href="{{ route('admin.index') }}">{{ __('site.admin') }}</a>
        @endif
    </div>
@endsection