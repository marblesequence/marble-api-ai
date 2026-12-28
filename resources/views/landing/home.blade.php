@extends('layouts.landing')

@section('title', 'MarbleSequence Gateway | One Place to Keep Everything Connected')
@section('description', 'MarbleSequence brings AI models, API connections, access details, and usage tracking together in one platform.')

@section('content')
    @include('landing.sections.hero')
    @include('landing.sections.metrics')
    @include('landing.sections.model-registry')
    @include('landing.sections.app-preview')
    @include('landing.sections.capabilities')
    @include('landing.sections.workflows')
    @include('landing.sections.governance')
    @include('landing.sections.pricing')
    @include('landing.sections.testimonials')
    @include('landing.sections.faq-cta')
@endsection
