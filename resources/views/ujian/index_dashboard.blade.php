@extends('layouts.app')

@section('content')
    @include('livewire.ujian.index-dashboard')
@endsection

@section('mobileDock')
@include('partials.mobile_dock_form', [
    'slots' => [
        [
            'label' => 'Formasi',
            'icon' => 'fa-briefcase',
            'href' => route('sscasn.formasi.index'),
        ],
        [
            'label' => 'Mulai',
            'icon' => 'fa-play',
            'id' => 'dockQuickStartBtn',
            'style' => 'cta',
            'aria' => 'Mulai Simulasi CAT',
        ],
        [
            'label' => 'Analisis',
            'icon' => 'fa-chart-pie',
            'href' => route('analysis.index'),
        ],
    ],
])
@endsection
