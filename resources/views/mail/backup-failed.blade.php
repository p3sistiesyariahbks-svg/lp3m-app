<x-mail::message>
# Hello,

The latest backup could not be completed.

<x-mail::panel>
{{ str($error)->squish() }}
</x-mail::panel>

@if ($details->isNotEmpty())
<x-mail::table>
| Detail | Value |
| :----- | :---- |
@foreach ($details as $name => $value)
| {{ $name }} | {{ $value }} |
@endforeach
</x-mail::table>
@endif

<x-mail::button :url="$url">
View
</x-mail::button>

Regards,<br>
{{ config('app.name') }}

<x-slot:subcopy>
If you're having trouble clicking the "View" button, copy and paste the URL below
into your web browser: <span class="break-all">[{{ $url }}]({{ $url }})</span>
</x-slot:subcopy>
</x-mail::message>
