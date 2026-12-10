<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employment Bond - {{ $staff->staff_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
        }
        .container {
            width: 100%;
            max-width: 780px;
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
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-collapse: collapse;
        }
        .header td {
            vertical-align: top;
        }
        .brand-badge {
            display: inline-block;
            background-color: #eef2ff;
            color: #4f46e5;
            font-size: 9.5px;
            font-weight: bold;
            padding: 3px 9px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .header h1 {
            margin: 0;
            font-size: 19px;
            color: #0f172a;
            letter-spacing: -0.2px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 11px;
            color: #64748b;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .status-signed {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
        }
        .meta-table td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            font-size: 11.5px;
        }
        .meta-table td.label {
            background-color: #f8fafc;
            font-weight: bold;
            color: #475569;
            width: 22%;
        }
        .terms {
            margin-bottom: 26px;
            text-align: justify;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px 20px;
        }
        .terms h3 {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 6px;
            margin: 0 0 12px 0;
        }
        .terms p {
            margin: 0 0 10px 0;
            font-size: 11.5px;
            color: #334155;
        }
        .terms p:last-child {
            margin-bottom: 0;
        }
        .sig-box {
            margin-top: 24px;
            width: 100%;
            border-collapse: collapse;
        }
        .sig-box td {
            width: 50%;
            vertical-align: bottom;
            padding-top: 10px;
            font-size: 11.5px;
        }
        .sig-img {
            height: 58px;
            max-width: 200px;
            border-bottom: 1px solid #64748b;
            margin-bottom: 6px;
            padding-bottom: 4px;
        }
        .sig-line {
            height: 58px;
            border-bottom: 1px solid #64748b;
            width: 200px;
            margin-bottom: 6px;
        }
        .sig-meta {
            font-size: 11px;
            color: #64748b;
        }
        .footer {
            text-align: center;
            font-size: 10.5px;
            color: #64748b;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 13px 20px;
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
                        <span class="brand-badge">Confidential Human Resources Record</span>
                        <h1>Employment Service Bond Agreement</h1>
                        <p>NexusCRM Workspace &bull; Employee Compliance & Onboarding</p>
                    </td>
                    <td style="text-align: right;">
                        <p style="font-size: 12px; font-weight: bold; color: #4f46e5; margin: 0 0 6px 0;">ID: {{ $staff->staff_code }}</p>
                        <span class="status-badge {{ $staff->bond_status === 'Signed' ? 'status-signed' : 'status-pending' }}">
                            {{ strtoupper($staff->bond_status) }}
                        </span>
                    </td>
                </tr>
            </table>

            <table class="meta-table">
                <tr>
                    <td class="label">Employee Name</td>
                    <td><strong>{{ $staff->name }}</strong></td>
                    <td class="label">Staff ID</td>
                    <td><strong>{{ $staff->staff_code }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Designation</td>
                    <td>{{ $staff->designation }}</td>
                    <td class="label">Department</td>
                    <td>{{ $staff->department->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Bond Duration</td>
                    <td><strong style="color: #4f46e5;">{{ $staff->bond_duration }}</strong></td>
                    <td class="label">Bond Amount</td>
                    <td><strong style="color: #0f172a;">INR {{ number_format($staff->bond_amount, 2) }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Joining Date</td>
                    <td>{{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : '-' }}</td>
                    <td class="label">Bond Status</td>
                    <td><strong>{{ $staff->bond_status }}</strong></td>
                </tr>
            </table>

            <div class="terms">
                <h3>Terms &amp; Conditions of Employment Bond</h3>
                <p><strong>1. Service Commitment:</strong> The Employee, <strong>{{ $staff->name }}</strong>, agrees to remain in full-time employment with the Company for a minimum continuous period of <strong>{{ $staff->bond_duration }}</strong> effective from the date of joining.</p>
                <p><strong>2. Confidentiality &amp; Intellectual Property:</strong> All projects, source code, client credentials, and business data handled during employment remain the exclusive property of the Company and shall not be disclosed to any third party.</p>
                <p><strong>3. Breach of Agreement:</strong> Should the Employee leave the organization voluntarily or be terminated for misconduct prior to completion of the agreed <strong>{{ $staff->bond_duration }}</strong> period, the Employee shall be liable to pay <strong>INR {{ number_format($staff->bond_amount, 2) }}</strong> as liquidated damages towards training and onboarding costs.</p>
            </div>

            <table class="sig-box">
                <tr>
                    <td>
                        @if($staff->bond_signature && file_exists(public_path('storage/' . $staff->bond_signature)))
                            <img src="{{ public_path('storage/' . $staff->bond_signature) }}" class="sig-img" alt="Employee Signature"><br>
                        @else
                            <div class="sig-line"></div>
                        @endif
                        <strong style="color: #0f172a;">Employee Signature</strong><br>
                        <span class="sig-meta">Name: {{ $staff->name }}</span><br>
                        <span class="sig-meta">Signed At: {{ $staff->bond_signed_at ? $staff->bond_signed_at->format('d-M-Y h:i A') : 'Pending Signature' }}</span>
                    </td>
                    <td style="text-align: right;">
                        <div class="sig-line" style="margin-left: auto;"></div>
                        <strong style="color: #0f172a;">Authorized Signatory</strong><br>
                        <span class="sig-meta">HR / Management</span><br>
                        <span class="sig-meta">NexusCRM Workspace</span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            This document is an official digital HR agreement record generated by NexusCRM Workspace.
        </div>
    </div>
</body>
</html>