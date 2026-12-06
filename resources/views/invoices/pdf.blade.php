<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 13px; margin: 0; padding: 15px; background-color: #ffffff; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
        .header { width: 100%; border-bottom: 2px solid #4f46e5; padding-bottom: 15px; margin-bottom: 25px; border-collapse: collapse; }
        .header td { vertical-align: top; }
        .company-title { font-size: 20px; font-weight: bold; color: #4f46e5; margin: 0; }
        .invoice-title { font-size: 18px; font-weight: bold; text-align: right; color: #0f172a; margin: 0; }
        .meta-text { font-size: 12px; color: #64748b; margin-top: 4px; }
        .info-box { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .info-box td { width: 50%; vertical-align: top; }
        .box-label { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 5px; }
        .table-wrap { width: 100%; overflow-x: auto; margin-bottom: 25px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { background-color: #f1f5f9; color: #334155; text-align: left; padding: 10px; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; }
        .table td { padding: 10px; border-bottom: 1px solid #e2e8f0; }
        .text-right { text-align: right; }
        .summary-table { width: 45%; min-width: 240px; margin-left: auto; border-collapse: collapse; margin-bottom: 30px; }
        .summary-table td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; }
        .total-row { font-weight: bold; font-size: 14px; background-color: #f8fafc; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; display: inline-block; }
        .badge-paid { background-color: #dcfce7; color: #15803d; }
        .badge-pending { background-color: #fef3c7; color: #b45309; }
        .footer { text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 15px; margin-top: 30px; }
        @media only screen and (max-width: 600px) {
            body { padding: 10px; font-size: 12px; }
            .header, .header tbody, .header tr, .header td,
            .info-box, .info-box tbody, .info-box tr, .info-box td { display: block; width: 100% !important; text-align: left !important; }
            .invoice-title { text-align: left !important; margin-top: 12px; }
            .info-box td:last-child { margin-top: 15px; }
            .summary-table { width: 100% !important; }
            .table th, .table td { padding: 8px 6px; font-size: 11px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <table class="header">
            <tr>
                <td>
                    <p class="company-title">CRM MANAGEMENT SYSTEM</p>
                    <p class="meta-text">Digital Marketing, Design & Web Solutions</p>
                </td>
                <td class="text-right">
                    <p class="invoice-title">INVOICE #{{ $invoice->invoice_code }}</p>
                    <p class="meta-text">Invoice Date: {{ $invoice->invoice_date->format('d-M-Y') }}</p>
                    <p class="meta-text">Due Date: {{ $invoice->due_date->format('d-M-Y') }}</p>
                </td>
            </tr>
        </table>

        <table class="info-box">
            <tr>
                <td>
                    <div class="box-label">Billed To</div>
                    <strong>{{ $invoice->client->name }}</strong> ({{ $invoice->client->client_code }})<br>
                    {{ $invoice->client->company_name }}<br>
                    @if($invoice->client->phone) Phone: {{ $invoice->client->phone }}<br> @endif
                    @if($invoice->client->email) Email: {{ $invoice->client->email }}<br> @endif
                    @if($invoice->client->address) {{ $invoice->client->address }} @endif
                </td>
                <td class="text-right">
                    <div class="box-label">Payment Status</div>
                    <span class="badge {{ $invoice->status === 'Paid' ? 'badge-paid' : 'badge-pending' }}">
                        {{ strtoupper($invoice->status) }}
                    </span>
                </td>
            </tr>
        </table>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Service / Package Description</th>
                        <th>Category</th>
                        <th>Billing Cycle</th>
                        <th class="text-right">Amount (INR)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>{{ $invoice->client->package->name ?? 'Custom Project Service' }}</strong></td>
                        <td>{{ $invoice->client->package->category ?? 'General' }}</td>
                        <td>{{ $invoice->client->package->billing_type ?? 'One-time' }}</td>
                        <td class="text-right">₹{{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <table class="summary-table">
            <tr>
                <td>Total Billed Amount:</td>
                <td class="text-right">₹{{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Total Amount Paid:</td>
                <td class="text-right" style="color: #15803d;">₹{{ number_format($invoice->paid_amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Balance Due:</td>
                <td class="text-right" style="color: #be123c;">₹{{ number_format($invoice->pending_amount, 2) }}</td>
            </tr>
        </table>

        @if($invoice->payments->count() > 0)
            <div class="box-label">Payment Transaction History</div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Payment ID</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Transaction Ref</th>
                            <th class="text-right">Paid Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $pay)
                        <tr>
                            <td>{{ $pay->payment_code }}</td>
                            <td>{{ $pay->payment_date->format('d-M-Y') }}</td>
                            <td>{{ $pay->method }}</td>
                            <td>{{ $pay->transaction_ref ?? '-' }}</td>
                            <td class="text-right">₹{{ number_format($pay->amount_paid, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="footer">
            Thank you for your business! This is a system-generated invoice.
        </div>
    </div>
</body>
</html>