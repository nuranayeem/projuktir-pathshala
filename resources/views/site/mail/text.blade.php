{!! $texts['hello'] !!}

{!! $texts['text'] !!}

@foreach ($rows as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach

{!! $texts['button'] !!}: {!! $link !!}

{!! $texts['note'] !!}
