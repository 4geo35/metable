@if ($meta->image)
    <meta property="og:image" content="{{ route("thumb-img", ["template" => "social-meta", "filename" => $meta->image->file_name]) }}">
@elseif($meta->name == 'title' && !$meta->property)
    <title>{{ $meta->content }}</title>
@else
    <meta content="{{ $meta->content }}" @if ($meta->property) property="{{ $meta->property }}"  @elseif ($meta->name) name="{{ $meta->name }}" @endif>
@endif
