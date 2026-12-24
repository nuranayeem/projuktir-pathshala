@extends('layouts.admin')

@section('title', 'Payment Details')
@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Payments</a></div>
        <div class="breadcrumb-item">Payment Details</div>
    </div>
@endsection

@php
    $student = $payment->user ?? $payment->enrollment?->user;
    $totalTax = $payment->total_tax_amount ?? (($payment->vat_amount ?? 0) + ($payment->tax_amount ?? 0) + ($payment->gst_amount ?? 0));
    $subtotal = $payment->subtotal ?? ($payment->amount - $totalTax);
    $discount = $payment->discount_amount ?? 0;
    $rawTaxDetails = is_array($payment->tax_details) ? $payment->tax_details : (json_decode($payment->tax_details ?? '[]', true) ?: []);
    $taxItems = [];
    foreach ($rawTaxDetails as $k => $v) {
        if (is_array($v) && (isset($v['amount']) || isset($v['rate']))) {
            if (($v['amount'] ?? 0) > 0 || !empty($v['enabled'])) {
                $taxItems[] = $v;
            }
        }
    }
@endphp

@section('main-content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Payment Details</h4>
                    <div class="card-header-action">
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-icon btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Payments
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Payment Header -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <h3>Payment #{{ $payment->id }}</h3>
                                <div>
                                    <span class="badge badge-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : ($payment->status == 'failed' ? 'danger' : 'secondary')) }} px-3 py-2" style="font-size: 14px;">
                                        <i class="fas {{ $payment->status == 'completed' ? 'fa-check-circle' : ($payment->status == 'pending' ? 'fa-clock' : 'fa-info-circle') }} mr-1"></i>
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <p class="mb-1 text-muted"><small>TOTAL CHARGED</small></p>
                                    <h4 class="text-primary font-weight-bold mb-2">{{ currency_format($payment->amount) }}</h4>
                                    
                                    <p class="mb-1"><strong>Subtotal:</strong> {{ currency_format($subtotal) }}</p>
                                    
                                    @if($discount > 0)
                                        <p class="mb-1"><strong>Discount:</strong> <span class="text-success">-{{ currency_format($discount) }}</span>
                                            @if($payment->coupon)
                                                <span class="badge badge-light ml-1" style="border: 1px solid #cbd5e1; font-weight: 500;">{{ $payment->coupon->code }}</span>
                                            @endif
                                        </p>
                                    @endif

                                    @if($totalTax > 0)
                                        <p class="mb-1"><strong>Total Tax:</strong> <span class="text-danger font-weight-600">+{{ currency_format($totalTax) }}</span></p>
                                    @endif

                                    <p class="mb-1"><strong>Method:</strong> <span class="badge badge-secondary">{{ ucfirst($payment->payment_method) }}</span></p>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <p class="mb-1 text-muted"><small>TIMESTAMPS & STATUS</small></p>
                                    <p class="mb-2"><strong>Payment Date:</strong><br>{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                                    <p class="mb-2"><strong>Last Updated:</strong><br>{{ $payment->updated_at->format('M d, Y h:i A') }}</p>
                                    @if($payment->transaction_id)
                                        <p class="mb-2"><strong>Transaction ID:</strong><br><code class="text-dark">{{ $payment->transaction_id }}</code></p>
                                    @endif
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <p class="mb-1 text-muted"><small>STUDENT / CUSTOMER</small></p>
                                    @if ($student)
                                        <p class="mb-1 font-weight-bold">{{ $student->name }}</p>
                                        <p class="mb-1 text-muted"><i class="fas fa-envelope mr-1"></i> {{ $student->email }}</p>
                                        @if($student->phone)
                                            <p class="mb-1 text-muted"><i class="fas fa-phone mr-1"></i> {{ $student->phone }}</p>
                                        @endif
                                        <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                                            <i class="fas fa-user"></i> View Profile
                                        </a>
                                    @else
                                        <p class="text-muted">No student linked</p>
                                    @endif
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <p class="mb-1 text-muted"><small>PURCHASED ITEM</small></p>
                                    @if ($payment->bundle)
                                        <span class="badge badge-warning mb-2"><i class="fas fa-cubes mr-1"></i> Course Bundle</span>
                                        <p class="mb-1 font-weight-bold">{{ $payment->bundle->title }}</p>
                                        <p class="mb-1 text-muted">{{ $payment->bundle->courses->count() }} courses included</p>
                                    @elseif ($payment->subscriptionPlan)
                                        <span class="badge badge-info mb-2"><i class="fas fa-crown mr-1"></i> Subscription Plan</span>
                                        <p class="mb-1 font-weight-bold">{{ $payment->subscriptionPlan->name }}</p>
                                        <p class="mb-1 text-muted">Interval: {{ ucfirst($payment->subscriptionPlan->billing_interval ?? 'monthly') }}</p>
                                    @elseif ($payment->enrollment && $payment->enrollment->course)
                                        <span class="badge badge-primary mb-2"><i class="fas fa-book mr-1"></i> Single Course</span>
                                        <p class="mb-1 font-weight-bold">{{ Str::limit($payment->enrollment->course->title, 50) }}</p>
                                        <p class="mb-1 text-muted"><strong>Instructor:</strong> {{ $payment->enrollment->course->instructor->name ?? 'N/A' }}</p>
                                    @else
                                        <p class="text-muted">N/A</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : ($payment->status == 'failed' ? 'danger' : 'secondary')) }}">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Status</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ ucfirst($payment->status) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-primary">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Net Subtotal</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ currency_format($subtotal) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-warning">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Total Tax (VAT/Tax/GST)</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ currency_format($totalTax) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-dark">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Total Paid</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ currency_format($payment->amount) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-info">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Method</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ ucfirst($payment->payment_method) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-dark">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Platform Commission</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ currency_format($payment->platform_commission ?? 0) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-success">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Instructor Earning</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ currency_format($payment->instructor_earning ?? 0) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-secondary">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <h4>Commission Status</h4>
                                    </div>
                                    <div class="card-body">
                                        {{ $payment->commission_processed ? 'Processed' : 'Pending' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons for Pending Payments -->
                    @can('payments.manage')
                        @if ($payment->status == 'pending')
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card bg-light border">
                                        <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap">
                                            <div>
                                                <h6 class="mb-1 text-dark"><i class="fas fa-exclamation-circle text-warning mr-1"></i> Action Required</h6>
                                                <small class="text-muted">This payment is pending review. You can approve or reject it below.</small>
                                            </div>
                                            <div class="btn-group mt-2 mt-sm-0" role="group">
                                                <form action="{{ route('admin.payments.approve', $payment->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-check"></i> Approve Payment
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-danger reject-payment-btn ml-2"
                                                    data-payment-id="{{ $payment->id }}"
                                                    data-amount="{{ currency_format($payment->amount) }}">
                                                    <i class="fas fa-times"></i> Reject Payment
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Status Update Form -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <form action="{{ route('admin.payments.update-status', $payment->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group mb-0">
                                        <label class="font-weight-600">Quick Update Status</label>
                                        <select class="form-control" name="status" onchange="this.form.submit()">
                                            <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="completed" {{ $payment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                            <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endcan

                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="paymentTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab">
                                <i class="fas fa-file-invoice mr-1"></i> Overview & Pricing
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="transaction-tab" data-toggle="tab" href="#transaction" role="tab">
                                <i class="fas fa-exchange-alt mr-1"></i> Transaction & Gateway
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="enrollment-tab" data-toggle="tab" href="#enrollment" role="tab">
                                <i class="fas fa-box-open mr-1"></i> Item & Access Details
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="paymentTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel">
                            <div class="mt-4">
                                <div class="row">
                                    <!-- Pricing & Tax Breakdown -->
                                    <div class="col-lg-7 col-md-12">
                                        <div class="card shadow-none border">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0 text-dark"><i class="fas fa-calculator mr-2 text-primary"></i>Pricing & Tax Calculation Breakdown</h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tr>
                                                        <th width="45%" class="bg-light">Item Base Price</th>
                                                        <td>{{ currency_format($subtotal + $discount) }}</td>
                                                    </tr>
                                                    @if ($discount > 0)
                                                        <tr>
                                                            <th class="bg-light">Coupon Discount</th>
                                                            <td class="text-success font-weight-600">
                                                                -{{ currency_format($discount) }}
                                                                @if($payment->coupon)
                                                                    <span class="badge badge-light ml-1" style="border: 1px solid #cbd5e1;">Code: {{ $payment->coupon->code }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    <tr>
                                                        <th class="bg-light">Net Subtotal (Taxable Amount)</th>
                                                        <td><strong>{{ currency_format($subtotal) }}</strong></td>
                                                    </tr>

                                                    <!-- Tax Itemized Section -->
                                                    @if (!empty($taxItems))
                                                        @foreach ($taxItems as $taxItem)
                                                            <tr>
                                                                <th class="bg-light">
                                                                    {{ $taxItem['title'] ?? 'Tax' }}
                                                                    <span class="badge badge-light ml-1 text-muted" style="border: 1px solid #e2e8f0; font-size: 11px;">
                                                                        {{ ($taxItem['type'] ?? 'percentage') === 'percentage' ? ($taxItem['rate'] ?? 0) . '%' : 'Fixed' }}
                                                                    </span>
                                                                    @if(!empty($taxItem['tax_number']))
                                                                        <br><small class="text-muted">No/GSTIN: {{ $taxItem['tax_number'] }}</small>
                                                                    @endif
                                                                </th>
                                                                <td class="text-danger font-weight-500">
                                                                    +{{ currency_format($taxItem['amount'] ?? 0) }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @if (($payment->vat_amount ?? 0) > 0)
                                                            <tr>
                                                                <th class="bg-light">VAT (Value Added Tax)</th>
                                                                <td class="text-danger font-weight-500">+{{ currency_format($payment->vat_amount) }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (($payment->tax_amount ?? 0) > 0)
                                                            <tr>
                                                                <th class="bg-light">Tax / Sales Tax</th>
                                                                <td class="text-danger font-weight-500">+{{ currency_format($payment->tax_amount) }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (($payment->gst_amount ?? 0) > 0)
                                                            <tr>
                                                                <th class="bg-light">GST (Goods & Services Tax)</th>
                                                                <td class="text-danger font-weight-500">+{{ currency_format($payment->gst_amount) }}</td>
                                                            </tr>
                                                        @endif
                                                    @endif

                                                    @if ($totalTax > 0)
                                                        <tr class="bg-light">
                                                            <th>Total Taxes Collected</th>
                                                            <td class="text-danger font-weight-bold">+{{ currency_format($totalTax) }}</td>
                                                        </tr>
                                                    @endif

                                                    <tr style="background-color: #f8fafc; font-size: 15px;">
                                                        <th class="font-weight-bold text-dark">Grand Total (Amount Charged)</th>
                                                        <td><strong class="text-primary" style="font-size: 17px;">{{ currency_format($payment->amount) }}</strong></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Revenue & Commission Table -->
                                        <div class="card shadow-none border mt-3">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0 text-dark"><i class="fas fa-hand-holding-usd mr-2 text-success"></i>Revenue Sharing Breakdown</h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tr>
                                                        <th width="45%" class="bg-light">Platform Commission</th>
                                                        <td>{{ currency_format($payment->platform_commission ?? 0) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-light">Instructor Earning</th>
                                                        <td class="text-success font-weight-bold">{{ currency_format($payment->instructor_earning ?? 0) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-light">Commission Payout Status</th>
                                                        <td>
                                                            <span class="badge badge-{{ $payment->commission_processed ? 'success' : 'warning' }}">
                                                                {{ $payment->commission_processed ? 'Processed' : 'Pending' }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column: Meta & Receipt/Notes -->
                                    <div class="col-lg-5 col-md-12">
                                        <div class="card shadow-none border">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0 text-dark"><i class="fas fa-info-circle mr-2 text-info"></i>General Payment Info</h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tr>
                                                        <th width="40%" class="bg-light">Payment ID</th>
                                                        <td>#{{ $payment->id }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-light">Payment Method</th>
                                                        <td><span class="badge badge-secondary">{{ ucfirst($payment->payment_method) }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-light">Status</th>
                                                        <td>
                                                            <span class="badge badge-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : ($payment->status == 'failed' ? 'danger' : 'secondary')) }}">
                                                                {{ ucfirst($payment->status) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    @if ($payment->transaction_id)
                                                        <tr>
                                                            <th class="bg-light">Transaction ID</th>
                                                            <td><small class="font-weight-600">{{ $payment->transaction_id }}</small></td>
                                                        </tr>
                                                    @endif
                                                    <tr>
                                                        <th class="bg-light">Created At</th>
                                                        <td>{{ $payment->created_at->format('M d, Y h:i A') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-light">Updated At</th>
                                                        <td>{{ $payment->updated_at->format('M d, Y h:i A') }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                        @if ($payment->receipt_file)
                                            <div class="card shadow-none border mt-3">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0 text-dark"><i class="fas fa-receipt mr-2 text-warning"></i>Payment Receipt</h6>
                                                </div>
                                                <div class="card-body text-center">
                                                    <div class="mb-3">
                                                        <img src="{{ asset('storage/' . $payment->receipt_file) }}"
                                                            alt="Receipt" class="img-fluid rounded receipt-image" style="max-height: 220px; object-fit: contain;">
                                                    </div>
                                                    <a href="{{ asset('storage/' . $payment->receipt_file) }}" target="_blank"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="fas fa-download"></i> Download / View Receipt
                                                    </a>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($payment->notes)
                                            <div class="card shadow-none border mt-3">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0 text-dark"><i class="fas fa-sticky-note mr-2 text-secondary"></i>Notes / Remarks</h6>
                                                </div>
                                                <div class="card-body">
                                                    <p class="text-muted mb-0" style="white-space: pre-line;">{{ $payment->notes }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Transaction Details Tab -->
                        <div class="tab-pane fade" id="transaction" role="tabpanel">
                            <div class="mt-4">
                                <div class="row">
                                    <div class="col-md-7">
                                        <h5>Gateway & Reference Information</h5>
                                        <table class="table table-bordered">
                                            @if ($payment->transaction_id !== null)
                                                <tr>
                                                    <th width="40%" class="bg-light">Transaction ID</th>
                                                    <td><code>{{ $payment->transaction_id }}</code></td>
                                                </tr>
                                            @endif
                                            @if ($payment->payment_method == 'razorpay')
                                                <tr>
                                                    <th class="bg-light">Razorpay Order ID</th>
                                                    <td>{{ $payment->razorpay_order_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Razorpay Payment ID</th>
                                                    <td>{{ $payment->razorpay_payment_id ?? 'N/A' }}</td>
                                                </tr>
                                                @if($payment->razorpay_signature)
                                                    <tr>
                                                        <th class="bg-light">Razorpay Signature</th>
                                                        <td><small class="text-muted">{{ Str::limit($payment->razorpay_signature, 30) }}</small></td>
                                                    </tr>
                                                @endif
                                            @elseif($payment->payment_method == 'stripe')
                                                <tr>
                                                    <th class="bg-light">Stripe Payment Intent ID</th>
                                                    <td>{{ $payment->stripe_payment_intent_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'paystack')
                                                <tr>
                                                    <th class="bg-light">Paystack Reference</th>
                                                    <td>{{ $payment->paystack_reference ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Paystack Access Code</th>
                                                    <td>{{ $payment->paystack_access_code ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'flutterwave')
                                                <tr>
                                                    <th class="bg-light">Flutterwave Transaction ID</th>
                                                    <td>{{ $payment->flutterwave_transaction_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Flutterwave TX Ref</th>
                                                    <td>{{ $payment->flutterwave_tx_ref ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'paypal')
                                                <tr>
                                                    <th class="bg-light">PayPal Order ID</th>
                                                    <td>{{ $payment->paypal_order_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">PayPal Payer ID</th>
                                                    <td>{{ $payment->paypal_payer_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">PayPal Payment ID</th>
                                                    <td>{{ $payment->paypal_payment_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'sslcommerz')
                                                <tr>
                                                    <th class="bg-light">SSLCommerz Tran ID</th>
                                                    <td>{{ $payment->sslcommerz_tran_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">SSLCommerz Session Key</th>
                                                    <td>{{ $payment->sslcommerz_session_key ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">SSLCommerz Val ID</th>
                                                    <td>{{ $payment->sslcommerz_val_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'mollie')
                                                <tr>
                                                    <th class="bg-light">Mollie Payment ID</th>
                                                    <td>{{ $payment->mollie_payment_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'bkash')
                                                <tr>
                                                    <th class="bg-light">bKash Payment ID</th>
                                                    <td>{{ $payment->bkash_payment_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">bKash Transaction ID (TrxID)</th>
                                                    <td>{{ $payment->bkash_trx_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'xpay')
                                                <tr>
                                                    <th class="bg-light">xPay Order ID</th>
                                                    <td>{{ $payment->xpay_order_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">xPay Transaction ID</th>
                                                    <td>{{ $payment->xpay_transaction_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'eps')
                                                <tr>
                                                    <th class="bg-light">EPS Merchant Transaction ID</th>
                                                    <td>{{ $payment->eps_merchant_transaction_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">EPS Transaction ID</th>
                                                    <td>{{ $payment->eps_transaction_id ?? 'N/A' }}</td>
                                                </tr>
                                            @elseif($payment->payment_method == 'offline')
                                                <tr>
                                                    <th class="bg-light">Offline Payment Notes</th>
                                                    <td>{{ $payment->notes ?? 'Offline Bank / Manual Transfer' }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>

                                    <div class="col-md-5">
                                        <h5>Applied Tax Snapshot</h5>
                                        @if(!empty($taxItems))
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-sm">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Tax Title</th>
                                                            <th>Rate</th>
                                                            <th>Amount</th>
                                                            <th>Tax ID / GSTIN</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($taxItems as $taxItem)
                                                            <tr>
                                                                <td><strong>{{ $taxItem['title'] ?? 'Tax' }}</strong></td>
                                                                <td>
                                                                    {{ ($taxItem['type'] ?? 'percentage') === 'percentage' ? ($taxItem['rate'] ?? 0) . '%' : currency_format($taxItem['rate'] ?? 0) }}
                                                                </td>
                                                                <td class="text-danger font-weight-600">
                                                                    {{ currency_format($taxItem['amount'] ?? 0) }}
                                                                </td>
                                                                <td><small>{{ $taxItem['tax_number'] ?? 'N/A' }}</small></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="alert alert-light border">
                                                <p class="mb-0 text-muted">No individual tax breakdown snapshot recorded for this transaction.</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Item & Access Details Tab -->
                        <div class="tab-pane fade" id="enrollment" role="tabpanel">
                            <div class="mt-4">
                                @if ($payment->bundle)
                                    <!-- Course Bundle Details -->
                                    <h5>Bundle Purchase Details</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="40%" class="bg-light">Bundle Title</th>
                                                    <td><strong>{{ $payment->bundle->title }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Total Courses</th>
                                                    <td><span class="badge badge-info">{{ $payment->bundle->courses->count() }} courses</span></td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Bundle Price</th>
                                                    <td>{{ currency_format($payment->bundle->price) }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Included Courses:</h6>
                                            <ul class="list-group">
                                                @foreach($payment->bundle->courses as $bundleCourse)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                                        <span>{{ $bundleCourse->title }}</span>
                                                        <a href="{{ route('admin.courses.show', $bundleCourse->id) }}" class="btn btn-xs btn-outline-primary">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @elseif ($payment->subscriptionPlan)
                                    <!-- Subscription Details -->
                                    <h5>Subscription Plan Details</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="40%" class="bg-light">Plan Name</th>
                                                    <td><strong>{{ $payment->subscriptionPlan->name }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Billing Interval</th>
                                                    <td>{{ ucfirst($payment->subscriptionPlan->billing_interval ?? 'Monthly') }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Plan Price</th>
                                                    <td>{{ currency_format($payment->subscriptionPlan->price) }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            @if($payment->userSubscription)
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th width="40%" class="bg-light">Subscription Status</th>
                                                        <td>
                                                            <span class="badge badge-{{ $payment->userSubscription->status == 'active' ? 'success' : 'secondary' }}">
                                                                {{ ucfirst($payment->userSubscription->status ?? 'Active') }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-light">Expires At</th>
                                                        <td>{{ $payment->userSubscription->expires_at ? $payment->userSubscription->expires_at->format('M d, Y') : 'Lifetime / Continuous' }}</td>
                                                    </tr>
                                                </table>
                                            @endif
                                        </div>
                                    </div>
                                @elseif ($payment->enrollment)
                                    <!-- Course Enrollment Details -->
                                    <h5>Enrollment Information</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="40%" class="bg-light">Enrollment ID</th>
                                                    <td>#{{ $payment->enrollment->id }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Enrollment Status</th>
                                                    <td>
                                                        <span class="badge badge-{{ $payment->enrollment->status == 'completed' ? 'success' : ($payment->enrollment->status == 'approved' ? 'primary' : ($payment->enrollment->status == 'pending' ? 'warning' : 'danger')) }}">
                                                            {{ ucfirst($payment->enrollment->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Enrolled Date</th>
                                                    <td>{{ $payment->enrollment->enrolled_at ? $payment->enrollment->enrolled_at->format('M d, Y h:i A') : $payment->enrollment->created_at->format('M d, Y h:i A') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            @if ($payment->enrollment->course)
                                                <h6>Course Information</h6>
                                                <p class="mb-1"><strong>Course:</strong> {{ $payment->enrollment->course->title }}</p>
                                                <p class="mb-2"><strong>Instructor:</strong> {{ $payment->enrollment->course->instructor->name ?? 'N/A' }}</p>
                                                <a href="{{ route('admin.courses.show', $payment->enrollment->course_id) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View Course
                                                </a>
                                                <a href="{{ route('admin.enrollments.show', $payment->enrollment_id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-clipboard-list"></i> View Enrollment Details
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning">No item enrollment record associated with this payment.</div>
                                @endif

                                @if ($student)
                                    <div class="mt-4">
                                        <h6>Student Profile Information</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Name:</strong> {{ $student->name }}</p>
                                                <p class="mb-1"><strong>Email:</strong> {{ $student->email }}</p>
                                                @if ($student->phone)
                                                    <p class="mb-1"><strong>Phone:</strong> {{ $student->phone }}</p>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-user"></i> View Student Profile
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.reject-payment-btn', function() {
                const paymentId = $(this).data('payment-id');
                const amount = $(this).data('amount');

                Swal.fire({
                    title: 'Reject Payment',
                    html: `
                <p>Are you sure you want to reject this payment?</p>
                <p><strong>Amount: ${amount}</strong></p>
                <p>This will also cancel any associated enrollment.</p>
                <textarea id="reject-reason" class="swal2-textarea swal-textarea" placeholder="Enter rejection reason (optional)"></textarea>
            `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="fas fa-times"></i> Reject',
                    cancelButtonText: 'Cancel',
                    preConfirm: () => {
                        return {
                            reason: document.getElementById('reject-reason').value
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const reason = result.value.reason;

                        const form = $('<form>', {
                            'method': 'POST',
                            'action': '{{ route('admin.payments.reject', ':id') }}'
                                .replace(':id', paymentId)
                        });

                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': '_token',
                            'value': '{{ csrf_token() }}'
                        }));

                        if (reason) {
                            form.append($('<input>', {
                                'type': 'hidden',
                                'name': 'reason',
                                'value': reason
                            }));
                        }

                        $('body').append(form);
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
