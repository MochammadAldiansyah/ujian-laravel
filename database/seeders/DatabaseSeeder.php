<?php

namespace Database\Seeders;

use App\Enums\DayOfWeek;
use App\Enums\UserRole;
use App\Models\DoctorProfile;
use App\Models\DoctorSchedule;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ─── 1. Create Admin ─────────────────────────────────
        User::create([
            'name'              => 'Admin MedCare',
            'email'             => 'admin@medcare.com',
            'password'          => Hash::make('password'),
            'role'              => UserRole::Admin,
            'phone'             => '081234567890',
            'email_verified_at' => now(),
        ]);

        // ─── 2. Create Doctors ───────────────────────────────
        $doctors = [
            [
                'user' => [
                    'name'  => 'Dr. Sarah Wijaya',
                    'email' => 'sarah@medcare.com',
                    'phone' => '081234567891',
                ],
                'profile' => [
                    'specialization'   => 'General Practitioner',
                    'license_number'   => 'STR-2024-001',
                    'bio'              => 'Experienced general practitioner with over 10 years of clinical experience. Specializing in family medicine and preventive healthcare.',
                    'experience_years' => 10,
                    'consultation_fee' => 150000,
                ],
            ],
            [
                'user' => [
                    'name'  => 'Dr. Budi Hartono',
                    'email' => 'budi@medcare.com',
                    'phone' => '081234567892',
                ],
                'profile' => [
                    'specialization'   => 'Cardiologist',
                    'license_number'   => 'STR-2024-002',
                    'bio'              => 'Board-certified cardiologist specializing in cardiovascular disease prevention and treatment. Fellow of the Indonesian Heart Association.',
                    'experience_years' => 15,
                    'consultation_fee' => 300000,
                ],
            ],
            [
                'user' => [
                    'name'  => 'Dr. Anisa Rahman',
                    'email' => 'anisa@medcare.com',
                    'phone' => '081234567893',
                ],
                'profile' => [
                    'specialization'   => 'Pediatrician',
                    'license_number'   => 'STR-2024-003',
                    'bio'              => 'Dedicated pediatrician with expertise in child development, vaccinations, and childhood diseases. Compassionate care for your little ones.',
                    'experience_years' => 8,
                    'consultation_fee' => 200000,
                ],
            ],
            [
                'user' => [
                    'name'  => 'Dr. Rizky Pratama',
                    'email' => 'rizky@medcare.com',
                    'phone' => '081234567894',
                ],
                'profile' => [
                    'specialization'   => 'Dermatologist',
                    'license_number'   => 'STR-2024-004',
                    'bio'              => 'Skin care specialist with extensive experience in cosmetic and medical dermatology. Expert in treating acne, eczema, and skin allergies.',
                    'experience_years' => 12,
                    'consultation_fee' => 250000,
                ],
            ],
        ];

        foreach ($doctors as $doctorData) {
            $user = User::create([
                'name'              => $doctorData['user']['name'],
                'email'             => $doctorData['user']['email'],
                'password'          => Hash::make('password'),
                'role'              => UserRole::Doctor,
                'phone'             => $doctorData['user']['phone'],
                'email_verified_at' => now(),
            ]);

            $profile = DoctorProfile::create([
                'user_id' => $user->id,
                ...$doctorData['profile'],
            ]);

            // Create schedules (Mon-Fri for each doctor)
            $workDays = [DayOfWeek::Monday, DayOfWeek::Tuesday, DayOfWeek::Wednesday, DayOfWeek::Thursday, DayOfWeek::Friday];
            foreach ($workDays as $day) {
                DoctorSchedule::create([
                    'doctor_profile_id' => $profile->id,
                    'day_of_week'       => $day,
                    'start_time'        => '08:00',
                    'end_time'          => '16:00',
                    'max_patients'      => 15,
                    'is_available'      => true,
                ]);
            }
        }

        // ─── 3. Create Sample Patients ───────────────────────
        $patients = [
            ['name' => 'Ahmad Fauzi',    'email' => 'ahmad@patient.com',  'phone' => '081345678901'],
            ['name' => 'Siti Nurhaliza',  'email' => 'siti@patient.com',   'phone' => '081345678902'],
            ['name' => 'Dian Permata',    'email' => 'dian@patient.com',   'phone' => '081345678903'],
        ];

        foreach ($patients as $patientData) {
            User::create([
                'name'              => $patientData['name'],
                'email'             => $patientData['email'],
                'password'          => Hash::make('password'),
                'role'              => UserRole::Patient,
                'phone'             => $patientData['phone'],
                'email_verified_at' => now(),
            ]);
        }

        // ─── 4. Create Medicine Categories ───────────────────
        $categories = [
            ['name' => 'Pain Relief',     'slug' => 'pain-relief',     'description' => 'Medications for pain management including analgesics and anti-inflammatory drugs.'],
            ['name' => 'Antibiotics',     'slug' => 'antibiotics',     'description' => 'Antimicrobial medications to treat bacterial infections.'],
            ['name' => 'Vitamins',        'slug' => 'vitamins',        'description' => 'Essential vitamins and dietary supplements for daily health.'],
            ['name' => 'Cold & Flu',      'slug' => 'cold-flu',        'description' => 'Medications for treating common cold and influenza symptoms.'],
            ['name' => 'Digestive Health','slug' => 'digestive-health','description' => 'Medicines for stomach, digestive, and gastrointestinal issues.'],
            ['name' => 'Skin Care',       'slug' => 'skin-care',       'description' => 'Topical medications and treatments for skin conditions.'],
        ];

        foreach ($categories as $cat) {
            MedicineCategory::create($cat);
        }

        // ─── 5. Create Sample Medicines ──────────────────────
        $medicines = [
            ['category_slug' => 'pain-relief',     'name' => 'Paracetamol 500mg',       'description' => 'Effective pain relief and fever reducer. Suitable for headaches, toothaches, and body pain.', 'price' => 15000,  'stock' => 200],
            ['category_slug' => 'pain-relief',     'name' => 'Ibuprofen 400mg',          'description' => 'Non-steroidal anti-inflammatory drug for pain, inflammation, and fever.', 'price' => 25000,  'stock' => 150],
            ['category_slug' => 'antibiotics',     'name' => 'Amoxicillin 500mg',        'description' => 'Broad-spectrum antibiotic for treating various bacterial infections.', 'price' => 35000,  'stock' => 100],
            ['category_slug' => 'antibiotics',     'name' => 'Azithromycin 250mg',       'description' => 'Macrolide antibiotic for respiratory and skin infections.', 'price' => 45000,  'stock' => 80],
            ['category_slug' => 'vitamins',        'name' => 'Vitamin C 1000mg',         'description' => 'High-dose vitamin C for immune system support and antioxidant protection.', 'price' => 50000,  'stock' => 300],
            ['category_slug' => 'vitamins',        'name' => 'Vitamin D3 5000IU',        'description' => 'Essential vitamin D supplement for bone health and immune function.', 'price' => 75000,  'stock' => 250],
            ['category_slug' => 'vitamins',        'name' => 'Multivitamin Complete',    'description' => 'Comprehensive daily multivitamin with essential minerals and antioxidants.', 'price' => 120000, 'stock' => 180],
            ['category_slug' => 'cold-flu',        'name' => 'Decolgen Forte',           'description' => 'Multi-symptom relief for cold, flu, headache, and nasal congestion.', 'price' => 18000,  'stock' => 200],
            ['category_slug' => 'cold-flu',        'name' => 'OBH Combi Batuk',          'description' => 'Cough syrup for productive and dry cough with soothing herbal formula.', 'price' => 22000,  'stock' => 160],
            ['category_slug' => 'digestive-health','name' => 'Antacid Tablet',           'description' => 'Fast-acting relief from heartburn, acid indigestion, and upset stomach.', 'price' => 12000,  'stock' => 250],
            ['category_slug' => 'digestive-health','name' => 'Omeprazole 20mg',          'description' => 'Proton pump inhibitor for gastric acid reduction and ulcer treatment.', 'price' => 30000,  'stock' => 120],
            ['category_slug' => 'skin-care',       'name' => 'Hydrocortisone Cream 1%',  'description' => 'Topical corticosteroid for eczema, dermatitis, and insect bite relief.', 'price' => 28000,  'stock' => 90],
        ];

        foreach ($medicines as $med) {
            $category = MedicineCategory::where('slug', $med['category_slug'])->first();
            Medicine::create([
                'category_id' => $category->id,
                'name'        => $med['name'],
                'description' => $med['description'],
                'price'       => $med['price'],
                'stock'       => $med['stock'],
                'is_active'   => true,
            ]);
        }
    }
}
