@extends('layouts.app')

@section('title', 'B2B Payment')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Payment</h4>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-credit-card"></i> Complete Payment</h5>
                </div>
                <div class="panel-body">
                    <div class="alert alert-info">
                        <i class="icon-info22"></i> 
                        <strong>Subscription:</strong> {{ $tierConfig['name'] }} — 
                        <strong>{{ number_format($subscription->amount) }} {{ $subscription->currency }}</strong>
                    </div>

                    <h6 class="text-semibold">Payment Reference Number</h6>
                    <div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 15px 0; text-align: center; border: 2px dashed #5cb85c;">
                        <h2 class="no-margin" style="color: #5cb85c; letter-spacing: 3px; font-family: monospace;">
                            {{ $subscription->payment_reference }}
                        </h2>
                        <p class="text-muted no-margin" style="margin-top: 8px;">Use this reference for payment</p>
                        <button class="btn btn-sm btn-success" style="margin-top: 10px;" onclick="copyReference()">
                            <i class="icon-copy3"></i> Copy Reference
                        </button>
                    </div>

                    <h6 class="text-semibold">Payment Methods</h6>
                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-4">
                            <div class="panel panel-flat text-center">
                                <div class="panel-body">
                                    <i class="icon-phone2 icon-2x text-primary-400"></i>
                                    <h6 class="text-semibold">Mobile Money</h6>
                                    <p class="text-muted text-size-small">M-Pesa / Tigo Pesa / Airtel Money</p>
                                    <p class="text-muted text-size-small">{{ __('b2b.pay_number_label') }}: <strong>400400</strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="panel panel-flat text-center">
                                <div class="panel-body">
                                    <i class="icon-bank icon-2x text-success-400"></i>
                                    <h6 class="text-semibold">Bank Transfer</h6>
                                    <p class="text-muted text-size-small">CRDB / NMB / NBC</p>
                                    <p class="text-muted text-size-small">Account: <strong>0150-XXXX-XXXX</strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="panel panel-flat text-center">
                                <div class="panel-body">
                                    <i class="icon-cash3 icon-2x text-warning-400"></i>
                                    <h6 class="text-semibold">GePG</h6>
                                    <p class="text-muted text-size-small">Government Payment Gateway</p>
                                    <p class="text-muted text-size-small">Control No: <strong>{{ $subscription->payment_reference }}</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-semibold">What Happens Next?</h6>
                    <ol>
                        <li>Copy the reference number above</li>
                        <li>Pay using any method above</li>
                        <li>Wait for confirmation (usually within 24 hours)</li>
                        <li>Your subscription activates automatically</li>
                        <li>Your B2B features unlock immediately</li>
                    </ol>

                    {{-- Demo: Verify Payment Button --}}
                    <div class="alert alert-warning" style="margin-top: 20px;">
                        <i class="icon-warning22"></i>
                        <strong>Demo Mode:</strong> For testing, click "Verify Payment" below to simulate payment confirmation. In production, this happens automatically via GePG.
                    </div>

                    <form method="POST" action="{{ route('exhibitor.b2b.verify-payment', $subscription->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg btn-block">
                            <i class="icon-checkmark3"></i> Verify Payment (Demo)
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Order Summary</h5>
                </div>
                <div class="panel-body">
                    <table class="table">
                        <tr>
                            <td>Plan</td>
                            <td class="text-right"><strong>{{ $tierConfig['name'] }}</strong></td>
                        </tr>
                        <tr>
                            <td>Duration</td>
                            <td class="text-right">12 months</td>
                        </tr>
                        <tr>
                            <td>Amount</td>
                            <td class="text-right"><strong>{{ number_format($subscription->amount) }} {{ $subscription->currency }}</strong></td>
                        </tr>
                        <tr style="border-top: 2px solid #333;">
                            <td><strong>Total</strong></td>
                            <td class="text-right"><strong style="color: #5cb85c; font-size: 18px;">{{ number_format($subscription->amount) }} {{ $subscription->currency }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="panel panel-flat bg-info-400">
                <div class="panel-body">
                    <h6 class="text-white"><i class="icon-lightbulb"></i> Benefits of {{ $tierConfig['name'] }}:</h6>
                    <ul class="text-white" style="padding-left: 20px;">
                        @foreach(array_slice($tierConfig['features'], 0, 4) as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <p class="text-muted">Need help?</p>
                    <p><strong>Call: +255 XXX XXX XXX</strong></p>
                    <p><strong>Email: sac@tantrade.go.tz</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyReference() {
    var ref = "{{ $subscription->payment_reference }}";
    navigator.clipboard.writeText(ref).then(function() {
        alert('Reference copied: ' + ref);
    });
}
</script>
@endsection