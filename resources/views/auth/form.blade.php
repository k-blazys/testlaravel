@extends('layouts.app')

@section('content')
<div class="col-md-6 col-lg-5">
    <h1 class="mb-4">{{ $register ? __('account.register') : __('account.login') }}</h1>

    <form method="POST" action="{{ route($register ? 'register.store' : 'login.store') }}">
        @csrf

        @if ($register)
            @foreach (['name', 'last_name'] as $field)
                <div class="mb-3">
                    <label class="form-label" for="{{ $field }}">{{ __('account.' . $field) }}</label>
                    <input class="form-control" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" required>
                    @error($field)<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            @endforeach
        @endif

        <div class="mb-3">
            <label class="form-label" for="email">{{ __('account.email') }}</label>
            <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">{{ __('account.password') }}</label>
            <input class="form-control" id="password" type="password" name="password" required>
            @error('password')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        @if ($register)
            <div class="mb-3">
                <label class="form-label" for="password_confirmation">{{ __('account.confirm') }}</label>
                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
        @endif

        <button class="btn btn-primary" type="submit">
            {{ $register ? __('account.register') : __('account.login') }}
        </button>
        <a class="btn btn-link" href="{{ route($register ? 'login' : 'register') }}">
            {{ $register ? __('account.login') : __('account.register') }}
        </a>
    </form>
</div>
@endsection