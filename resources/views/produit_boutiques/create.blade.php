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
                    <li class="is-active">Nouveau Produit Boutiques</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-plus"></i></span>
                    <div>
                        <h1>Nouveau Produit Boutiques</h1>
                        <p>Liste des produits de votre boutique</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            {!! Form::open(['route' => 'produitBoutiques.store']) !!}

            <div class="card-body">

                <div class="row">
                    @include('produit_boutiques.fields')
                </div>

            </div>

            <div class="card-footer">
                {!! Form::submit('Enregistrer', ['class' => 'btn btn-primary']) !!}
                <a href="{{ route('produitBoutiques.index') }}" class="btn btn-default"> Ennuler</a>
            </div>

            {!! Form::close() !!}

        </div>
    </div>
@endsection
