@extends('layouts.master')
@section('title', 'Client Side Concepts')
 
 @section('styles')
 <style>


 </style>
@endsection

@section('content')
 <section class="wrapper" data-block="section" data-content="products">
      <div class="container" data-block="container">
        <div class="headers" data-block="headers">
          <h2 class="section-title">
            Products/category/<span class="category" data-category="beauty">beauty</span>
          </h2>
        </div>
        <div class="row" data-block="row" data-category="beauty">

          
        </div>
      </div>
 </section>

  @endsection

  @include('partials.scripts')

  @section('scripts')
  <script>

  </script>

  @endsection

 