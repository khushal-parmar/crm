<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $payment->payment_code }}</title>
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
            max-width: 720px;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        .top-accent {
            height: 6px;
            background-color: #10b981;
            width: 100%;
        }
        .inner-pad {
            padding: 28px 32px;
        }
        .header {
            width: 100%;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-collapse: collapse;
        }
        .header td {
            vertical-align: top;
        }
        .header-right {
            text-align: right;
        }
        .brand-badge {
            display: inline-block;
            background-color: #ecfdf5;
            color: #059669;
            font-size: 10px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
        }
        .subtitle {
            font-size: 11.5px;
            color: #64748b;
            margin: 3px 0 0 0;
        }
        .receipt-code {
            font-size: 15px;
            font-weight: bold;
            color: #059669;
            margin: 0 0 4px 0;
        }
        .meta-text {
            font-size: 11.5px;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .status-badge {
            display: inline-block;
            margin-top: 8px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
            border: 1px solid #e2e8f0;
        }
        .table td {
            padding: 11px 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            word-break: break-word;
            font-size: 12px;
        }
        .label {
            font-weight: bold;
            color: #475569;
            background-color: #f8fafc;
            width: 38%;
        }
        .amount-box {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 18px 20px;
            text-align: center;
            border-radius: 10px;
        }
        .amount-label {
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #065f46;
            margin: 0 0 6px 0;
        }
        .amount-val {
            font-size: 24px;
            font-weight: bold;
            color: #047857;
            margin: 0;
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
            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100% !important;
                text-align: left !important;
            }
            .header-right { text-align: left !important; margin-top: 12px; }
            .table td { padding: 8px 10px; border-bottom: none; }
            .table tr { border-bottom: 1px solid #e2e8f0; }
            .label { width: 100% !important; padding-bottom: 3px !important; }
            .amount-val { font-size: 20px; }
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
                        <span class="brand-badge">Verified Payment Voucher</span>
                        <p class="title">PAYMENT RECEIPT</p>
                        <p class="subtitle">NexusCRM Workspace</p>
                    </td>
                    <td class="header-right">
                        <p class="receipt-code">Receipt #: {{ $payment->payment_code }}</p>
                        <p class="meta-text"><strong>Payment Date:</strong> {{ $payment->payment_date->format('d-M-Y') }}</p>
                        <span class="status-badge">Verified & Settled</span>
                    </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <td class="label">Received From:</td>
                    <td><strong>{{ $payment->invoice->client->name }}</strong> ({{ $payment->invoice->client->company_name }})</td>
                </tr>
                <tr>
                    <td class="label">Against Invoice:</td>
                    <td><strong>{{ $payment->invoice->invoice_code }}</strong> (Total Invoice: ₹{{ number_format($payment->invoice->total_amount, 2) }})</td>
                </tr>
                <tr>
                    <td class="label">Payment Method:</td>
                    <td><strong>{{ $payment->method }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Transaction Reference:</td>
                    <td>{{ $payment->transaction_ref ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Remaining Invoice Balance:</td>
                    <td style="color: #be123c; font-weight: bold;">₹{{ number_format($payment->invoice->pending_amount, 2) }}</td>
                </tr>
            </table>

            <div class="amount-box">
                <p class="amount-label">Total Amount Received</p>
                <p class="amount-val">₹{{ number_format($payment->amount_paid, 2) }}</p>
            </div>
        </div>

        <div class="footer">
            Thank you for your payment! This is an official computer-generated payment receipt.
        </div>
    </div>
</body>
</html>