@component('mail::message')
Hello {{$user->name}},

@component('mail::button',['url' => url('reset' ,$user->remember_token)])

reset your password
@endcomponent

<p>In case you have any other problem, please contact us.</p>

Thanks,<br>
{{config('app.name')}}
@endcomponent