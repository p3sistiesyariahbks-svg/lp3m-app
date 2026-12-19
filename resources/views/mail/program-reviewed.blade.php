<x-mail::message>
# Hello {{ $program->user->name }},

"{{ $program->theme }}" was marked as {{ $program->status->getLabel() }}.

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
