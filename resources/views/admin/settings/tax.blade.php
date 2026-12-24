@extends('layouts.admin')

@section('title', 'VAT, Tax & GST Configuration')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></div>
        <div class="breadcrumb-item">VAT, Tax & GST</div>
    </div>
@endsection

@section('main-content')
    <div class="section-body">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="section-title mb-1">VAT, Tax & GST Configuration</h2>
                    <p class="section-lead mb-0 mt-2">
                        Manage platform-wide tax rules. Enable or disable VAT, Tax, and GST individually with percentage or fixed calculations.
                    </p>
                </div>
                <div class="mb-3 mb-md-0">
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Settings
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.settings.tax.update') }}" method="POST" id="taxSettingsForm">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Tax Configurations Column -->
                <div class="col-lg-8">
                    <!-- Global Business Tax ID Card -->
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h4 class="text-dark font-weight-bold mb-0">
                                <i class="fas fa-building mr-2 text-primary"></i> General Business Registration
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-0">
                                <label for="tax_number" class="font-weight-600">Company / Platform Tax Number (Optional)</label>
                                <input type="text" name="tax_number" id="tax_number" 
                                    class="form-control @error('tax_number') is-invalid @enderror"
                                    placeholder="e.g. EU123456789 or US-EIN-987654321"
                                    value="{{ old('tax_number', $taxSettings['tax_number'] ?? '') }}">
                                <small class="form-text text-muted">
                                    This tax identifier will be displayed on student invoices, checkout receipts, and payment logs.
                                </small>
                                @error('tax_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- 1. VAT Card -->
                    @php($vat = $taxSettings['vat'] ?? [])
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h4 class="text-dark font-weight-bold mb-0">
                                <i class="fas fa-percentage mr-2 text-info"></i> VAT (Value Added Tax)
                            </h4>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="vat_enabled" class="custom-control-input tax-toggle" id="vat_enabled" value="1"
                                    {{ old('vat_enabled', !empty($vat['enabled'])) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="vat_enabled" id="vat_status_label">
                                    {{ old('vat_enabled', !empty($vat['enabled'])) ? 'Enabled' : 'Disabled' }}
                                </label>
                            </div>
                        </div>
                        <div class="card-body {{ old('vat_enabled', !empty($vat['enabled'])) ? '' : 'bg-light text-muted' }}" id="vat_fields_wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vat_title" class="font-weight-600">Display Label</label>
                                        <input type="text" name="vat_title" id="vat_title" class="form-control tax-input"
                                            value="{{ old('vat_title', $vat['title'] ?? 'VAT') }}" placeholder="VAT">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vat_tax_number" class="font-weight-600">VAT Registration ID</label>
                                        <input type="text" name="vat_tax_number" id="vat_tax_number" class="form-control"
                                            value="{{ old('vat_tax_number', $vat['tax_number'] ?? '') }}" placeholder="e.g. VAT-987654">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vat_type" class="font-weight-600">Calculation Mode</label>
                                        <select name="vat_type" id="vat_type" class="form-control tax-input">
                                            <option value="percentage" {{ old('vat_type', $vat['type'] ?? 'percentage') === 'percentage' ? 'selected' : '' }}>
                                                Percentage of Subtotal (%)
                                            </option>
                                            <option value="fixed" {{ old('vat_type', $vat['type'] ?? 'percentage') === 'fixed' ? 'selected' : '' }}>
                                                Fixed Amount per Order ({{ currency_code() }})
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vat_rate" class="font-weight-600">Rate / Amount</label>
                                        <div class="input-group">
                                            <input type="number" name="vat_rate" id="vat_rate" step="0.01" min="0"
                                                value="{{ old('vat_rate', $vat['rate'] ?? 0) }}" class="form-control tax-input">
                                            <div class="input-group-append">
                                                <span class="input-group-text vat-suffix">
                                                    {{ old('vat_type', $vat['type'] ?? 'percentage') === 'fixed' ? currency_code() : '%' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Standard Tax Card -->
                    @php($tax = $taxSettings['tax'] ?? [])
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h4 class="text-dark font-weight-bold mb-0">
                                <i class="fas fa-file-invoice-dollar mr-2 text-primary"></i> Standard / Sales Tax
                            </h4>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="tax_enabled" class="custom-control-input tax-toggle" id="tax_enabled" value="1"
                                    {{ old('tax_enabled', !empty($tax['enabled'])) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="tax_enabled" id="tax_status_label">
                                    {{ old('tax_enabled', !empty($tax['enabled'])) ? 'Enabled' : 'Disabled' }}
                                </label>
                            </div>
                        </div>
                        <div class="card-body {{ old('tax_enabled', !empty($tax['enabled'])) ? '' : 'bg-light text-muted' }}" id="tax_fields_wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tax_title" class="font-weight-600">Display Label</label>
                                        <input type="text" name="tax_title" id="tax_title" class="form-control tax-input"
                                            value="{{ old('tax_title', $tax['title'] ?? 'Tax') }}" placeholder="Tax / Sales Tax">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tax_tax_number" class="font-weight-600">Tax Identification ID</label>
                                        <input type="text" name="tax_tax_number" id="tax_tax_number" class="form-control"
                                            value="{{ old('tax_tax_number', $tax['tax_number'] ?? '') }}" placeholder="e.g. TAX-123456">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tax_type" class="font-weight-600">Calculation Mode</label>
                                        <select name="tax_type" id="tax_type" class="form-control tax-input">
                                            <option value="percentage" {{ old('tax_type', $tax['type'] ?? 'percentage') === 'percentage' ? 'selected' : '' }}>
                                                Percentage of Subtotal (%)
                                            </option>
                                            <option value="fixed" {{ old('tax_type', $tax['type'] ?? 'percentage') === 'fixed' ? 'selected' : '' }}>
                                                Fixed Amount per Order ({{ currency_code() }})
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tax_rate" class="font-weight-600">Rate / Amount</label>
                                        <div class="input-group">
                                            <input type="number" name="tax_rate" id="tax_rate" step="0.01" min="0"
                                                value="{{ old('tax_rate', $tax['rate'] ?? 0) }}" class="form-control tax-input">
                                            <div class="input-group-append">
                                                <span class="input-group-text tax-suffix">
                                                    {{ old('tax_type', $tax['type'] ?? 'percentage') === 'fixed' ? currency_code() : '%' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. GST Card -->
                    @php($gst = $taxSettings['gst'] ?? [])
                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h4 class="text-dark font-weight-bold mb-0">
                                <i class="fas fa-coins mr-2 text-warning"></i> GST (Goods and Services Tax)
                            </h4>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="gst_enabled" class="custom-control-input tax-toggle" id="gst_enabled" value="1"
                                    {{ old('gst_enabled', !empty($gst['enabled'])) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="gst_enabled" id="gst_status_label">
                                    {{ old('gst_enabled', !empty($gst['enabled'])) ? 'Enabled' : 'Disabled' }}
                                </label>
                            </div>
                        </div>
                        <div class="card-body {{ old('gst_enabled', !empty($gst['enabled'])) ? '' : 'bg-light text-muted' }}" id="gst_fields_wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gst_title" class="font-weight-600">Display Label</label>
                                        <input type="text" name="gst_title" id="gst_title" class="form-control tax-input"
                                            value="{{ old('gst_title', $gst['title'] ?? 'GST') }}" placeholder="GST">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gst_tax_number" class="font-weight-600">GSTIN / Tax ID</label>
                                        <input type="text" name="gst_tax_number" id="gst_tax_number" class="form-control"
                                            value="{{ old('gst_tax_number', $gst['tax_number'] ?? '') }}" placeholder="e.g. 22AAAAA0000A1Z5">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gst_type" class="font-weight-600">Calculation Mode</label>
                                        <select name="gst_type" id="gst_type" class="form-control tax-input">
                                            <option value="percentage" {{ old('gst_type', $gst['type'] ?? 'percentage') === 'percentage' ? 'selected' : '' }}>
                                                Percentage of Subtotal (%)
                                            </option>
                                            <option value="fixed" {{ old('gst_type', $gst['type'] ?? 'percentage') === 'fixed' ? 'selected' : '' }}>
                                                Fixed Amount per Order ({{ currency_code() }})
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gst_rate" class="font-weight-600">Rate / Amount</label>
                                        <div class="input-group">
                                            <input type="number" name="gst_rate" id="gst_rate" step="0.01" min="0"
                                                value="{{ old('gst_rate', $gst['rate'] ?? 0) }}" class="form-control tax-input">
                                            <div class="input-group-append">
                                                <span class="input-group-text gst-suffix">
                                                    {{ old('gst_type', $gst['type'] ?? 'percentage') === 'fixed' ? currency_code() : '%' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white px-0 py-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-lg px-4 shadow-sm">
                            <i class="fas fa-save mr-2"></i> Save Tax Settings
                        </button>
                    </div>
                </div>

                <!-- Live Preview & Calculator Column -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 20px; z-index: 9;">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0 font-weight-bold">
                                <i class="fas fa-calculator mr-2"></i> Live Tax Calculator Preview
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-3">
                                Test how taxes will compute dynamically on Course, Bundle, or Subscription checkout in real time.
                            </p>

                            <div class="form-group mb-3">
                                <label class="font-weight-600 small text-uppercase">Sample Order Subtotal</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ currency_symbol() }}</span>
                                    </div>
                                    <input type="number" id="preview_subtotal" value="100.00" min="0" step="1" class="form-control font-weight-bold">
                                </div>
                            </div>

                            <div class="bg-light p-3 rounded border mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Item Subtotal:</span>
                                    <span class="font-weight-600" id="calc_subtotal">$100.00</span>
                                </div>

                                <div class="d-flex justify-content-between mb-2" id="calc_vat_row">
                                    <span class="text-muted" id="calc_vat_label">VAT (0%):</span>
                                    <span class="font-weight-600 text-info" id="calc_vat_val">$0.00</span>
                                </div>

                                <div class="d-flex justify-content-between mb-2" id="calc_tax_row">
                                    <span class="text-muted" id="calc_tax_label">Tax (0%):</span>
                                    <span class="font-weight-600 text-primary" id="calc_tax_val">$0.00</span>
                                </div>

                                <div class="d-flex justify-content-between mb-2" id="calc_gst_row">
                                    <span class="text-muted" id="calc_gst_label">GST (0%):</span>
                                    <span class="font-weight-600 text-warning" id="calc_gst_val">$0.00</span>
                                </div>

                                <hr class="my-2">

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Total Taxes:</span>
                                    <span class="font-weight-bold text-dark" id="calc_total_tax">$0.00</span>
                                </div>

                                <div class="d-flex justify-content-between pt-2 border-top">
                                    <span class="font-weight-bold text-dark h6 mb-0">Total Payable:</span>
                                    <span class="font-weight-bold text-success h5 mb-0" id="calc_grand_total">$100.00</span>
                                </div>
                            </div>

                            <div class="alert alert-light border mb-0 small">
                                <i class="fas fa-shield-alt mr-1 text-success"></i> <strong>Financial Isolation:</strong> Taxes are collected into platform reserves and excluded from instructor commission splits.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function($) {
        'use strict';

        const currencySymbol = '{{ currency_symbol() }}';
        const currencyCode = '{{ currency_code() }}';

        function updateTypeSuffix(typeSelectId, suffixClass) {
            const val = $(typeSelectId).val();
            $('.' + suffixClass).text(val === 'fixed' ? currencyCode : '%');
        }

        $('#vat_type').on('change', function() { updateTypeSuffix('#vat_type', 'vat-suffix'); updateCalculation(); });
        $('#tax_type').on('change', function() { updateTypeSuffix('#tax_type', 'tax-suffix'); updateCalculation(); });
        $('#gst_type').on('change', function() { updateTypeSuffix('#gst_type', 'gst-suffix'); updateCalculation(); });

        $('.tax-toggle').on('change', function() {
            const id = $(this).attr('id');
            const isChecked = $(this).is(':checked');
            const targetWrapper = '#' + id.replace('_enabled', '_fields_wrapper');
            const labelTarget = '#' + id.replace('_enabled', '_status_label');

            $(labelTarget).text(isChecked ? 'Enabled' : 'Disabled');
            if (isChecked) {
                $(targetWrapper).removeClass('bg-light text-muted');
            } else {
                $(targetWrapper).addClass('bg-light text-muted');
            }
            updateCalculation();
        });

        $('.tax-input, #preview_subtotal').on('input change', function() {
            updateCalculation();
        });

        function formatCurrency(amount) {
            return currencySymbol + parseFloat(amount).toFixed(2);
        }

        function updateCalculation() {
            const subtotal = Math.max(0, parseFloat($('#preview_subtotal').val()) || 0);

            // VAT
            const vatEnabled = $('#vat_enabled').is(':checked');
            const vatTitle = $('#vat_title').val() || 'VAT';
            const vatType = $('#vat_type').val();
            const vatRate = parseFloat($('#vat_rate').val()) || 0;
            let vatAmount = 0;
            if (vatEnabled && subtotal > 0) {
                vatAmount = vatType === 'fixed' ? Math.min(subtotal, vatRate) : (subtotal * (vatRate / 100));
            }

            // Tax
            const taxEnabled = $('#tax_enabled').is(':checked');
            const taxTitle = $('#tax_title').val() || 'Tax';
            const taxType = $('#tax_type').val();
            const taxRate = parseFloat($('#tax_rate').val()) || 0;
            let taxAmount = 0;
            if (taxEnabled && subtotal > 0) {
                taxAmount = taxType === 'fixed' ? Math.min(subtotal, taxRate) : (subtotal * (taxRate / 100));
            }

            // GST
            const gstEnabled = $('#gst_enabled').is(':checked');
            const gstTitle = $('#gst_title').val() || 'GST';
            const gstType = $('#gst_type').val();
            const gstRate = parseFloat($('#gst_rate').val()) || 0;
            let gstAmount = 0;
            if (gstEnabled && subtotal > 0) {
                gstAmount = gstType === 'fixed' ? Math.min(subtotal, gstRate) : (subtotal * (gstRate / 100));
            }

            const totalTax = vatAmount + taxAmount + gstAmount;
            const grandTotal = subtotal + totalTax;

            // Render
            $('#calc_subtotal').text(formatCurrency(subtotal));

            if (vatEnabled) {
                $('#calc_vat_row').show();
                $('#calc_vat_label').text(vatTitle + (vatType === 'percentage' ? ' (' + vatRate + '%)' : ' (Fixed)') + ':');
                $('#calc_vat_val').text(formatCurrency(vatAmount));
            } else {
                $('#calc_vat_row').hide();
            }

            if (taxEnabled) {
                $('#calc_tax_row').show();
                $('#calc_tax_label').text(taxTitle + (taxType === 'percentage' ? ' (' + taxRate + '%)' : ' (Fixed)') + ':');
                $('#calc_tax_val').text(formatCurrency(taxAmount));
            } else {
                $('#calc_tax_row').hide();
            }

            if (gstEnabled) {
                $('#calc_gst_row').show();
                $('#calc_gst_label').text(gstTitle + (gstType === 'percentage' ? ' (' + gstRate + '%)' : ' (Fixed)') + ':');
                $('#calc_gst_val').text(formatCurrency(gstAmount));
            } else {
                $('#calc_gst_row').hide();
            }

            $('#calc_total_tax').text(formatCurrency(totalTax));
            $('#calc_grand_total').text(formatCurrency(grandTotal));
        }

        // Initialize on load
        updateCalculation();
    })(jQuery);
</script>
@endpush
