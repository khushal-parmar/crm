<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employment Bond - {{ $staff->staff_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; line-height: 1.6; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; color: #1e1b4b; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #64748b; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .meta-table td { padding: 8px 10px; border: 1px solid #cbd5e1; font-size: 11px; }
        .meta-table td.label { background: #f8fafc; font-weight: bold; width: 25%; }
        .terms { margin-bottom: 25px; text-align: justify; }
        .terms h3 { font-size: 13px; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; }
        .sig-box { margin-top: 30px; width: 100%; }
        .sig-box td { width: 50%; vertical-align: bottom; padding-top: 10px; }
        .sig-img { height: 60px; border-bottom: 1px solid #475569; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Employment Service Bond Agreement</h1>
        <p>Confidential Human Resources Record</p>
    </div>

    <table class="meta-table">
        <tr> 
            <td class="label">Employee Name</td>
            <td>{{ $staff->name }}</td>
            <td class="label">Staff ID</td>
            <td>{{ $staff->staff_code }}</td>
        </tr>
        <tr>
            <td class="label">Designation</td>
            <td>{{ $staff->designation }}</td>
            <td class="label">Department</td>
            <td>{{ $staff->department->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Bond Duration</td>
            <td><strong>{{ $staff->bond_duration }}</strong></td>
            <td class="label">Bond Amount</td>
            <td><strong>INR {{ number_format($staff->bond_amount, 2) }}</strong></td>
        </tr>
        <tr>
            <td class="label">Joining Date</td>
            <td>{{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : '-' }}</td>
            <td class="label">Bond Status</td>
            <td>{{ $staff->bond_status }}</td>
        </tr>
    </table>

    <div class="terms">
        <h3>Terms & Conditions of Employment Bond</h3>
        <p>1. <strong>Service Commitment:</strong> The Employee, <strong>{{ $staff->name }}</strong>, agrees to remain in full-time employment with the Company for a minimum continuous period of <strong>{{ $staff->bond_duration }}</strong> effective from the date of joining.</p>
        <p>2. <strong>Confidentiality & Intellectual Property:</strong> All projects, source code, client credentials, and business data handled during employment remain the exclusive property of the Company and shall not be disclosed to any third party.</p>
        <p>3. <strong>Breach of Agreement:</strong> Should the Employee leave the organization voluntarily or be terminated for misconduct prior to completion of the agreed <strong>{{ $staff->bond_duration }}</strong> period, the Employee shall be liable to pay <strong>INR {{ number_format($staff->bond_amount, 2) }}</strong> as liquidated damages towards training and onboarding costs.</p>
    </div>

    <table class="sig-box">
        <tr>
            <td>
                @if($staff->bond_signature && file_exists(public_path('storage/' . $staff->bond_signature)))
                    <img src="{{ public_path('storage/' . $staff->bond_signature) }}" class="sig-img" alt="Employee Signature"><br>
                @else
                    <div style="height: 60px; border-bottom: 1px solid #475569; width: 200px;"></div>
                @endif
                <strong>Employee Signature</strong><br>
                Name: {{ $staff->name }}<br>
                Signed At: {{ $staff->bond_signed_at ? $staff->bond_signed_at->format('d-M-Y h:i A') : 'Pending' }}
            </td>
            <td style="text-align: right;">
                <div style="height: 60px; border-bottom: 1px solid #475569; width: 200px; margin-left: auto;"></div>
                <strong>Authorized Signatory</strong><br>
                HR / Management<br>
                CRM Management System
            </td>
        </tr>
    </table>
</body>
</html>