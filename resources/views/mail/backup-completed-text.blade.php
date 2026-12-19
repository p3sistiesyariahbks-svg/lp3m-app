Hello,

The latest backup was completed successfully.

@foreach ($details as $name => $value)
{!! $name !!}: {!! $value !!}
@endforeach

View Backups: {!! $url !!}

Regards,
{!! config('app.name') !!}
