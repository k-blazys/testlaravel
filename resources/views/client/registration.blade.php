@if (in_array($id, $registeredIds))
    <span class="text-success">{{ __('conference.registered') }}</span>
@else
    <form class="d-inline" method="POST" action="{{ route('client.register', $id) }}">
        @csrf
        <button class="btn btn-primary btn-sm" type="submit">{{ __('conference.register') }}</button>
    </form>
@endif