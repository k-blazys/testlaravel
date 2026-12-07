@extends('layouts.app')

@section('content')
    <h1>{{ __('site.title') }}</h1>
    <p>{{ __('site.student') }} · {{ __('site.group') }}</p>

    <h2 class="h5 mt-4">{{ __('site.choose_role') }}</h2>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ url('/client') }}">{{ __('site.client') }}</a>
        <a class="btn btn-primary" href="{{ url('/employee') }}">{{ __('site.employee') }}</a>
        <a class="btn btn-primary" href="{{ url('/admin') }}">{{ __('site.admin') }}</a>
    </div>
@endsection