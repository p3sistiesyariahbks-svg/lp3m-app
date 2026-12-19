Hello {!! $registration->user->name !!},

Your registration for {!! $registration->period->name !!} was marked as {!! $registration->status->getLabel() !!}.

View Registration: {!! $url !!}

Regards,
{!! config('app.name') !!}
