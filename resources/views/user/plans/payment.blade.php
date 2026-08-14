@extends('layouts.dash')
@section('title', $title)
@section('content')
    <div class="page-title">
        <div class="row justify-content-between align-items-center">
            <div class="mb-3 col-md-6 mb-md-0">
                <h5 class="mb-0 text-white h3 font-weight-400">Purchase {{ $plan->name }}</h5>
            </div>
        </div>
    </div>
    <x-danger-alert />
    <x-success-alert />
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary h6">Order Summary</h6>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Plan</span>
                        <span class="font-weight-bold">{{ $plan->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Amount</span>
                        <span class="font-weight-bold">{{ $settings->currency }}{{ number_format($amount) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Duration</span>
                        <span class="font-weight-bold">{{ $plan->expiration }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Payment Method</span>
                        <span class="font-weight-bold">{{ $method->name }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary h6">Payment Details</h6>
                    @include('user.partials.payment-method-details', ['method' => $method, 'amount' => $amount, 'currency' => $settings->currency])

                    <form method="post" action="{{ route('user.plan.purchase.submit') }}" enctype="multipart/form-data"
                        class="mt-4">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <input type="hidden" name="method_id" value="{{ $method->id }}">
                        <input type="hidden" name="amount" value="{{ $amount }}">
                        <div class="form-group">
                            <label>Upload Payment Proof</label>
                            <input type="file" name="proof" class="form-control" accept="image/*" required>
                            <small class="text-muted">Upload a receipt or screenshot after making payment.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">I have paid, submit for confirmation</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection