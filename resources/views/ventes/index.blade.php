@extends('layouts.app')

@section('content')
    {{--<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Ventes</h1>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-primary float-right"
                       href="{{ route('ventes.create') }}">
                       Nouvelle Vente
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
                    <li class="is-active">Ventes</li>
                </ol>
            </div>
            <div class="hero__main">
                <div class="hero__title">
                    <span class="hero__icon"><i class="fas fa-cash-register"></i></span>
                    <div>
                        <h1>Ventes</h1>
                        <p>Suivez, facturez et gérez toutes vos ventes en un seul endroit.</p>
                    </div>
                </div>
                <div class="hero__actions">
                    <a href="#" class="hero-btn hero-btn--ghost">
                        <i class="fas fa-file-export"></i> Exporter
                    </a>
                    <a href="{{ route('ventes.create') }}" class="hero-btn hero-btn--solid">
                        <i class="fas fa-plus"></i> Nouvelle vente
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
            @include('ventes.table')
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
           url:"{{ route('cheminVentes') }}",
           data:{vente:{{Request::segment(2)}}},
           success:function(data){
                if($.isEmptyObject(data.error)){
                  
                   url="{{asset('uploads/vente/$chemin')}}";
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
     $(function() {
        var table = $('#dataTableBuilder').DataTable();
        var json = table.rows().data();
        $('#dataTableBuilder').on( 'draw.dt', function () {
            console.log(table.ajax.json().total)
                $(".dataTables_info").append('.   Montant Total : <b>' +new Intl.NumberFormat().format(table.ajax.json().total)+ ' CFA </b>');
        } );
    } );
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
        chemin="{{route('home')}}/uploads/vente/"+code+'.pdf'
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

