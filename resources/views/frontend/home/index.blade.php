@extends('frontend.home.layouts.master')

@section('content');

@include('frontend.home.layouts.header')

@include('frontend.home.layouts.menu')


     <!-- HOME -->
     @include('frontend.home.components.home')


   <!-- ABOUT -->
   @include('frontend.home.components.about')


   <!-- MAKE AN APPOINTMENT -->
   @include('frontend.home.components.make-appointment')


   <!-- GOOGLE MAP -->
   @include('frontend.home.components.google')          

   @endsection