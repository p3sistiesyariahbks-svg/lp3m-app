Hello,

The latest backup could not be completed.

{!! str($error)->squish() !!}

@foreach ($details as $name => $value)
{!! $name !!}: {!! $value !!}
@endforeach

View Backups: {!! $url !!}

Regards,
{!! config('app.name') !!}
