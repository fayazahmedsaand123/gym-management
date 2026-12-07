<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\ClassSchedule;
use App\Models\Equipment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\GymClass;
use App\Models\Locker;
use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Staff;
use App\Models\Trainer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    private array $memberPhotos = [
        'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?w=150',
        'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150',
        'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150',
        'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
    ];

    private array $trainerPhotos = [
        'https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=150',
        'https://images.unsplash.com/photo-1611672585731-fa10603fb9e0?w=150',
        'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=150',
    ];

    private array $classPhotos = [
        'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400',
        'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400',
        'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=400',
        'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?w=400',
        'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=400',
    ];

    public function run(): void
    {
        $plans = $this->seedPlans();
        $trainers = $this->seedTrainers();
        $this->seedStaff();
        $members = $this->seedMembers($plans);
        $this->seedClasses($trainers);
        $this->seedAttendance($members, $trainers);
        $this->seedPayments($members);
        $this->seedExpenses();
        $this->seedEquipment();
        $this->seedLockers();
        $this->seedActivity();
    }

    private function seedPlans(): array
    {
        $definitions = [
            ['name' => 'Monthly', 'slug' => 'monthly', 'duration_days' => 30, 'price' => 5000, 'description' => 'Flexible month-to-month gym access.', 'features' => ['Gym floor access', 'Locker access', 'One group class per week']],
            ['name' => 'Quarterly', 'slug' => 'quarterly', 'duration_days' => 90, 'price' => 13500, 'description' => 'Three months of training with a better rate.', 'features' => ['Gym floor access', 'Unlimited group classes', 'Monthly body measurement']],
            ['name' => 'Yearly', 'slug' => 'yearly', 'duration_days' => 365, 'price' => 48000, 'description' => 'The best value for committed members.', 'features' => ['Gym floor access', 'Unlimited group classes', 'Quarterly fitness assessment', 'Priority class booking']],
        ];

        $plans = [];

        foreach ($definitions as $definition) {
            $plans[] = MembershipPlan::updateOrCreate(
                ['slug' => $definition['slug']],
                $definition + ['is_active' => true]
            );
        }

        return $plans;
    }

    private function seedTrainers(): array
    {
        $definitions = [
            ['trainer_code' => 'TRN-1001', 'full_name' => 'Bilal Yousaf', 'email' => 'bilal@gymcore.test', 'phone' => '0301 1001001', 'specialization' => 'Strength & Conditioning', 'qualification' => 'NSCA-CPT', 'experience_years' => 8, 'salary' => 85000, 'working_hours' => '06:00 - 14:00', 'bio' => 'Powerlifting coach focused on safe progressive strength.'],
            ['trainer_code' => 'TRN-1002', 'full_name' => 'Sadia Rehman', 'email' => 'sadia@gymcore.test', 'phone' => '0301 1001002', 'specialization' => 'Yoga & Mobility', 'qualification' => 'RYT-500', 'experience_years' => 6, 'salary' => 72000, 'working_hours' => '08:00 - 16:00', 'bio' => 'Yoga instructor helping members move better and recover faster.'],
            ['trainer_code' => 'TRN-1003', 'full_name' => 'Omar Farooq', 'email' => 'omar@gymcore.test', 'phone' => '0301 1001003', 'specialization' => 'CrossFit & HIIT', 'qualification' => 'CF-L2', 'experience_years' => 5, 'salary' => 68000, 'working_hours' => '14:00 - 22:00', 'bio' => 'High-intensity coach with a passion for functional fitness.'],
            ['trainer_code' => 'TRN-1004', 'full_name' => 'Mariam Shah', 'email' => 'mariam@gymcore.test', 'phone' => '0301 1001004', 'specialization' => 'Cardio & Weight Loss', 'qualification' => 'ACE-CPT', 'experience_years' => 4, 'salary' => 60000, 'working_hours' => '09:00 - 17:00', 'bio' => 'Bringing energy and structure to cardio and fat-loss programs.'],
            ['trainer_code' => 'TRN-1005', 'full_name' => 'Imran Qureshi', 'email' => 'imran@gymcore.test', 'phone' => '0301 1001005', 'specialization' => 'Boxing & Combat Fitness', 'qualification' => 'IBA Certified', 'experience_years' => 10, 'salary' => 90000, 'working_hours' => '16:00 - 23:00', 'bio' => 'Former amateur boxer teaching technique, discipline and conditioning.'],
        ];

        $trainers = [];

        foreach ($definitions as $index => $definition) {
            $trainers[] = Trainer::updateOrCreate(
                ['trainer_code' => $definition['trainer_code']],
                $definition + [
                    'joining_date' => now()->subMonths(8 + $index)->startOfMonth()->toDateString(),
                    'photo' => $this->trainerPhotos[$index % count($this->trainerPhotos)],
                    'status' => 'active',
                ]
            );
        }

        return $trainers;
    }

    private function seedStaff(): void
    {
        $adminId = User::where('email', 'admin@gym.test')->value('id');

        $definitions = [
            ['staff_code' => 'STF-1001', 'name' => 'Nadia Kamran', 'email' => 'nadia@gymcore.test', 'phone' => '0304 4004001', 'designation' => 'Operations Manager', 'salary' => 75000, 'user_id' => $adminId],
            ['staff_code' => 'STF-1002', 'name' => 'Kashif Mehmood', 'email' => 'kashif@gymcore.test', 'phone' => '0304 4004002', 'designation' => 'Front Desk Executive', 'salary' => 45000, 'user_id' => null],
            ['staff_code' => 'STF-1003', 'name' => 'Sobia Aslam', 'email' => 'sobia@gymcore.test', 'phone' => '0304 4004003', 'designation' => 'Housekeeping Supervisor', 'salary' => 38000, 'user_id' => null],
            ['staff_code' => 'STF-1004', 'name' => 'Tariq Jameel', 'email' => 'tariq@gymcore.test', 'phone' => '0304 4004004', 'designation' => 'Maintenance Technician', 'salary' => 42000, 'user_id' => null],
        ];

        foreach ($definitions as $index => $definition) {
            Staff::updateOrCreate(
                ['staff_code' => $definition['staff_code']],
                $definition + [
                    'joining_date' => now()->subMonths(5 + $index)->startOfMonth()->toDateString(),
                    'status' => 'active',
                ]
            );
        }
    }

    private function seedMembers(array $plans): array
    {
        $names = [
            'Ayesha Khan', 'Bilal Ahmed', 'Fatima Noor', 'Hamza Ali', 'Zainab Raza',
            'Usman Tariq', 'Hira Shahid', 'Daniyal Iqbal', 'Sana Malik', 'Fahad Hussain',
            'Mahnoor Aslam', 'Saad Rehman', 'Nimra Javed', 'Talha Farooq', 'Rabia Anwar',
            'Abdullah Sheikh', 'Iqra Yousaf', 'Haris Mahmood', 'Minal Qureshi', 'Arsalan Butt',
        ];

        $cities = ['Lahore', 'Karachi', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan'];
        $bloodGroups = ['A+', 'B+', 'O+', 'AB+', 'A-', 'O-'];
        $members = [];

        foreach ($names as $index => $name) {
            $status = $index < 16 ? 'active' : ($index < 18 ? 'inactive' : 'expired');
            $joiningDate = $this->joiningDate($index);

            $member = Member::updateOrCreate(
                ['member_code' => 'GYM-'.str_pad((string) (10001 + $index), 5, '0', STR_PAD_LEFT)],
                [
                    'full_name' => $name,
                    'email' => str_replace(' ', '.', strtolower($name)).'@gymcore.test',
                    'phone' => '0302 '.str_pad((string) (2002000 + $index), 7, '0', STR_PAD_LEFT),
                    'date_of_birth' => now()->subYears(22 + ($index % 14))->subDays($index * 11)->toDateString(),
                    'gender' => $index % 2 === 0 ? 'female' : 'male',
                    'address' => (10 + $index).' Fitness Street, '.$cities[$index % count($cities)],
                    'city' => $cities[$index % count($cities)],
                    'photo' => $this->memberPhotos[$index % count($this->memberPhotos)],
                    'emergency_contact' => '0303 '.str_pad((string) (3003000 + $index), 7, '0', STR_PAD_LEFT),
                    'blood_group' => $bloodGroups[$index % count($bloodGroups)],
                    'joining_date' => $joiningDate,
                    'status' => $status,
                    'notes' => $index % 5 === 0 ? 'Prefers evening training sessions.' : null,
                ]
            );

            $plan = $plans[$index % count($plans)];

            if ($status === 'active') {
                $start = now()->subDays(20 + (($index * 13) % 220))->startOfDay();
                $end = $index < 3
                    ? now()->addDays(3 + ($index * 3))->endOfDay()
                    : now()->addDays(30 + (($index * 17) % 300))->endOfDay();
                $membershipStatus = 'active';
            } elseif ($status === 'inactive') {
                $start = now()->subMonths(8)->subDays($index)->startOfDay();
                $end = now()->subMonths(2)->subDays($index)->endOfDay();
                $membershipStatus = 'cancelled';
            } else {
                $start = now()->subMonths(14)->subDays($index)->startOfDay();
                $end = now()->subMonths(1)->subDays($index)->endOfDay();
                $membershipStatus = 'expired';
            }

            MemberMembership::updateOrCreate(
                ['member_id' => $member->id, 'start_date' => $start->toDateString()],
                [
                    'membership_plan_id' => $plan->id,
                    'end_date' => $end->toDateString(),
                    'price' => $plan->price,
                    'status' => $membershipStatus,
                    'notes' => 'Demo membership record.',
                ]
            );

            $members[] = $member;
        }

        return $members;
    }

    private function joiningDate(int $index): string
    {
        if ($index < 5) {
            return now()->startOfMonth()
                ->addDays(min(max(0, now()->day - 1), $index))
                ->toDateString();
        }

        if ($index < 8) {
            return now()->subMonthNoOverflow()->startOfMonth()->addDays($index)->toDateString();
        }

        return now()
            ->subMonths(2 + (($index - 8) % 10))
            ->startOfMonth()
            ->addDays(($index * 3) % 20)
            ->toDateString();
    }

    private function seedClasses(array $trainers): void
    {
        $classes = [
            ['name' => 'Power Yoga', 'class_type' => 'Yoga', 'room' => 'Studio A', 'capacity' => 20, 'duration_minutes' => 60, 'price' => 1500, 'trainer' => 1, 'description' => 'Strength-focused yoga flow for balance and mobility.'],
            ['name' => 'Sunrise Zumba', 'class_type' => 'Zumba', 'room' => 'Studio B', 'capacity' => 25, 'duration_minutes' => 45, 'price' => 1200, 'trainer' => 4, 'description' => 'High-energy dance cardio to start the day right.'],
            ['name' => 'CrossFit Blast', 'class_type' => 'CrossFit', 'room' => 'Functional Zone', 'capacity' => 18, 'duration_minutes' => 60, 'price' => 2000, 'trainer' => 2, 'description' => 'Functional strength and conditioning in a coached group setting.'],
            ['name' => 'Cardio Burn', 'class_type' => 'Cardio', 'room' => 'Cardio Deck', 'capacity' => 30, 'duration_minutes' => 45, 'price' => 1000, 'trainer' => 3, 'description' => 'Interval cardio training built to raise your heart rate.'],
            ['name' => 'Boxing Fundamentals', 'class_type' => 'Boxing', 'room' => 'Ring Area', 'capacity' => 16, 'duration_minutes' => 60, 'price' => 1800, 'trainer' => 4, 'description' => 'Learn stance, footwork, combinations and conditioning.'],
            ['name' => 'Strength Circuit', 'class_type' => 'Strength', 'room' => 'Main Floor', 'capacity' => 18, 'duration_minutes' => 50, 'price' => 1600, 'trainer' => 0, 'description' => 'Full-body barbell and dumbbell circuit training.'],
            ['name' => 'HIIT Express', 'class_type' => 'HIIT', 'room' => 'Studio B', 'capacity' => 22, 'duration_minutes' => 30, 'price' => 900, 'trainer' => 2, 'description' => 'Thirty minutes of efficient, high-intensity intervals.'],
            ['name' => 'Pilates Core', 'class_type' => 'Pilates', 'room' => 'Studio A', 'capacity' => 20, 'duration_minutes' => 45, 'price' => 1400, 'trainer' => 1, 'description' => 'Controlled core work for posture and stability.'],
            ['name' => 'Functional Mobility', 'class_type' => 'Mobility', 'room' => 'Studio A', 'capacity' => 15, 'duration_minutes' => 40, 'price' => 800, 'trainer' => 1, 'description' => 'Joint-friendly movement, stretching and recovery.'],
            ['name' => 'Spin Sprint', 'class_type' => 'Cycling', 'room' => 'Cycle Studio', 'capacity' => 24, 'duration_minutes' => 45, 'price' => 1300, 'trainer' => 3, 'description' => 'Indoor cycling intervals with a powerful playlist.'],
        ];

        foreach ($classes as $index => $definition) {
            $gymClass = GymClass::updateOrCreate(
                ['name' => $definition['name']],
                [
                    'image_url' => $this->classPhotos[$index % count($this->classPhotos)],
                    'trainer_id' => $trainers[$definition['trainer']]->id,
                    'capacity' => $definition['capacity'],
                    'duration_minutes' => $definition['duration_minutes'],
                    'class_type' => $definition['class_type'],
                    'room' => $definition['room'],
                    'price' => $definition['price'],
                    'description' => $definition['description'],
                    'is_active' => true,
                ]
            );

            $today = (int) now()->dayOfWeekIso;
            $start = sprintf('%02d:00:00', 6 + ($index % 10));
            $end = Carbon::parse($start)->addMinutes($definition['duration_minutes'])->format('H:i:s');

            ClassSchedule::updateOrCreate(
                ['gym_class_id' => $gymClass->id, 'day_of_week' => $today, 'start_time' => $start],
                ['end_time' => $end]
            );

            $secondDay = (($today + 2 + $index) % 7) + 1;
            $secondStart = sprintf('%02d:00:00', 16 + ($index % 4));
            $secondEnd = Carbon::parse($secondStart)->addMinutes($definition['duration_minutes'])->format('H:i:s');

            ClassSchedule::updateOrCreate(
                ['gym_class_id' => $gymClass->id, 'day_of_week' => $secondDay, 'start_time' => $secondStart],
                ['end_time' => $secondEnd]
            );
        }
    }

    private function seedAttendance(array $members, array $trainers): void
    {
        $statuses = ['present', 'present', 'present', 'late', 'present', 'half_day', 'present', 'absent', 'present', 'late'];
        $methods = ['barcode', 'qr', 'manual'];

        for ($index = 0; $index < 30; $index++) {
            $date = $index < 10
                ? now()->startOfMonth()->addDays(min(max(0, now()->day - 1), $index))
                : now()->subDays($index);

            $checkIn = Carbon::parse($date)->setTime(6 + ($index % 13), ($index * 7) % 60);
            $status = $statuses[$index % count($statuses)];
            $checkOut = $status === 'absent'
                ? null
                : $checkIn->copy()->addMinutes(45 + (($index * 11) % 75));

            $isTrainer = $index % 7 === 0;
            $trainer = $trainers[$index % count($trainers)];
            $member = $members[$index % count($members)];

            Attendance::updateOrCreate(
                [
                    'attendee_type' => $isTrainer ? 'trainer' : 'member',
                    'member_id' => $isTrainer ? null : $member->id,
                    'trainer_id' => $isTrainer ? $trainer->id : null,
                    'attendance_date' => $date->toDateString(),
                    'check_in' => $checkIn->toDateTimeString(),
                ],
                [
                    'staff_id' => null,
                    'check_out' => $checkOut?->toDateTimeString(),
                    'status' => $status,
                    'method' => $methods[$index % count($methods)],
                    'notes' => $index % 8 === 0 ? 'Demo check-in record.' : null,
                ]
            );
        }
    }

    private function seedPayments(array $members): void
    {
        $definitions = [
            [0, 'membership', 'cash', 'paid', 5000, 0, 0],
            [1, 'membership', 'card', 'paid', 13500, 0, 0],
            [2, 'membership', 'bank_transfer', 'paid', 48000, 0, 0],
            [3, 'training_package', 'cash', 'paid', 12000, 500, 0],
            [4, 'class', 'jazzcash', 'paid', 1500, 0, 0],
            [5, 'locker', 'cash', 'paid', 2000, 0, 0],
            [6, 'membership', 'easypaisa', 'paid', 5000, 0, 0],
            [7, 'other', 'cash', 'paid', 3000, 0, 0],
            [8, 'membership', 'bank_transfer', 'paid', 13500, 0, 0],
            [9, 'training_package', 'card', 'paid', 18000, 1000, 0],
            [10, 'membership', 'cash', 'pending', 5000, 0, 0],
            [11, 'membership', 'jazzcash', 'pending', 13500, 0, 0],
            [12, 'membership', 'cash', 'overdue', 5000, 0, 0],
            [13, 'membership', 'easypaisa', 'partial', 13500, 0, 0],
            [14, 'class', 'cash', 'cancelled', 1200, 0, 0],
        ];

        $dates = [
            now()->subDays(2),
            now()->subDays(4),
            now()->subDays(6),
            now()->subMonthNoOverflow()->startOfMonth()->addDays(6),
            now()->subMonthNoOverflow()->startOfMonth()->addDays(12),
            now()->subMonths(2)->startOfMonth()->addDays(5),
            now()->subMonths(3)->startOfMonth()->addDays(9),
            now()->subMonths(4)->startOfMonth()->addDays(14),
            now()->subMonths(6)->startOfMonth()->addDays(8),
            now()->subMonths(8)->startOfMonth()->addDays(16),
            now()->subDays(1),
            now()->subDays(3),
            now()->subMonthNoOverflow()->startOfMonth()->addDays(2),
            now()->subDays(5),
            now()->subDays(8),
        ];

        foreach ($definitions as $index => [$memberIndex, $type, $method, $status, $amount, $discount, $tax]) {
            $member = $members[$memberIndex];
            $date = $dates[$index];
            $total = max(0, $amount - $discount + $tax);

            Payment::updateOrCreate(
                ['payment_code' => 'PAY-DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'member_id' => $member->id,
                    'payment_type' => $type,
                    'amount' => $amount,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total,
                    'payment_method' => $method,
                    'payment_date' => $date->toDateString(),
                    'due_date' => in_array($status, ['pending', 'partial'], true)
                        ? now()->addDays(7 + $index)->toDateString()
                        : ($status === 'overdue' ? now()->subDays(4)->toDateString() : null),
                    'status' => $status,
                    'reference' => 'DEMO-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'notes' => 'Demo payment record.',
                    'paid_at' => $status === 'paid' ? $date->copy()->setTime(12, 30) : null,
                    'received_by' => User::where('email', 'admin@gym.test')->value('id'),
                ]
            );
        }
    }

    private function seedExpenses(): void
    {
        $categories = [
            ['name' => 'Rent', 'description' => 'Facility rent'],
            ['name' => 'Utilities', 'description' => 'Electricity, water and internet'],
            ['name' => 'Maintenance', 'description' => 'Equipment and facility repairs'],
            ['name' => 'Salaries', 'description' => 'Staff and trainer salaries'],
            ['name' => 'Marketing', 'description' => 'Promotions and advertising'],
            ['name' => 'Supplies', 'description' => 'Cleaning and gym supplies'],
        ];

        $categoryModels = [];

        foreach ($categories as $category) {
            $categoryModels[$category['name']] = ExpenseCategory::updateOrCreate(
                ['name' => $category['name']],
                $category + ['is_active' => true]
            );
        }

        $expenses = [
            ['Rent', 'Monthly facility rent', 180000, 'bank_transfer', now()->startOfMonth()],
            ['Utilities', 'Electricity bill', 42000, 'cash', now()->subDays(2)],
            ['Maintenance', 'Treadmill servicing', 8500, 'cash', now()->subDays(5)],
            ['Salaries', 'Trainer salary advance', 65000, 'bank_transfer', now()->subDays(7)],
            ['Marketing', 'Social media campaign', 15000, 'card', now()->subDays(10)],
            ['Supplies', 'Cleaning supplies', 6200, 'cash', now()->subDays(12)],
            ['Utilities', 'Internet and phone', 9500, 'easypaisa', now()->subMonthNoOverflow()->startOfMonth()->addDays(8)],
            ['Maintenance', 'Air conditioning repair', 22000, 'cash', now()->subMonthNoOverflow()->startOfMonth()->addDays(15)],
            ['Marketing', 'Flyers and banners', 11000, 'jazzcash', now()->subMonths(2)->startOfMonth()->addDays(10)],
            ['Supplies', 'Locker room supplies', 7800, 'cash', now()->subMonths(3)->startOfMonth()->addDays(12)],
        ];

        foreach ($expenses as $index => [$category, $title, $amount, $method, $date]) {
            Expense::updateOrCreate(
                ['expense_code' => 'EXP-DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'expense_category_id' => $categoryModels[$category]->id,
                    'title' => $title,
                    'amount' => $amount,
                    'payment_method' => $method,
                    'expense_date' => $date->toDateString(),
                    'description' => 'Demo operating expense.',
                    'created_by' => User::where('email', 'admin@gym.test')->value('id'),
                ]
            );
        }
    }

    private function seedEquipment(): void
    {
        $equipment = [
            ['Treadmill Pro X1', 'Cardio', 'Technogym', 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=400'],
            ['Adjustable Dumbbells', 'Free Weights', 'Bowflex', 'https://images.unsplash.com/photo-1517963879433-6ad2b056d712?w=400'],
            ['Competition Bench', 'Strength', 'Rogue', 'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?w=400'],
            ['Rowing Machine', 'Cardio', 'Concept2', 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=400'],
            ['Indoor Cycling Bike', 'Cardio', 'Keiser', 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400'],
        ];

        foreach ($equipment as $index => [$name, $category, $brand, $image]) {
            Equipment::updateOrCreate(
                ['equipment_code' => 'EQP-'.str_pad((string) (1001 + $index), 4, '0', STR_PAD_LEFT)],
                [
                    'name' => $name,
                    'image_url' => $image,
                    'category' => $category,
                    'brand' => $brand,
                    'purchase_date' => now()->subMonths(6 + $index)->toDateString(),
                    'purchase_price' => 85000 + ($index * 22000),
                    'condition' => $index === 4 ? 'good' : 'new',
                    'quantity' => $index === 1 ? 8 : 1,
                    'location' => $index % 2 === 0 ? 'Main Floor' : 'Cardio Deck',
                    'last_maintenance_date' => now()->subDays(20 + $index)->toDateString(),
                    'next_maintenance_date' => now()->addDays(10 + ($index * 4))->toDateString(),
                    'status' => $index === 2 ? 'in_use' : 'available',
                    'notes' => 'Demo equipment record.',
                ]
            );
        }
    }

    private function seedLockers(): void
    {
        $statuses = ['available', 'occupied', 'available', 'reserved', 'available', 'occupied', 'maintenance', 'available'];

        foreach ($statuses as $index => $status) {
            Locker::updateOrCreate(
                ['locker_number' => 'L-'.str_pad((string) (101 + $index), 3, '0', STR_PAD_LEFT)],
                [
                    'location' => $index < 4 ? 'Changing Room A' : 'Changing Room B',
                    'price' => 1500,
                    'status' => $status,
                    'notes' => 'Demo locker.',
                ]
            );
        }
    }

    private function seedActivity(): void
    {
        $adminId = User::where('email', 'admin@gym.test')->value('id');
        $activities = [
            ['settings.updated', 'Updated business settings'],
            ['member.created', 'Registered 20 demo members'],
            ['payment.created', 'Recorded 15 demo payments'],
            ['expense.created', 'Recorded 10 operating expenses'],
            ['class.created', 'Created 10 gym classes with schedules'],
            ['equipment.created', 'Added 5 equipment items'],
            ['locker.created', 'Added 8 lockers'],
            ['attendance.created', 'Recorded 30 attendance check-ins'],
        ];

        foreach ($activities as [$action, $description]) {
            ActivityLog::updateOrCreate(
                ['action' => $action, 'description' => $description],
                ['user_id' => $adminId, 'properties' => null]
            );
        }
    }
}
