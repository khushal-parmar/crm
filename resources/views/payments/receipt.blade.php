<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $payment->payment_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 13px; margin: 0; padding: 15px; background-color: #ffffff; }
        .box { width: 100%; max-width: 700px; margin: 0 auto; border: 2px solid #10b981; border-radius: 8px; padding: 20px; }
        .header { width: 100%; border-bottom: 1px solid #cbd5e1; padding-bottom: 15px; margin-bottom: 20px; border-collapse: collapse; }
        .header td { vertical-align: top; }
        .header-right { text-align: right; }
        .title { font-size: 20px; font-weight: bold; color: #10b981; margin: 0; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px; }
        .table td { padding: 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; word-break: break-word; }
        .label { font-weight: bold; color: #475569; width: 40%; }
        .amount-box { background-color: #ecfdf5; border: 1px solid #a7f3d0; padding: 15px; text-align: center; border-radius: 6px; margin-top: 15px; }
        .amount-val { font-size: 22px; font-weight: bold; color: #047857; margin: 0; }
        .footer { text-align: center; font-size: 11px; color: #94a3b8; margin-top: 25px; }
        @media only screen and (max-width: 600px) {
            body { padding: 10px; font-size: 12px; }
            .box { padding: 14px; }
            .header, .header tbody, .header tr, .header td,
            .table, .table tbody, .table tr, .table td { display: block; width: 100% !important; text-align: left !important; }
            .header-right { text-align: left !important; margin-top: 10px; }
            .table td { padding: 6px 0; border-bottom: none; }
            .table tr { border-bottom: 1px solid #e2e8f0; padding: 6px 0; }
            .label { width: 100% !important; padding-bottom: 2px !important; }
            .amount-val { font-size: 19px; }
        }
    </style>
</head>
<body>
    <div class="box">
        <table class="header">
            <tr>
                <td>
                    <p class="title">PAYMENT RECEIPT</p>
                    <p style="font-size: 12px; color: #64748b; margin: 4px 0 0;">CRM Management System</p>
                </td>
                <td class="header-right">
                    <strong>Receipt #: {{ $payment->payment_code }}</strong><br>
                    <span style="font-size: 12px; color: #64748b;">Date: {{ $payment->payment_date->format('d-M-Y') }}</span>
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
                <td>{{ $payment->invoice->invoice_code }} (Total Invoice: ₹{{ number_format($payment->invoice->total_amount, 2) }})</td>
            </tr>
            <tr>
                <td class="label">Payment Method:</td>
                <td>{{ $payment->method }}</td>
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
            <p style="font-size: 11px; text-transform: uppercase; color: #065f46; margin: 0 0 5px;">Amount Received</p>
            <p class="amount-val">₹{{ number_format($payment->amount_paid, 2) }}</p>
        </div>

        <div class="footer">
            This is an official computer-generated payment receipt.
        </div>
    </div>
</body>
</html>