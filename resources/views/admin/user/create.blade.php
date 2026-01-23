@extends('layouts.wrapper-admin', ['title' => 'User'])

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Adicionar usuário</h1>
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
                        <form method="post" action="{{ route('admin.user.store') }}">
                            @csrf
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Digite o nome do usuário:</label>
                                    <input type="text" class="form-control" name="name"
                                           placeholder="Nome do usuário">
                                    @error('name')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Digite o e-mail do usuário:</label>
                                    <input type="text" class="form-control" name="email"
                                           placeholder="Email">
                                    @error('email')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Senha:</label>
                                    <input type="password" class="form-control" name="password"
                                           placeholder="Senha">
                                    @error('password')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Digite a função do usuário:</label>
                                    <select name="role" class="form-control">
                                        <option value="administrator">Administrador</option>
                                        <option value="reader">Leitor</option>
                                    </select>
                                    @error('role')
                                    <div class="text-danger">Este campo é obrigatório</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-body pl-0">
                                <div class="form-group">
                                    <label>Biografia (Opcional):</label>
                                    <textarea class="form-control" name="bio" placeholder="Breve descrição do perfil"></textarea>
                                    @error('bio')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <input type="submit" class="btn btn-primary" value="Adicionar">
                        </form>
                    </div>
                </row>
            </div>
        </section>
    </div>
@endsection
