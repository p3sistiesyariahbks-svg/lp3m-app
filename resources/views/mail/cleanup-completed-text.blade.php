Hello,

Old backups were cleaned up successfully.

@foreach ($details as $name => $value)
{!! $name !!}: {!! $value !!}
@endforeach

View Backups: {!! $url !!}

Regards,
{!! config('app.name') !!}
