Hello,

Old backups could not be cleaned up.

{!! str($error)->squish() !!}

@foreach ($details as $name => $value)
{!! $name !!}: {!! $value !!}
@endforeach

View Backups: {!! $url !!}

Regards,
{!! config('app.name') !!}
