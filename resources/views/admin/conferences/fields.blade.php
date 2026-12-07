@foreach (['title', 'description', 'speakers', 'date', 'time', 'address'] as $field)
    <div class="mb-3">
        <label class="form-label" for="{{ $field }}">
            {{ __(in_array($field, ['title', 'description']) ? 'management.'.$field : 'conference.'.$field) }}
        </label>

        @if ($field === 'description')
            <textarea class="form-control" id="{{ $field }}" name="{{ $field }}" rows="3" required>{{ old($field, $conference[$field] ?? '') }}</textarea>
        @else
            <input class="form-control" id="{{ $field }}" name="{{ $field }}"
                   type="{{ in_array($field, ['date', 'time']) ? $field : 'text' }}"
                   value="{{ old($field, $conference[$field] ?? '') }}" required>
        @endif

        @error($field)
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<button class="btn btn-primary">{{ __('admin.save') }}</button>
<a class="btn btn-outline-secondary" href="{{ route('admin.conferences.index') }}">{{ __('admin.cancel') }}</a>