@extends('layouts.app')

@section('content')
    {{--<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Utilisateurs</h1>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-primary float-right"
                       href="{{ route('users.create') }}">
                        Nouveau
                    </a>
                </div>
            </div>
        </div>
    </section>--}}



    
<section class="content-header">
    <div class="container-fluid">
        <div class="hero">
            <span class="hero__orb hero__orb--1"></span>
            <span class="hero__orb hero__orb--2"></span>

            <div class="hero__top">
                <ol class="hero__crumb">
                    <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> Accueil</a></li>
                    <li class="is-active">Utilisateurs</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-users"></i></span>
                    <div>
                        <h1>Utilisateurs</h1>
                        <p>Gestion des Utilisateurs</p>
                    </div>
                </div>

                 <div class="hero__actions">
                  
                    <a href="{{ route('users.create') }}" class="hero-btn hero-btn--solid">
                        <i class="fas fa-plus"></i>  Nouvel Utilisateur
                    </a>
                </div>
               
            </div>
        </div>
    </div>
</section>


    

    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">
            @include('users.table')
        </div>
    </div>

@endsection
