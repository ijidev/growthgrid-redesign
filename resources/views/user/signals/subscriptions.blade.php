@extends('layouts.dash')
@section('title', $title)
@section('content')
    <div class="page-title">
        <div class="row justify-content-between align-items-center">
            <div class="mb-3 col-md-6 mb-md-0">
                <h5 class="mb-0 text-white h3 font-weight-400">Active Subscriptions</h5>
            </div>
        </div>
    </div>
    <x-danger-alert />
    <x-success-alert />
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr class="bg-light">
                                    <th>Signal</th>
                                    <th>Price</th>
                                    <th>Percentage</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($subscriptions as $subscription)
                                    <tr>
                                        <td>{{ $subscription->signal->name ?? 'N/A' }}</td>
                                        <td>{{ $settings->currency }}{{ number_format($subscription->signal->price ?? 0) }}</td>
<td>{{ $subscription->signal->percentage ?? 0 }}%</td>
                                    <td>
                                        @if ($subscription->purchased)
                                            <span class="badge badge-success">Active</span>
                                        @elseif ($subscription->purchase_status == 'pending')
                                            <span class="badge badge-warning">Pending Confirmation</span>
                                        @else
                                            <span class="badge badge-secondary">Pending</span>
                                        @endif
                                    </td>
                                        <td>{{ $subscription->created_at->toDayDateTimeString() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">You have no active subscriptions yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection