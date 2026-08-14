@extends('layouts.dash')
@section('title', $title)
@section('content')
    <div class="page-title">
        <div class="row justify-content-between align-items-center">
            <div class="mb-3 col-md-6 mb-md-0">
                <h5 class="mb-0 text-white h3 font-weight-400">Purchase Signal</h5>
            </div>
        </div>
    </div>
    <x-danger-alert />
    <x-success-alert />
    <div class="row">
        @forelse ($signals as $signal)
            <div class="col-xl-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-primary h5">{{ $signal->name }}</h5>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted">Price</span>
                                <span class="font-weight-bold">{{ $settings->currency }}{{ number_format($signal->price) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted">Percentage</span>
                                <span class="font-weight-bold">{{ $signal->percentage }}%</span>
                            </div>
                        </div>
                        <a href="{{ route('user.signal.purchase', $signal->id) }}"
                            class="mt-3 btn btn-block btn-primary">Purchase</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="text-center card-body">
                        <p>No active signals available at the moment.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection