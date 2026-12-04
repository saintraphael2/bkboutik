@extends('layouts.app')

@section('content')
    <section class="content-header">
    <div class="container-fluid">
        <div class="hero">
            <span class="hero__orb hero__orb--1"></span>
            <span class="hero__orb hero__orb--2"></span>

            <div class="hero__top">
                <ol class="hero__crumb">
                    <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> Accueil</a></li>
                    <li class="is-active">Nouvel Utilisateur</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-plus"></i></span>
                    <div>
                        <h1>Nouvel Utilisateur</h1>
                        <p>Ajouter un Utilisateur </p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            {!! Form::open(['route' => 'users.store']) !!}

            <div class="card-body">

                <div class="row">
                    @include('users.fields')
                </div>

            </div>

            <div class="card-footer">
                {!! Form::submit('Enregister', ['class' => 'btn btn-primary']) !!}
                <a href="{{ route('users.index') }}" class="btn btn-default"> Annuler </a>
            </div>

            {!! Form::close() !!}

        </div>
    </div>
@endsection
