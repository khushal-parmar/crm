-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 04:18 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crm_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('Active','Inactive','On Hold','Completed') NOT NULL DEFAULT 'Active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_code`, `name`, `company_name`, `email`, `password`, `phone`, `address`, `package_id`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'CL001', 'Client A', 'Company A', 'clienta@example.com', NULL, '9900112233', 'Rajkot, Gujarat', 1, 'Active', NULL, '2026-11-19 23:41:55', '2026-11-19 23:41:55'),
(2, 'CL002', 'Client B', 'Company B', 'clientb@example.com', NULL, '9900112244', 'Ahmedabad, Gujarat', 2, 'Active', NULL, '2026-11-19 23:41:55', '2026-11-19 23:41:55'),
(3, 'CL003', 'Client C', 'Company C', 'clientc@example.com', NULL, '9900112255', 'Surat, Gujarat', 3, 'Active', NULL, '2026-11-19 23:41:55', '2026-11-19 23:41:55'),
(4, 'CL004', 'Client D', 'Company D', 'clientd@example.com', NULL, '9900112266', 'Jamnagar, Gujarat', 1, 'On Hold', NULL, '2026-11-19 23:41:55', '2026-11-19 23:41:55'),
(5, 'CL005', 'demo', 'black madhav', 'demo123@gmail.com', '$2y$12$XJ6.MkaObOmdHpZ23Ap5FeU5c3j3DH7JmDA4tAq.3TMEsE0ni7TLK', '987653211', 'jamnagar', 2, 'Active', NULL, '2026-11-20 00:35:30', '2026-11-20 00:35:30');

-- --------------------------------------------------------

--
-- Table structure for table `client_assignments`
--

CREATE TABLE `client_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assignment_code` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `work_type` varchar(255) NOT NULL,
  `status` enum('Active','Completed','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `client_assignments`
--

INSERT INTO `client_assignments` (`id`, `assignment_code`, `client_id`, `staff_id`, `work_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'AS001', 1, 3, 'Digital Marketing', 'Active', '2026-11-19 23:41:55', '2026-11-19 23:41:55'),
(2, 'AS002', 2, 2, 'Graphic Design', 'Active', '2026-11-19 23:41:55', '2026-11-19 23:41:55'),
(3, 'AS003', 3, 4, 'Website Development', 'Active', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(4, 'AS004', 4, 5, 'SEO', 'Active', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(5, 'AS005', 5, 2, 'poster', 'Active', '2026-11-20 00:38:56', '2026-11-20 00:38:56'),
(6, 'AS006', 5, 2, 'poster', 'Active', '2026-11-20 00:46:52', '2026-11-20 00:46:52');

-- --------------------------------------------------------

--
-- Table structure for table `crm_notifications`
--

CREATE TABLE `crm_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `recipient_type` varchar(255) NOT NULL,
  `recipient_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `crm_notifications`
--

INSERT INTO `crm_notifications` (`id`, `recipient_type`, `recipient_id`, `title`, `message`, `link`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'staff', 3, 'Submission Submitted', 'Your upload SUB004 was marked as Submitted', 'http://127.0.0.1:8000/submissions', 0, '2026-11-24 05:12:17', '2026-11-24 05:12:17'),
(2, 'client', 1, 'Monthly Recurring Invoice', 'Monthly invoice INV006 (₹10,000.00) generated.', 'http://127.0.0.1:8000/client/dashboard', 0, '2026-11-26 05:07:28', '2026-11-26 05:07:28'),
(3, 'client', 2, 'Monthly Recurring Invoice', 'Monthly invoice INV007 (₹7,000.00) generated.', 'http://127.0.0.1:8000/client/dashboard', 0, '2026-11-26 05:07:28', '2026-11-26 05:07:28');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dept_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `head_staff_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `dept_code`, `name`, `head_staff_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'DP001', 'Graphic Design', 2, 'Active', '2026-11-19 23:41:51', '2026-11-19 23:41:55'),
(2, 'DP002', 'Digital Marketing', 3, 'Active', '2026-11-19 23:41:51', '2026-11-19 23:41:55'),
(3, 'DP003', 'Development', 4, 'Active', '2026-11-19 23:41:51', '2026-11-19 23:41:55'),
(4, 'DP004', 'Data Analytics', NULL, 'Active', '2026-11-19 23:41:51', '2026-11-19 23:41:51');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_code` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Paid','Partially Paid','Pending','Overdue') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_code`, `client_id`, `invoice_date`, `due_date`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 'INV001', 1, '2026-10-01', '2026-10-15', 15000.00, 'Paid', '2026-11-19 23:41:56', '2026-11-20 00:37:12'),
(2, 'INV002', 2, '2026-10-03', '2026-10-17', 10000.00, 'Partially Paid', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(3, 'INV003', 3, '2026-10-05', '2026-10-20', 12000.00, 'Paid', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(4, 'INV004', 4, '2026-10-07', '2026-10-22', 12000.00, 'Partially Paid', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(5, 'INV005', 5, '2026-11-20', '2026-12-05', 7000.00, 'Pending', '2026-11-20 00:40:23', '2026-11-20 00:40:23'),
(6, 'INV006', 1, '2026-11-26', '2026-12-11', 10000.00, 'Pending', '2026-11-26 05:07:28', '2026-11-26 05:07:28'),
(7, 'INV007', 2, '2026-11-26', '2026-12-11', 7000.00, 'Pending', '2026-11-26 05:07:28', '2026-11-26 05:07:28');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_20_050159_create_departments_table', 1),
(5, '2026_11_20_050201_create_service_packages_table', 1),
(6, '2026_11_20_050202_create_staff_table', 1),
(7, '2026_11_20_050203_create_clients_table', 1),
(8, '2026_11_20_050204_create_client_assignments_table', 1),
(9, '2026_11_20_050205_create_invoices_table', 1),
(10, '2026_11_20_050206_create_payments_table', 1),
(11, '2026_11_20_050207_create_tasks_table', 1),
(12, '2026_11_20_050209_create_work_submissions_table', 1),
(13, '2026_11_20_055122_add_password_to_clients_table', 2),
(14, '2026_11_20_143109_add_client_feedback_to_work_submissions_table', 3),
(15, '2026_11_20_143115_create_task_activities_table', 3),
(16, '2026_11_20_143116_create_crm_notifications_table', 3),
(17, '2026_12_02_102603_add_bond_fields_to_staff_table', 4),
(18, '2026_12_02_102605_create_staff_documents_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_code` varchar(255) NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `payment_date` date NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `method` enum('UPI','Bank Transfer','Cash','Card','Cheque') NOT NULL DEFAULT 'UPI',
  `transaction_ref` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `payment_code`, `invoice_id`, `payment_date`, `amount_paid`, `method`, `transaction_ref`, `created_at`, `updated_at`) VALUES
(1, 'PAY001', 1, '2026-10-05', 10000.00, 'UPI', 'TXN10001', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(2, 'PAY002', 2, '2026-10-06', 7000.00, 'Bank Transfer', 'TXN10002', '2026-11-19 23:41:56', '2026-11-19 23:41:56'),
(3, 'PAY003', 3, '2026-10-08', 12000.00, 'UPI', 'TXN10003', '2026-11-19 23:41:57', '2026-11-19 23:41:57'),
(4, 'PAY004', 4, '2026-10-10', 5000.00, 'Cash', 'TXN10004', '2026-11-19 23:41:57', '2026-11-19 23:41:57'),
(5, 'PAY005', 1, '2026-11-20', 5000.00, 'Cash', '1', '2026-11-20 00:37:12', '2026-11-20 00:37:12');

-- --------------------------------------------------------

--
-- Table structure for table `service_packages`
--

CREATE TABLE `service_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `package_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `billing_type` enum('Monthly','One-time','Quarterly','Yearly') NOT NULL DEFAULT 'Monthly',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_packages`
--

INSERT INTO `service_packages` (`id`, `package_code`, `name`, `category`, `price`, `billing_type`, `created_at`, `updated_at`) VALUES
(1, 'PK001', 'Social Media Basic', 'Digital Marketing', 10000.00, 'Monthly', '2026-11-19 23:41:52', '2026-11-19 23:41:52'),
(2, 'PK002', 'Design Pack', 'Graphic Design', 7000.00, 'Monthly', '2026-11-19 23:41:52', '2026-11-19 23:41:52'),
(3, 'PK003', 'Website Starter', 'Website Development', 25000.00, 'One-time', '2026-11-19 23:41:52', '2026-11-19 23:41:52');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('09fL1SrqEfh8QF1pGVRCJzR0O7nxGGrcWDEY4KxH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUkJTRDNOa2NPSEtHbWVic1IxcW5FOXlpQnVPS0Fqak9TUnh1dDV6dCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1796385232);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `staff_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `designation` varchar(255) NOT NULL,
  `role` enum('Admin','Manager','Staff') NOT NULL DEFAULT 'Staff',
  `joining_date` date DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `bond_duration` varchar(255) NOT NULL DEFAULT 'No Bond',
  `bond_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bond_status` varchar(255) NOT NULL DEFAULT 'Not Required',
  `bond_signature` varchar(255) DEFAULT NULL,
  `bond_signed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `staff_code`, `name`, `email`, `password`, `phone`, `department_id`, `designation`, `role`, `joining_date`, `status`, `bond_duration`, `bond_amount`, `bond_status`, `bond_signature`, `bond_signed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'ST000', 'Admin User', 'admin@crm.com', '$2y$12$vc28k.SpnlgJGFHmuEnu3OsA8Jw2pzhW33MsFScMPc8OM5cnoFV4K', '9876543210', 3, 'System Administrator', 'Admin', '2026-01-01', 'Active', 'No Bond', 0.00, 'Not Required', NULL, NULL, NULL, '2026-11-19 23:41:53', '2026-11-19 23:41:53'),
(2, 'ST001', 'Staff 1', 'staff1@crm.com', '$2y$12$fQqxhQEl7XQK4YJNN4wUS.9l6m4ETrwFLanFd8WxbWICVPFk3Tn9O', '9876543211', 1, 'Graphic Designer', 'Manager', '2026-02-01', 'Active', 'No Bond', 0.00, 'Not Required', NULL, NULL, NULL, '2026-11-19 23:41:53', '2026-11-19 23:41:53'),
(3, 'ST002', 'Staff 2', 'staff2@crm.com', '$2y$12$b3p4I2vaKM6AxCYboyObpew5i0114gjUgrDzMM0gxJ1VgvE7TpDt2', '9876543212', 2, 'Digital Marketer', 'Staff', '2026-03-01', 'Active', '6 Months', 15000.00, 'Signed', 'bond_signatures/ST002_1796291360.png', '2026-12-03 04:19:21', NULL, '2026-11-19 23:41:54', '2026-12-03 05:07:11'),
(4, 'ST003', 'Staff 3', 'staff3@crm.com', '$2y$12$46yuXXPX5eHyUSosI5n1EuQcnf03C1WLeTqvu3aTcEv/zFNly52ka', '9876543213', 3, 'Web Developer', 'Staff', '2026-04-01', 'Active', 'No Bond', 0.00, 'Not Required', NULL, NULL, NULL, '2026-11-19 23:41:54', '2026-11-19 23:41:54'),
(5, 'ST004', 'Staff 4', 'staff4@crm.com', '$2y$12$qaOanObnTEysRt9NSM7mGejXY8fzP/H2z5glMpFOaXnTFRkqXluee', '9876543214', 2, 'SEO Executive', 'Staff', '2026-05-01', 'Active', 'No Bond', 0.00, 'Not Required', NULL, NULL, NULL, '2026-11-19 23:41:55', '2026-11-19 23:41:55');

-- --------------------------------------------------------

--
-- Table structure for table `staff_documents`
--

CREATE TABLE `staff_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `verification_status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_documents`
--

INSERT INTO `staff_documents` (`id`, `staff_id`, `document_type`, `file_path`, `file_name`, `verification_status`, `created_at`, `updated_at`) VALUES
(1, 3, 'Aadhaar Card', 'staff_documents/ST002/62Bj8tbIuLtKVMAYXxoLpHmOmPEI5yvP9Y4C2Hs8.png', 'Analysis output 1.png', 'Verified', '2026-12-03 04:19:47', '2026-12-03 05:00:23');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_code` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  `deadline` date NOT NULL,
  `status` enum('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  `completed_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `task_code`, `client_id`, `staff_id`, `title`, `description`, `priority`, `deadline`, `status`, `completed_date`, `created_at`, `updated_at`) VALUES
(1, 'TK001', 1, 3, 'Social Media Posts', 'Create and schedule October social media campaign posts', 'High', '2026-10-25', 'Completed', '2026-11-21', '2026-11-19 23:41:57', '2026-11-20 23:55:16'),
(2, 'TK002', 2, 2, 'Instagram Post Design', 'Festival branding creatives for Instagram', 'High', '2026-10-24', 'Completed', '2026-10-23', '2026-11-19 23:41:57', '2026-11-19 23:41:57'),
(3, 'TK003', 3, 4, 'Website Landing Page', 'Responsive business landing page design and deployment', 'Medium', '2026-10-28', 'Pending', NULL, '2026-11-19 23:41:57', '2026-11-19 23:41:57'),
(4, 'TK004', 4, 5, 'SEO Audit', 'Complete technical on-page and off-page SEO audit report', 'Medium', '2026-10-26', 'In Progress', NULL, '2026-11-19 23:41:57', '2026-11-19 23:41:57');

-- --------------------------------------------------------

--
-- Table structure for table `task_activities`
--

CREATE TABLE `task_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `actor_name` varchar(255) NOT NULL,
  `actor_role` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task_activities`
--

INSERT INTO `task_activities` (`id`, `task_id`, `actor_name`, `actor_role`, `action`, `created_at`, `updated_at`) VALUES
(1, 1, 'Staff 1', 'Manager', 'Changed task status to Completed', '2026-11-20 23:55:16', '2026-11-20 23:55:16'),
(2, 1, 'Staff 2', 'Staff', 'Changed task status to Completed', '2026-11-20 23:57:04', '2026-11-20 23:57:04'),
(3, 1, 'Admin User', 'Admin', 'Reviewed submission SUB004 as Submitted', '2026-11-24 05:12:17', '2026-11-24 05:12:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_submissions`
--

CREATE TABLE `work_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `submission_code` varchar(255) NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `work_link` varchar(255) DEFAULT NULL,
  `upload_date` date NOT NULL,
  `review_status` enum('Submitted','Awaiting Review','Approved','Revision Requested') NOT NULL DEFAULT 'Awaiting Review',
  `client_status` enum('Pending','Approved','Changes Requested') NOT NULL DEFAULT 'Pending',
  `client_feedback` text DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_submissions`
--

INSERT INTO `work_submissions` (`id`, `submission_code`, `task_id`, `staff_id`, `file_name`, `file_path`, `work_link`, `upload_date`, `review_status`, `client_status`, `client_feedback`, `comments`, `created_at`, `updated_at`) VALUES
(1, 'SUB001', 2, 2, 'Instagram_Post.png', 'submissions/Instagram_Post.png', NULL, '2026-10-23', 'Awaiting Review', 'Pending', NULL, 'Final festive creative uploaded for review.', '2026-11-19 23:41:58', '2026-11-19 23:41:58'),
(2, 'SUB002', 1, 3, 'Social_Post_Draft.pdf', 'submissions/Social_Post_Draft.pdf', NULL, '2026-10-23', 'Awaiting Review', 'Pending', NULL, 'Content calendar and captions attached.', '2026-11-19 23:41:58', '2026-11-19 23:41:58'),
(3, 'SUB003', 4, 5, 'SEO_Audit.xlsx', 'submissions/SEO_Audit.xlsx', NULL, '2026-10-24', 'Submitted', 'Pending', NULL, 'Initial site audit sheet submitted.', '2026-11-19 23:41:58', '2026-11-19 23:41:58'),
(4, 'SUB004', 1, 3, '1795155589_ok.png', 'submissions/1795155589_ok.png', NULL, '2026-11-20', 'Submitted', 'Pending', NULL, 'done', '2026-11-20 00:49:50', '2026-11-24 05:12:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_client_code_unique` (`client_code`),
  ADD KEY `clients_package_id_foreign` (`package_id`);

--
-- Indexes for table `client_assignments`
--
ALTER TABLE `client_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `client_assignments_assignment_code_unique` (`assignment_code`),
  ADD KEY `client_assignments_client_id_foreign` (`client_id`),
  ADD KEY `client_assignments_staff_id_foreign` (`staff_id`);

--
-- Indexes for table `crm_notifications`
--
ALTER TABLE `crm_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_dept_code_unique` (`dept_code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_code_unique` (`invoice_code`),
  ADD KEY `invoices_client_id_foreign` (`client_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`);

--
-- Indexes for table `service_packages`
--
ALTER TABLE `service_packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_packages_package_code_unique` (`package_code`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_staff_code_unique` (`staff_code`),
  ADD UNIQUE KEY `staff_email_unique` (`email`),
  ADD KEY `staff_department_id_foreign` (`department_id`);

--
-- Indexes for table `staff_documents`
--
ALTER TABLE `staff_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_documents_staff_id_foreign` (`staff_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tasks_task_code_unique` (`task_code`),
  ADD KEY `tasks_client_id_foreign` (`client_id`),
  ADD KEY `tasks_staff_id_foreign` (`staff_id`);

--
-- Indexes for table `task_activities`
--
ALTER TABLE `task_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_activities_task_id_foreign` (`task_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `work_submissions`
--
ALTER TABLE `work_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `work_submissions_submission_code_unique` (`submission_code`),
  ADD KEY `work_submissions_task_id_foreign` (`task_id`),
  ADD KEY `work_submissions_staff_id_foreign` (`staff_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `client_assignments`
--
ALTER TABLE `client_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `crm_notifications`
--
ALTER TABLE `crm_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `service_packages`
--
ALTER TABLE `service_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff_documents`
--
ALTER TABLE `staff_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `task_activities`
--
ALTER TABLE `task_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_submissions`
--
ALTER TABLE `work_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `service_packages` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `client_assignments`
--
ALTER TABLE `client_assignments`
  ADD CONSTRAINT `client_assignments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `client_assignments_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `staff_documents`
--
ALTER TABLE `staff_documents`
  ADD CONSTRAINT `staff_documents_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_activities`
--
ALTER TABLE `task_activities`
  ADD CONSTRAINT `task_activities_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `work_submissions`
--
ALTER TABLE `work_submissions`
  ADD CONSTRAINT `work_submissions_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `work_submissions_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
