{!! $texts['hello'] !!}

{!! $texts['text'] !!}

@foreach ($rows as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach
@foreach ($steps as $step)
{{ $loop->iteration }}. {!! $step !!}
@endforeach

{!! $texts['button'] !!}: {!! $link !!}

{!! $texts['note'] !!}

{!! $texts['help'] !!} {{ config('website.phone') }}
{!! $website !!}
