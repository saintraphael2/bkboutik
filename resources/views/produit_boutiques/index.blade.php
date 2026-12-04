@extends('layouts.app')

@section('content')
   {{-- <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Produit Boutiques</h1>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-primary float-right"
                       href="{{ route('produitBoutiques.create') }}">
                        Nouveau Produit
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
                    <li class="is-active">Produit Boutiques</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-cash-register"></i></span>
                    <div>
                        <h1>Produit Boutiques</h1>
                        <p>Liste des produits de votre boutique</p>
                    </div>
                </div>
                <div class="hero__actions">
                  
                    <a href="{{ route('produitBoutiques.create') }}" class="hero-btn hero-btn--solid">
                        <i class="fas fa-plus"></i>  Nouveau Produit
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
            @include('produit_boutiques.table')
        </div>
    </div>

@endsection
