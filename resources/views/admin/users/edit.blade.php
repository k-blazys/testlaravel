@extends('layouts.app')

@section('content')
    <h1>{{ __('admin.edit_user') }}</h1>

    <form method="POST" action="{{ route('admin.users.update', $id) }}" novalidate>
        @csrf
        @method('PUT')

        @foreach (['first_name', 'last_name', 'email'] as $field)
            <div class="mb-3">
                <label class="form-label" for="{{ $field }}">{{ __('admin.'.$field) }}</label>
                <input class="form-control" id="{{ $field }}" name="{{ $field }}"
                       type="{{ $field === 'email' ? 'email' : 'text' }}"
                       value="{{ old($field, $user[$field]) }}" required>
                @error($field)
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        <button class="btn btn-primary">{{ __('admin.save') }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">{{ __('admin.cancel') }}</a>
    </form>
@endsection