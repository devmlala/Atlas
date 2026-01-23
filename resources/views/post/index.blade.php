@extends('layouts.wrapper', ['title' => 'Atlas'])

@section('content')
<div class="container-lg">

    @include('post.index.latest_posts')
    @include('post.index.liked_posts')

@endsection
