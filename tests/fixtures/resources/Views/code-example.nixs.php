@nixscomponent('code-block')
@include('partials.navbar')
{{ $user->name }}
@if($user)
@nixscomponent('Alert', ['title' => 'Hello'])
@endnixscomponent
@endnixscomponent
