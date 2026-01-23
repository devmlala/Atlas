@extends('layouts.wrapper-admin', ['title' => $post->title])

@section('content')
    <h1>Informações do Post</h1>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tbody>
            <tr>
                <td>ID</td>
                <td>{{ $post->id }}</td>
            </tr>
            <tr>
                <td>Title</td>
                <td>{{ $post->title }}</td>
            </tr>
            <tr>
                <td>Categorias</td>
                <td>
                    @foreach($post->categories as $category)
                        {{ $category->title }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </td>
            </tr>
            <tr>
                <td>Imagem de Capa</td>
                <td>
                    @if($post->preview_image)
                        <img src="{{ asset('storage/' . $post->preview_image) }}" alt="preview_image" class="w-50">
                    @endif
                </td>
            </tr>
            <tr>
                <td>Imagem Principal</td>
                <td>
                    @if($post->main_image)
                        <img src="{{ asset('storage/' . $post->main_image) }}" alt="main_image" class="w-50">
                    @endif
                </td>
            </tr>
            <tr>
                <td>Criado em</td>
                <td>{{ $post->created_at }}</td>
            </tr>
            <tr>
                <td>Atualizado em</td>
                <td>{{ $post->updated_at }}</td>
            </tr>
            </tbody>
        </table>
    </div>

@endsection
