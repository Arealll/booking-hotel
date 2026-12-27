@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    @include('layouts.components.breadcrumb')
@endsection

@section('content')
    @include('layouts.components.badges')
@endsection
