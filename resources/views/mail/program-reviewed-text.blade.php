Hello {!! $program->user->name !!},

"{!! $program->theme !!}" was marked as {!! $program->status->getLabel() !!}.

View Program: {!! $url !!}

Regards,
{!! config('app.name') !!}
