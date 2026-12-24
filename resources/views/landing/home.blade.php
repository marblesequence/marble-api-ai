@extends('layouts.landing')

@section('title', 'MarbleSequence — AI Model API & Inference Gateway Control Plane')
@section('description', 'Centralize AI model registries, API endpoints, API key ownership, inference request history, and usage analytics on Laravel and SQL — built on a five-layer NVIDIA serving architecture.')

@section('content')
    @include('landing.sections.hero')
    @include('landing.sections.metrics')
    @include('landing.sections.model-registry')
    @include('landing.sections.app-preview')
    @include('landing.sections.capabilities')
    @include('landing.sections.nvidia-showcase')
    @include('landing.sections.workflows')
    @include('landing.sections.governance')
    @include('landing.sections.pricing')
    @include('landing.sections.faq-cta')
@endsection
