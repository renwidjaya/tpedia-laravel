@php
    $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('content')
    <div class="container mt-4">
        <!-- Greeting -->
        <h4>
            Selamat datang, 
            <span style="color: #fb775b; font-weight: 700;">
                {{ session('userData')->nama }}
            </span>
        </h4>

        <!-- Dashboard Cards -->
        <div class="row mt-4">
            <!-- Total Pengertian -->
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Pengertian</h5>
                            <h3 class="card-text">{{ $totalPengertian ?? 0 }}</h3>
                        </div>
                        <div>
                            <i class="fa-solid fa-book fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Gejala -->
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Kerusakan / Gejala</h5>
                            <h3 class="card-text">{{ $totalTrouble ?? 0 }}</h3>
                        </div>
                        <div>
                            <i class="fa-solid fa-heart-pulse fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
