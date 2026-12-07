<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Employees
        $admin = User::create([
            'name' => 'Krishna Yadav',
            'email' => 'admin@rockliz.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'designation' => 'Administrator',
        ]);

        $dev1 = User::create([
            'name' => 'Rohan Sharma',
            'email' => 'rohan@rockliz.com',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'designation' => 'Full Stack Laravel Developer',
        ]);

        $designer = User::create([
            'name' => 'Priya Verma',
            'email' => 'priya@rockliz.com',
            'password' => Hash::make('password'),
            'role' => 'designer',
            'designation' => 'Senior UI/UX Designer',
        ]);

        // 2. Clients
        $client1 = Client::create([
            'name' => 'Amitabh Kapoor',
            'company_name' => 'Kapoor Retail Pvt Ltd',
            'email' => 'amit@kapoorretail.in',
            'phone' => '+91 9876543210',
            'status' => 'Active',
        ]);

        $client2 = Client::create([
            'name' => 'Neha Gupta',
            'company_name' => 'SmileCare Dental Clinic',
            'email' => 'contact@smilecare.in',
            'phone' => '+91 9123456780',
            'status' => 'Active',
        ]);

        // 3. Leads
        Lead::create([
            'client_name' => 'Vikram Singh',
            'email' => 'vikram@techstore.com',
            'phone' => '+91 9988776655',
            'project_type' => 'E-Commerce Website',
            'estimated_budget' => 85000,
            'status' => 'Proposal Sent',
            'assigned_to' => $admin->id,
        ]);

        // 4. Projects
        $project1 = Project::create([
            'title' => 'Kapoor E-Commerce Platform',
            'client_id' => $client1->id,
            'stage' => 'Backend Dev',
            'budget' => 145000,
            'deadline' => '2026-12-25',
            'credentials' => 'cPanel: https://kapoorretail.in:2083 | User: kapoor_admin',
        ]);

        $project2 = Project::create([
            'title' => 'SmileCare Booking Portal',
            'client_id' => $client2->id,
            'stage' => 'UI/UX Design',
            'budget' => 65000,
            'deadline' => '2026-12-18',
            'credentials' => 'Hostinger: contact@smilecare.in',
        ]);

        // 5. Tasks
        Task::create([
            'project_id' => $project1->id,
            'assigned_to' => $dev1->id,
            'title' => 'Razorpay Payment Gateway & Cart API',
            'priority' => 'High',
            'status' => 'In Progress',
        ]);

        Task::create([
            'project_id' => $project2->id,
            'assigned_to' => $designer->id,
            'title' => 'Homepage & Appointment Modal Figma Design',
            'priority' => 'High',
            'status' => 'Completed',
        ]);
    }
}