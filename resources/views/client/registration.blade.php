@if (session()->has("registrations.$id.1"))
    <span class="text-success">{{ __('conference.registered') }}</span>
@else
    <form class="d-inline" method="POST" action="{{ route('client.register', $id) }}">
        @csrf
        <button class="btn btn-primary btn-sm">{{ __('conference.register') }}</button>
    </form>
@endif