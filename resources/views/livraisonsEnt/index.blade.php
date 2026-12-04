@extends('layouts.app')

@section('content')
    {{--<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Etat des Livraisons</h1>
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
                    <li class="is-active">Etat des Livraisons</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-cash-register"></i></span>
                    <div>
                        <h1>Etat des Livraisons</h1>
                        <p>Etat des Livraisons des ventes</p>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
</section>



    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">
            @include('livraisons.table')
        </div>
    </div>

@endsection
