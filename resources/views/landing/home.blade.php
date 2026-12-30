@extends('layouts.landing')

@section('title', 'MarbleSequence | Marble X.1 AI Model API Management Dashboard')
@section('description', 'Marble X.1 is a centralized AI Model API management dashboard for registering, configuring, securing, and auditing externally hosted or third-party AI model endpoints.')

@section('content')
    @include('landing.sections.hero')
    @include('landing.sections.metrics')
    @include('landing.sections.model-registry')
    @include('landing.sections.app-preview')
    @include('landing.sections.capabilities')
    @include('landing.sections.workflows')
    @include('landing.sections.governance')
    @include('landing.sections.pricing')
    @include('landing.sections.faq-cta')
@endsection
