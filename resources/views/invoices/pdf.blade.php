<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 12.5px;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
            line-height: 1.5;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        .top-accent {
            height: 6px;
            background-color: #4f46e5;
            width: 100%;
        }
        .inner-pad {
            padding: 28px 32px;
        }
        .header {
            width: 100%;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-collapse: collapse;
        }
        .header td {
            vertical-align: top;
        }
        .brand-badge {
            display: inline-block;
            background-color: #eef2ff;
            color: #4f46e5;
            font-size: 10px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .company-title {
            font-size: 21px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
        }
        .meta-text {
            font-size: 11.5px;
            color: #64748b;
            margin: 3px 0 0 0;
        }
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            color: #4f46e5;
            margin: 0 0 6px 0;
        }
        .info-box {
            width: 100%;
            margin-bottom: 24px;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }
        .info-box td {
            width: 50%;
            vertical-align: top;
            padding: 16px 18px;
        }
        .box-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .client-name {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }
        .client-code {
            font-size: 11px;
            color: #4f46e5;
            font-weight: bold;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 24px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            background-color: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 10px 12px;
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        .text-right {
            text-align: right;
        }
        .summary-table {
            width: 48%;
            min-width: 250px;
            margin-left: auto;
            border-collapse: collapse;
            margin-bottom: 28px;
            border: 1px solid #e2e8f0;
        }
        .summary-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
        }
        .total-row {
            font-weight: bold;
            font-size: 13.5px;
            background-color: #f8fafc;
        }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: bold;
            display: inline-block;
            letter-spacing: 0.4px;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
        }
        .section-heading {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            font-weight: bold;
            margin: 0 0 10px 0;
        }
        .footer {
            text-align: center;
            font-size: 11px;
            color: #64748b;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 14px 20px;
        }
        @media only screen and (max-width: 600px) {
            body { padding: 8px; font-size: 12px; }
            .inner-pad { padding: 18px 16px; }
            .header, .header tbody, .header tr, .header td,
            .info-box, .info-box tbody, .info-box tr, .info-box td {
                display: block;
                width: 100% !important;
                text-align: left !important;
            }
            .invoice-title { text-align: left !important; margin-top: 14px; }
            .info-box td:last-child { border-top: 1px solid #e2e8f0; }
            .summary-table { width: 100% !important; }
            .table th, .table td { padding: 8px 6px; font-size: 11px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-accent"></div>
        <div class="inner-pad">
            <table class="header">
                <tr>
                    <td>
                        <span class="brand-badge">Official Tax & Billing Invoice</span>
                        <p class="company-title">NexusCRM Workspace</p>
                        <p class="meta-text">Digital Marketing, Design & Web Solutions</p>
                    </td>
                    <td class="text-right">
                        <p class="invoice-title">INVOICE #{{ $invoice->invoice_code }}</p>
                        <p class="meta-text"><strong>Invoice Date:</strong> {{ $invoice->invoice_date->format('d-M-Y') }}</p>
                        <p class="meta-text"><strong>Due Date:</strong> {{ $invoice->due_date->format('d-M-Y') }}</p>
                    </td>
                </tr>
            </table>

            <table class="info-box">
                <tr>
                    <td>
                        <div class="box-label">Billed To</div>
                        <span class="client-name">{{ $invoice->client->name }}</span>
                        <span class="client-code">({{ $invoice->client->client_code }})</span><br>
                        <strong>{{ $invoice->client->company_name }}</strong><br>
                        @if($invoice->client->phone)
                            <span class="meta-text">Phone: {{ $invoice->client->phone }}</span><br>
                        @endif
                        @if($invoice->client->email)
                            <span class="meta-text">Email: {{ $invoice->client->email }}</span><br>
                        @endif
                        @if($invoice->client->address)
                            <span class="meta-text">{{ $invoice->client->address }}</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="box-label">Payment Status</div>
                        <span class="badge {{ $invoice->status === 'Paid' ? 'badge-paid' : 'badge-pending' }}">
                            {{ strtoupper($invoice->status) }}
                        </span>
                        <p class="meta-text" style="margin-top: 10px;">
                            Currency: <strong>INR (₹)</strong>
                        </p>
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
                            <td class="text-right"><strong>₹{{ number_format($invoice->total_amount, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <table class="summary-table">
                <tr>
                    <td>Total Billed Amount:</td>
                    <td class="text-right"><strong>₹{{ number_format($invoice->total_amount, 2) }}</strong></td>
                </tr>
                <tr>
                    <td>Total Amount Paid:</td>
                    <td class="text-right" style="color: #15803d; font-weight: bold;">₹{{ number_format($invoice->paid_amount, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Balance Due:</td>
                    <td class="text-right" style="color: #be123c;">₹{{ number_format($invoice->pending_amount, 2) }}</td>
                </tr>
            </table>

            @if($invoice->payments->count() > 0)
                <p class="section-heading">Payment Transaction History</p>
                <div class="table-wrap" style="margin-bottom: 0;">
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
                                <td><strong>{{ $pay->payment_code }}</strong></td>
                                <td>{{ $pay->payment_date->format('d-M-Y') }}</td>
                                <td>{{ $pay->method }}</td>
                                <td>{{ $pay->transaction_ref ?? '-' }}</td>
                                <td class="text-right" style="color: #15803d; font-weight: bold;">₹{{ number_format($pay->amount_paid, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="footer">
            Thank you for your business! This is a computer-generated invoice and requires no physical signature.
        </div>
    </div>
</body>
</html>