@extends('layouts.wrapper-admin', ['title' => 'User'])

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Editar Usuário</h1>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <row>
                    <div class="w-25">
                        <form method="post" action="{{ route('admin.user.update', $user->id) }}">
                            @csrf
                            @method('patch')
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Nome:</label>
                                    <input type="text" class="form-control" name="name"
                                           placeholder="Nome" value="{{ $user->name }}">
                                    @error('name')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>E-mail:</label>
                                    <input type="text" class="form-control" name="email"
                                           placeholder="E-mail" value="{{ $user->email }}">
                                    @error('email')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Selecione a Função:</label>
                                    <select name="role" class="form-control">
                                        <option value="administrator" {{ $user->isAdministrator() ? 'selected' : '' }}>Administrador</option>
                                        <option value="reader" {{ $user->isReader() ? 'selected' : '' }}>Leitor</option>
                                    </select>
                                    @error('role')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Biografia:</label>
                                    <textarea class="form-control" name="bio" placeholder="Breve descrição do perfil">{{ $user->bio }}</textarea>
                                    @error('bio')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group w-50">
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                            </div>
                            <input type="submit" class="btn btn-primary" value="Atualizar">
                        </form>
                    </div>
                </row>
            </div>
        </section>
    </div>
@endsection
