@extends('layouts.app')

@section('content')
    {{--<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dépots</h1>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-primary float-right"
                       href="{{ route('depots.create') }}">
                        Nouveau Dépôt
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
                    <li class="is-active">Dépôts</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-cash-register"></i></span>
                    <div>
                        <h1>Dépôts</h1>
                        <p>Liste des Dépôts</p>
                    </div>
                </div>
                <div class="hero__actions">
                  
                    <a href="{{ route('depots.create') }}" class="hero-btn hero-btn--solid">
                        <i class="fas fa-plus"></i>  Nouveau Dépôt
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
            @include('depots.table')
        </div>
    </div>
<div id="dialog" style="display: none;">
        <div>
            <iframe id="framerecu" width="800" height="800"></iframe>
        </div>
    </div>
    @if(Request::segment(2)!=0) 
    
    <script>
       
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
           type:'GET',
           url:"{{ route('cheminDepot') }}",
           data:{depot:{{Request::segment(2)}}},
           success:function(data){
                if($.isEmptyObject(data.error)){
                  
                   url="{{asset('uploads/depot/$chemin')}}";
                   url=url.replace("$chemin", data.chemin);
                  
                    $("#dialog").dialog({
            height: 800,
         width: 800,
         modal: true,
         title:"RECU",
       }
          
       );
     
         $("#framerecu").attr("src",url);   
                }
           }
        });
    </script>
  

    @endif
@endsection
<script>
    function regenerer(versement){
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
           type:'GET',
           url:"{{ route('regenererFacturesProduit') }}",
           data:{versement:versement},
           success:function(data){
                if($.isEmptyObject(data.error)){
                  
                   url="{{asset('uploads/facturesProduit/$chemin')}}";
                   url=url.replace("$chemin", data.chemin);
                  
                    $("#dialog").dialog({
            height: 800,
         width: 800,
         modal: true,
         title:"RECU",
       }
          
       );
     
         $("#framerecu").attr("src",url);   
                }
           }
        });
    }
    function visualiser(title,code){
        //chemin="/documents/Recus/"+contrat+'/'+versement+'.pdf'
        chemin="{{route('home')}}/uploads/depot/"+code+'.pdf'
        //chemin="{{ public_path() }}/storage/recus/"+contrat+'/'+versement+'.pdf'
        console.log(chemin);
       
       $("#dialog").dialog({
            height: 800,
         width: 800,
         modal: true,
         title:title,
       }
          
       );
     
         $("#framerecu").attr("src",chemin);   
     
           
  }
</script>



