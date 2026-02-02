@extends('installer.layout')

@section('title', 'Requirements')

@section('content')
    <div class="step-indicator">
        <div class="step active"></div>
        <div class="step"></div>
        <div class="step"></div>
        <div class="step"></div>
    </div>

    <h5 class="mb-4">1. Server Requirements</h5>

    <div class="list-group mb-4">
        <div class="list-group-item d-flex justify-content-between align-items-center">
            <span>PHP Version >= {{ $requirements['php']['version'] }}</span>
            @if($requirements['php']['status'])
                <span class="badge bg-success rounded-pill"><i class="fas fa-check"></i>
                    {{ $requirements['php']['current'] }}</span>
            @else
                <span class="badge bg-danger rounded-pill"><i class="fas fa-times"></i>
                    {{ $requirements['php']['current'] }}</span>
            @endif
        </div>

        @foreach($requirements['extensions'] as $extension => $enabled)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span>Extension: {{ $extension }}</span>
                @if($enabled)
                    <span class="text-success"><i class="fas fa-check-circle"></i></span>
                @else
                    <span class="text-danger"><i class="fas fa-times-circle"></i></span>
                @endif
            </div>
        @endforeach
    </div>

    <h5 class="mb-4">2. Permissions</h5>
    <div class="list-group mb-4">
        @foreach($permissions as $folder => $writable)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $folder }}</span>
                @if($writable)
                    <span class="badge bg-success rounded-pill">Writable</span>
                @else
                    <span class="badge bg-danger rounded-pill">Not Writable</span>
                @endif
            </div>
        @endforeach
    </div>

    <div class="d-grid">
        @if($allRequirementsMet)
            <a href="{{ route('installer.environment') }}" class="btn btn-primary btn-lg">
                Check Environment Settings <i class="fas fa-arrow-right ms-2"></i>
            </a>
        @else
            <button class="btn btn-danger btn-lg" disabled>
                Please Fix Issues to Continue
            </button>
            <a href="{{ route('installer.requirements') }}" class="btn btn-link text-center mt-2">Check Again</a>
        @endif
    </div>
@endsection