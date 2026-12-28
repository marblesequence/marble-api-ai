@extends('layouts.landing')

@section('title', 'Commercial Plans & Pricing | MarbleSequence')
@section('description', 'Explore MarbleSequence Developer, Model Endpoint Management, and Enterprise Inference Management plans.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-16 pb-12 lg:pt-24 lg:pb-16">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <h1 class="h-display max-w-4xl text-text">
                Plans That Grow With Your Needs
            </h1>
            <p class="lead max-w-2xl">
                Choose a plan that suits your project or business. Whether you are starting with AI development or managing multiple AI services, MarbleSequence offers options for different requirements.
            </p>
        </div>
    </section>

    @include('landing.sections.pricing')

    <section class="section divider-x bg-bg-raised">
        <div class="container-oz">
            <div class="section-head mb-10" data-reveal>
                <h2 class="h-section text-text">Included RBAC roles</h2>
            </div>
            <div class="card overflow-x-auto p-0" data-reveal>
                <table class="data-table w-full min-w-[44rem]">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Description</th>
                            <th>Registry</th>
                            <th>Endpoints</th>
                            <th>API Keys</th>
                            <th>Configs</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rbacRoles as $role)
                            <tr>
                                <th scope="row" class="text-text font-medium">{{ $role['role'] }}</th>
                                <td class="font-sans whitespace-normal max-w-xs text-[0.82rem]">{{ $role['description'] }}</td>
                                <td>{{ $role['permissions']['registry'] }}</td>
                                <td>{{ $role['permissions']['endpoints'] }}</td>
                                <td>{{ $role['permissions']['keys'] }}</td>
                                <td>{{ $role['permissions']['configs'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
