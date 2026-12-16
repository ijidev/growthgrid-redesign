@extends('layouts.dash')
@section('title', $title)
@section('content')
    <?php
    $signalPrice = $signal->price;
    $userBalance = Auth::user()->account_bal;
    $canUseBalance = $userBalance >= $signalPrice;
    $cryptoOnly = isset($cryptoOnly) ? $cryptoOnly : true;
    ?>
    <div class="page-title">
        <div class="row justify-content-between align-items-center">
            <div class="mb-3 col-md-6 mb-md-0">
                <h5 class="mb-0 text-white h3 font-weight-400">Purchase {{ $signal->name }}</h5>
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
                        <span class="text-muted">Signal</span>
                        <span class="font-weight-bold">{{ $signal->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Price</span>
                        <span class="font-weight-bold">{{ $settings->currency }}{{ number_format($signalPrice) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Percentage</span>
                        <span class="font-weight-bold">{{ $signal->percentage }}%</span>
                    </div>
                    @if ($cryptoOnly)
                        <div class="d-flex justify-content-between align-items-center py-2 border-top">
                            <span class="text-muted">Payment</span>
                            <span class="font-weight-bold">Fresh crypto deposit</span>
                        </div>
                    @else
                        <div class="d-flex justify-content-between align-items-center py-2 border-top">
                            <span class="text-muted">Available Balance</span>
                            <span class="font-weight-bold">{{ $settings->currency }}{{ number_format($userBalance) }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary h6">
                        @if ($cryptoOnly)
                            Pay with Cryptocurrency
                        @else
                            Select Payment Method
                        @endif
                    </h6>
                    @if ($cryptoOnly)
                        <p class="text-muted">Signal purchases are paid by a fresh deposit to one of the crypto wallets
                            below. Your account balance cannot be used for this purchase. Send the payment, then upload the
                            receipt or screenshot so the team can confirm it.</p>
                    @else
                        <p class="text-muted">Choose a payment method below to view its payment details.</p>

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <label class="d-flex align-items-center mb-0" style="cursor:pointer;">
                                <input type="radio" name="payment_method" class="mr-2 signal-method"
                                    value="wallet" data-target="method-panel-wallet" @if (!$canUseBalance) disabled @endif>
                                <span class="font-weight-bold">Wallet Balance</span>
                                <span class="ml-2 text-muted">({{ $settings->currency }}{{ number_format($userBalance) }})</span>
                            </label>
                            @if ($canUseBalance)
                                <span class="badge badge-success">Available</span>
                            @else
                                <span class="badge badge-secondary">Insufficient Balance</span>
                            @endif
                        </div>

                        <div class="mt-3" id="method-panel-wallet" style="display:none;">
                            <div class="p-3 rounded" style="background:#f8f9fa;">
                                <h6 class="text-primary">Pay with Wallet Balance</h6>
                                <p class="mb-2">You will be charged <strong>{{ $settings->currency }}{{ number_format($signalPrice) }}</strong>
                                    from your available balance of
                                    <strong>{{ $settings->currency }}{{ number_format($userBalance) }}</strong>.
                                    Your signal will be activated immediately.
                                </p>
                                @if ($canUseBalance)
                                    <form method="post" action="{{ route('user.signal.purchase.wallet') }}">
                                        @csrf
                                        <input type="hidden" name="signal_id" value="{{ $signal->id }}">
                                        <button type="submit" class="btn btn-primary">Pay with Wallet Balance</button>
                                    </form>
                                @else
                                    <a class="btn btn-secondary" href="{{ route('deposits') }}">Fund your account</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @forelse ($methods as $method)
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <label class="d-flex align-items-center mb-0" style="cursor:pointer;">
                                <input type="radio" name="payment_method" class="mr-2 signal-method"
                                    value="{{ $method->id }}" data-target="method-panel-{{ $method->id }}">
                                <span class="font-weight-bold">{{ $method->name }}</span>
                            </label>
                        </div>

                        <div class="mt-3" id="method-panel-{{ $method->id }}" style="display:none;">
                            @include('user.partials.payment-method-details', ['method' => $method, 'amount' => $signalPrice, 'currency' => $settings->currency])
                            <form method="post" action="{{ route('user.signal.purchase.submit') }}"
                                enctype="multipart/form-data" class="mt-4">
                                @csrf
                                <input type="hidden" name="signal_id" value="{{ $signal->id }}">
                                <input type="hidden" name="method_id" value="{{ $method->id }}">
                                <div class="form-group">
                                    <label>Upload Payment Proof</label>
                                    <input type="file" name="proof" class="form-control" accept="image/*" required>
                                    <small class="text-muted">Upload a receipt or screenshot after making payment.</small>
                                </div>
                                <button type="submit" class="btn btn-primary">I have paid, submit for confirmation</button>
                            </form>
                        </div>
                    @empty
                        <p class="mb-0">
                            @if ($cryptoOnly)
                                No crypto wallet is available to receive payments right now. Please check back later or
                                contact support.
                            @else
                                No other payment method available.
                            @endif
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        $(function() {
            $('input.signal-method').on('change', function() {
                $('.signal-method').each(function() {
                    $('#' + $(this).data('target')).hide();
                    $(this).prop('checked', false);
                });
                $(this).prop('checked', true);
                $('#' + $(this).data('target')).show();
            });
        });
    </script>
@endsection
