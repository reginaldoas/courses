@extends('layout.app')
@section('title','Cadastro de Usuário')

@section('content')
    <p>Formulário</p>
    <form action="{{ route('salvar') }}" method="post">
        {{ csrf_field() }}
        <div class="field">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}" />

            @if($errors->has('nome'))
                @foreach($errors->get('nome') as $erro)
                    <strong class="erro">{{ $erro }}</strong>
                @endforeach
            @endif
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="text" name="email" id="email" value="{{ old('email') }}" />

            @if($errors->has('email'))
                @foreach($errors->get('email') as $erro)
                    <strong class="erro">{{ $erro }}</strong>
                @endforeach
            @endif
        </div>
        <div class="field">
            <label for="pass">Senha</label>
            <input type="password" name="senha" id="pass" value="{{ old('senha') }}" />

            @if($errors->has('senha'))
                @foreach($errors->get('senha') as $erro)
                    <strong class="erro">{{ $erro }}</strong>
                @endforeach
            @endif
        </div>
        <div class="field">
            <button type="submit">ENVIAR</button>
        </div>
    </form>
@endsection