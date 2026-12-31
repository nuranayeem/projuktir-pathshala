{!! $texts['subject'] !!}

@if (! $letter)
{!! implode('', $hello) !!}

@endif
{!! $texts['text'] !!}

@foreach ($rows as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach
@foreach ($steps as $step)
{{ $number($loop->iteration) }}. {!! $step !!}
@endforeach

@if ($letter)
{!! $letter['signature'] !!}
@if ($letter['quote'])

> {!! $letter['title'] !!}
> {!! str_replace("\n", "\n> ", $letter['quote']) !!}
@endif
@else
{!! $texts['button'] !!}: {!! $link !!}
@endif

@isset($texts['note'])
{!! $texts['note'] !!}

@endisset
@if ($ways)
{!! $texts['help'] !!}
@foreach ($ways as $way)
{!! $way['title'] !!}: {!! $way['text'] !!}
@endforeach

@endif
{!! config('mail.from.name') !!}
{!! $website !!}
