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
                    <li class="is-active">Caisse</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-cash-register"></i></span>
                    <div>
                        <h1>Stock</h1>
                        <p>Gestion du stock</p>
                    </div>
                </div>
                <div class="hero__actions">
                  
                    <a href="{{ route('stocks.create') }}" class="hero-btn hero-btn--solid">
                        <i class="fas fa-plus"></i>  Nouveau Stock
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
            @include('stocks.table')
        </div>
    </div>

@endsection
