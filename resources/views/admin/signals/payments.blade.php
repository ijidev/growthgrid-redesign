@extends('layouts.app')
@section('title', $title)
@section('content')
    <?php
    if (Auth('admin')->User()->dashboard_style == 'light') {
        $text = 'dark';
        $bg = 'light';
    } else {
        $text = 'light';
        $bg = 'dark';
    }
    ?>
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <a href="{{ route('msignals') }}" class="btn btn-sm btn-primary">Back to Signals</a>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Signal Payment Requests</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Signal</th>
                                                <th>Amount</th>
                                                <th>Payment Method</th>
                                                <th>Proof</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($payments as $payment)
                                                <tr>
                                                    <td>{{ $payment->user->name ?? 'N/A' }}</td>
                                                    <td>{{ $payment->signal->name ?? 'N/A' }}</td>
                                                    <td>{{ $settings->currency }}{{ number_format($payment->signal->price ?? 0) }}</td>
                                                    <td>{{ $payment->payment_method ?? '-' }}</td>
                                                    <td>
                                                        @if ($payment->proof)
                                                            <a href="{{ asset('storage/' . $payment->proof) }}"
                                                                target="_blank" class="btn btn-sm btn-info">View</a>
                                                        @else
                                                            <span>-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($payment->purchased)
                                                            <span class="badge badge-success">Confirmed</span>
                                                        @elseif ($payment->purchase_status == 'pending')
                                                            <span class="badge badge-warning">Pending</span>
                                                        @else
                                                            <span class="badge badge-secondary">Declined</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $payment->created_at->toDayDateTimeString() }}</td>
                                                    <td>
                                                        @if (!$payment->purchased)
                                                            <a class="btn btn-sm btn-success"
                                                                href="{{ url('admin/dashboard/confirm-signal-payment') }}/{{ $payment->id }}">Confirm</a>
                                                            <a class="btn btn-sm btn-danger"
                                                                href="{{ url('admin/dashboard/decline-signal-payment') }}/{{ $payment->id }}">Decline</a>
                                                        @else
                                                            <span class="text-success">Done</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8">No signal payment requests yet.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection