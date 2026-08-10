@extends('layouts.frontend')

{{--
    Every CMS page renders through here. The controller has already turned the
    page's blocks into HTML via the DynamicBlockLoader; we just drop it in.
    Meta tags come from $page inside the layout.
--}}
@section('content')
    {!! $blocks !!}
@endsection
