<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;
use App\Models\ServicePackage;
use App\Models\Staff;
use App\Models\Client;
use App\Models\ClientAssignment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Task;
use App\Models\WorkSubmission;

class CrmSeeder extends Seeder
{
    public function run(): void
    {
        $dp1 = Department::create([
            'dept_code' => 'DP001',
            'name' => 'Graphic Design',
            'status' => 'Active',
        ]);

        $dp2 = Department::create([
            'dept_code' => 'DP002',
            'name' => 'Digital Marketing',
            'status' => 'Active',
        ]);

        $dp3 = Department::create([
            'dept_code' => 'DP003',
            'name' => 'Development',
            'status' => 'Active',
        ]);

        $dp4 = Department::create([
            'dept_code' => 'DP004',
            'name' => 'Data Analytics',
            'status' => 'Active',
        ]);

        $pk1 = ServicePackage::create([
            'package_code' => 'PK001',
            'name' => 'Social Media Basic',
            'category' => 'Digital Marketing',
            'price' => 10000,
            'billing_type' => 'Monthly',
        ]);

        $pk2 = ServicePackage::create([
            'package_code' => 'PK002',
            'name' => 'Design Pack',
            'category' => 'Graphic Design',
            'price' => 7000,
            'billing_type' => 'Monthly',
        ]);

        $pk3 = ServicePackage::create([
            'package_code' => 'PK003',
            'name' => 'Website Starter',
            'category' => 'Website Development',
            'price' => 25000,
            'billing_type' => 'One-time',
        ]);

        $admin = Staff::create([
            'staff_code' => 'ST000',
            'name' => 'Admin User',
            'email' => 'admin@crm.com',
            'password' => Hash::make('12345678'),
            'phone' => '9876543210',
            'department_id' => $dp3->id,
            'designation' => 'System Administrator',
            'role' => 'Admin',
            'joining_date' => '2026-01-01',
            'status' => 'Active',
        ]);

        $st1 = Staff::create([
            'staff_code' => 'ST001',
            'name' => 'Staff 1',
            'email' => 'staff1@crm.com',
            'password' => Hash::make('12345678'),
            'phone' => '9876543211',
            'department_id' => $dp1->id,
            'designation' => 'Graphic Designer',
            'role' => 'Manager',
            'joining_date' => '2026-02-01',
            'status' => 'Active',
        ]);

        $st2 = Staff::create([
            'staff_code' => 'ST002',
            'name' => 'Staff 2',
            'email' => 'staff2@crm.com',
            'password' => Hash::make('12345678'),
            'phone' => '9876543212',
            'department_id' => $dp2->id,
            'designation' => 'Digital Marketer',
            'role' => 'Staff',
            'joining_date' => '2026-03-01',
            'status' => 'Active',
        ]);

        $st3 = Staff::create([
            'staff_code' => 'ST003',
            'name' => 'Staff 3',
            'email' => 'staff3@crm.com',
            'password' => Hash::make('12345678'),
            'phone' => '9876543213',
            'department_id' => $dp3->id,
            'designation' => 'Web Developer',
            'role' => 'Staff',
            'joining_date' => '2026-04-01',
            'status' => 'Active',
        ]);

        $st4 = Staff::create([
            'staff_code' => 'ST004',
            'name' => 'Staff 4',
            'email' => 'staff4@crm.com',
            'password' => Hash::make('12345678'),
            'phone' => '9876543214',
            'department_id' => $dp2->id,
            'designation' => 'SEO Executive',
            'role' => 'Staff',
            'joining_date' => '2026-05-01',
            'status' => 'Active',
        ]);

        $dp1->update(['head_staff_id' => $st1->id]);
        $dp2->update(['head_staff_id' => $st2->id]);
        $dp3->update(['head_staff_id' => $st3->id]);

        $cl1 = Client::create([
            'client_code' => 'CL001',
            'name' => 'Client A',
            'company_name' => 'Company A',
            'email' => 'clienta@example.com',
            'phone' => '9900112233',
            'address' => 'Rajkot, Gujarat',
            'package_id' => $pk1->id,
            'status' => 'Active',
        ]);

        $cl2 = Client::create([
            'client_code' => 'CL002',
            'name' => 'Client B',
            'company_name' => 'Company B',
            'email' => 'clientb@example.com',
            'phone' => '9900112244',
            'address' => 'Ahmedabad, Gujarat',
            'package_id' => $pk2->id,
            'status' => 'Active',
        ]);

        $cl3 = Client::create([
            'client_code' => 'CL003',
            'name' => 'Client C',
            'company_name' => 'Company C',
            'email' => 'clientc@example.com',
            'phone' => '9900112255',
            'address' => 'Surat, Gujarat',
            'package_id' => $pk3->id,
            'status' => 'Active',
        ]);

        $cl4 = Client::create([
            'client_code' => 'CL004',
            'name' => 'Client D',
            'company_name' => 'Company D',
            'email' => 'clientd@example.com',
            'phone' => '9900112266',
            'address' => 'Jamnagar, Gujarat',
            'package_id' => $pk1->id,
            'status' => 'On Hold',
        ]);

        ClientAssignment::create([
            'assignment_code' => 'AS001',
            'client_id' => $cl1->id,
            'staff_id' => $st2->id,
            'work_type' => 'Digital Marketing',
            'status' => 'Active',
        ]);

        ClientAssignment::create([
            'assignment_code' => 'AS002',
            'client_id' => $cl2->id,
            'staff_id' => $st1->id,
            'work_type' => 'Graphic Design',
            'status' => 'Active',
        ]);

        ClientAssignment::create([
            'assignment_code' => 'AS003',
            'client_id' => $cl3->id,
            'staff_id' => $st3->id,
            'work_type' => 'Website Development',
            'status' => 'Active',
        ]);

        ClientAssignment::create([
            'assignment_code' => 'AS004',
            'client_id' => $cl4->id,
            'staff_id' => $st4->id,
            'work_type' => 'SEO',
            'status' => 'Active',
        ]);

        $inv1 = Invoice::create([
            'invoice_code' => 'INV001',
            'client_id' => $cl1->id,
            'invoice_date' => '2026-10-01',
            'due_date' => '2026-10-15',
            'total_amount' => 15000,
            'status' => 'Partially Paid',
        ]);

        $inv2 = Invoice::create([
            'invoice_code' => 'INV002',
            'client_id' => $cl2->id,
            'invoice_date' => '2026-10-03',
            'due_date' => '2026-10-17',
            'total_amount' => 10000,
            'status' => 'Partially Paid',
        ]);

        $inv3 = Invoice::create([
            'invoice_code' => 'INV003',
            'client_id' => $cl3->id,
            'invoice_date' => '2026-10-05',
            'due_date' => '2026-10-20',
            'total_amount' => 12000,
            'status' => 'Paid',
        ]);

        $inv4 = Invoice::create([
            'invoice_code' => 'INV004',
            'client_id' => $cl4->id,
            'invoice_date' => '2026-10-07',
            'due_date' => '2026-10-22',
            'total_amount' => 12000,
            'status' => 'Partially Paid',
        ]);

        Payment::create([
            'payment_code' => 'PAY001',
            'invoice_id' => $inv1->id,
            'payment_date' => '2026-10-05',
            'amount_paid' => 10000,
            'method' => 'UPI',
            'transaction_ref' => 'TXN10001',
        ]);

        Payment::create([
            'payment_code' => 'PAY002',
            'invoice_id' => $inv2->id,
            'payment_date' => '2026-10-06',
            'amount_paid' => 7000,
            'method' => 'Bank Transfer',
            'transaction_ref' => 'TXN10002',
        ]);

        Payment::create([
            'payment_code' => 'PAY003',
            'invoice_id' => $inv3->id,
            'payment_date' => '2026-10-08',
            'amount_paid' => 12000,
            'method' => 'UPI',
            'transaction_ref' => 'TXN10003',
        ]);

        Payment::create([
            'payment_code' => 'PAY004',
            'invoice_id' => $inv4->id,
            'payment_date' => '2026-10-10',
            'amount_paid' => 5000,
            'method' => 'Cash',
            'transaction_ref' => 'TXN10004',
        ]);

        $tk1 = Task::create([
            'task_code' => 'TK001',
            'client_id' => $cl1->id,
            'staff_id' => $st2->id,
            'title' => 'Social Media Posts',
            'description' => 'Create and schedule October social media campaign posts',
            'priority' => 'High',
            'deadline' => '2026-10-25',
            'status' => 'In Progress',
        ]);

        $tk2 = Task::create([
            'task_code' => 'TK002',
            'client_id' => $cl2->id,
            'staff_id' => $st1->id,
            'title' => 'Instagram Post Design',
            'description' => 'Festival branding creatives for Instagram',
            'priority' => 'High',
            'deadline' => '2026-10-24',
            'status' => 'Completed',
            'completed_date' => '2026-10-23',
        ]);

        $tk3 = Task::create([
            'task_code' => 'TK003',
            'client_id' => $cl3->id,
            'staff_id' => $st3->id,
            'title' => 'Website Landing Page',
            'description' => 'Responsive business landing page design and deployment',
            'priority' => 'Medium',
            'deadline' => '2026-10-28',
            'status' => 'Pending',
        ]);

        $tk4 = Task::create([
            'task_code' => 'TK004',
            'client_id' => $cl4->id,
            'staff_id' => $st4->id,
            'title' => 'SEO Audit',
            'description' => 'Complete technical on-page and off-page SEO audit report',
            'priority' => 'Medium',
            'deadline' => '2026-10-26',
            'status' => 'In Progress',
        ]);

        WorkSubmission::create([
            'submission_code' => 'SUB001',
            'task_id' => $tk2->id,
            'staff_id' => $st1->id,
            'file_name' => 'Instagram_Post.png',
            'file_path' => 'submissions/Instagram_Post.png',
            'upload_date' => '2026-10-23',
            'review_status' => 'Awaiting Review',
            'comments' => 'Final festive creative uploaded for review.',
        ]);

        WorkSubmission::create([
            'submission_code' => 'SUB002',
            'task_id' => $tk1->id,
            'staff_id' => $st2->id,
            'file_name' => 'Social_Post_Draft.pdf',
            'file_path' => 'submissions/Social_Post_Draft.pdf',
            'upload_date' => '2026-10-23',
            'review_status' => 'Awaiting Review',
            'comments' => 'Content calendar and captions attached.',
        ]);

        WorkSubmission::create([
            'submission_code' => 'SUB003',
            'task_id' => $tk4->id,
            'staff_id' => $st4->id,
            'file_name' => 'SEO_Audit.xlsx',
            'file_path' => 'submissions/SEO_Audit.xlsx',
            'upload_date' => '2026-10-24',
            'review_status' => 'Submitted',
            'comments' => 'Initial site audit sheet submitted.',
        ]);
    }
}