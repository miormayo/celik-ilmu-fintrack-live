<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CelikIlmuOctDec2026Seeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password');

        $existingCats = DB::table('expense_categories')->get();
        $elecSlug = 'electricity-tnb';
        $waterSlug = 'water-utility';

        foreach ($existingCats as $ec) {
            $s = strtolower($ec->slug);
            if (preg_match('/tnb|elec|elektrik/', $s)) {
                $elecSlug = $ec->slug;
                break;
            }
        }
        foreach ($existingCats as $ec) {
            $s = strtolower($ec->slug);
            if ($ec->slug !== $elecSlug && (preg_match('/water|syabas|sains/', $s) || $s === 'air' || str_contains($s, 'bil-air') || str_contains($s, 'air-'))) {
                $waterSlug = $ec->slug;
                break;
            }
        }

        Schema::disableForeignKeyConstraints();

        DB::table('payments')->truncate();
        DB::table('invoices')->truncate();
        DB::table('students')->truncate();
        DB::table('programs')->truncate();
        DB::table('expenses')->truncate();
        DB::table('expense_categories')->truncate();
        DB::table('activity_logs')->truncate();
        DB::table('users')->where('role', 'parent')->delete();

        Schema::enableForeignKeyConstraints();

        $admin = DB::table('users')->where('role', 'admin')->first();
        if ($admin) {
            $adminId = $admin->id;
            DB::table('users')->where('role', 'admin')->update([
                'address' => 'Taman Desa Jasmin, 71800 Bandar Baru Nilai, Negeri Sembilan',
                'updated_at' => $now,
            ]);
        } else {
            $adminId = DB::table('users')->insertGetId([
                'name' => 'Admin Celik Ilmu',
                'email' => 'admin@celikilmu.my',
                'phone' => '0133935514',
                'address' => 'Taman Desa Jasmin, 71800 Bandar Baru Nilai, Negeri Sembilan',
                'role' => 'admin',
                'status' => 'active',
                'password' => $password,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $programs = [
            ['code' => 'TR-PAGI',    'name' => 'Transit Sesi Pagi (Tahun 1 & 2)',                'base_fee' => 260.00, 'tuition_fee' => 0.00],
            ['code' => 'TR-PAGI-T',  'name' => 'Transit Sesi Pagi + Tuisyen (Tahun 1 & 2)',      'base_fee' => 260.00, 'tuition_fee' => 60.00],
            ['code' => 'TR-PENUH',   'name' => 'Transit Pagi & Petang (Tahun 1 & 2)',            'base_fee' => 320.00, 'tuition_fee' => 0.00],
            ['code' => 'TR-PENUH-T', 'name' => 'Transit Pagi & Petang + Tuisyen (Tahun 1 & 2)',  'base_fee' => 320.00, 'tuition_fee' => 60.00],
            ['code' => 'TR-PTG',     'name' => 'Transit Sesi Petang (Tahun 3, 4 & 5)',           'base_fee' => 260.00, 'tuition_fee' => 0.00],
            ['code' => 'TR-PTG-T',   'name' => 'Transit Sesi Petang + Tuisyen (Tahun 3, 4 & 5)', 'base_fee' => 260.00, 'tuition_fee' => 60.00],
            ['code' => 'TR-T6-PRA',  'name' => 'Transit Tahun 6 / Prasekolah',                   'base_fee' => 320.00, 'tuition_fee' => 0.00],
            ['code' => 'TR-T6-T',    'name' => 'Transit Tahun 6 + Tuisyen',                      'base_fee' => 320.00, 'tuition_fee' => 60.00],
            ['code' => 'TUISYEN',    'name' => 'Kelas Tuisyen',                                  'base_fee' => 0.00,   'tuition_fee' => 60.00],
        ];

        $programMap = [];
        foreach ($programs as $prog) {
            $id = DB::table('programs')->insertGetId(array_merge($prog, [
                'description' => null,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
            $programMap[$prog['code']] = array_merge($prog, ['id' => $id]);
        }

        $rows = [
            ['Humaira Binti Muhammad Fiqri', 'Tahun 1', '20', 'TR-PENUH', 'Muhammad Fiqri Bin Amran', '0179388433', '0133935514', 'No 9 Jalan Indah 16, Taman Desa Indah, 71800 Nilai, Negeri Sembilan'],
            ['Faheem Rizqi Bin Zarul Hishyam', 'Tahun 1', '20', 'TR-PAGI', 'Zarul Hishyam Bin Mohamed', '0127932352', '0177774798', 'No 191, Jalan Warisan Villa 3/2, Warisan Villa, 71800 Nilai'],
            ['Muhammad Rayyan Shafwan Bin Muhammad Rikhzan Amir', 'Tahun 1', '20', 'TR-PENUH-T', 'Muhammad Rikhzan Amir Bin Abd Talib', '0197589648', '0195948468', 'PT8058, Jalan BBN 5/3C, Taman Desa Jasmin, 71800 Nilai, Negeri Sembilan'],
            ['Aleena Binti Ahmad Hafiy', 'SK Desa Cempaka (Tahun 1)', '20', 'TR-PAGI', 'Ahmad Hafiy Bin Ahmad Solahuddin', '0194737237', '0145402853', 'PT 7025, Jalan Casuarina 2, Desa Casuarina, 71800 Nilai, Negeri Sembilan'],
            ['Muhammad Harith Hamzah Bin Muhammad Adib', 'Tahun 4', '17', 'TR-PTG', 'Muhammad Adib Bin Bapu', '0182026411', '0172543923', 'PT 5342, Jalan BBN 9/1G, Desa Anggerik, 71800 Bandar Baru Nilai, Negeri Sembilan'],
            ['Nur Annisa Faiha Binti Zulkiflee', '5 Kreatif', '16', 'TR-T6-T', 'Zulkiflee Bin Abdullah', '0123551957', '01114802506', '185 Jalan Bukit Sendayan 9, Taman Bukit Sendayan, 71950 Seremban, Negeri Sembilan'],
            ['Dzilharith Bin Alif Fadhullah', '2 Kreatif', '19', 'TR-PAGI-T', 'Alif Fadhullah Bin Jamaludin', '01111899935', '01137009263', 'PT 10255, Jalan BBN 11/4B, Taman Desa Melati Fasa 3, 71800 Nilai, Negeri Sembilan'],
            ['Haadif Ziyaad Bin Muhammad Hasan', 'Tahun 6', '15', 'TR-T6-PRA', 'Muhammad Hasan Bin Abd Hamid', '0173085210', '0124561426', '203 Jalan Jati 14, Acacia Park Putra Nilai, 71800 Nilai, Negeri Sembilan'],
            ['Ashraf Zikri Bin Zulkifli', '5 Efektif', '16', 'TR-PTG', 'Zulkifli Bin Daud', '0126258532', '0123705765', '113 Jalan Jati 1/3, Desa Jati, Putra Nilai, 71800 Nilai'],
            ['Daim Aydin Putra Bin Hairullah', '2 Inovatif', '19', 'TR-PAGI', 'Hairullah Bin Syamsurizal', '0196611732', '0176182542', 'No 16 Jalan Orkid 3/1, Laman Orkid, 71800 Nilai, Negeri Sembilan'],
            ['Muhammad Mikail Bin Muhammad Fahim', '3 Inovatif', '18', 'TUISYEN', 'Muhammad Fahim Bin Abdul Razak', '0102035755', '0136668937', '20 Jalan Murni 1, Taman Desa Villa Murni, 43000 Sepang'],
            ['Shafi Zaheen Bin Mohd Shazwan', 'Tahun 5', '16', 'TR-PTG', 'Mohd Shazwan Bin Mohd Yassir', '0177250502', '0193381489', 'No 16, Jalan SA 10, Desa Salak Akasia, 43900 Sepang, Selangor'],
            ['Nil Afeeyah Binti Muhammad Afif', 'Tahun 2', '19', 'TR-PAGI', 'Muhammad Afif Bin Mohd Dom', '0192421002', '0192421126', 'No 8 Jalan Lestari Mewah 3, Taman Lestari Mewah, Semenyih'],
            ['Shakeel Zayan Bin Mohd Shazwan', 'Tahun 3', '18', 'TR-PTG', 'Mohd Shazwan Bin Mohd Yassir', '0177250502', '0193381489', 'No 16, Jalan SA 10, Desa Salak Akasia, 43900 Sepang, Selangor'],
            ['Sumayyah Zaina Binti Mohd Shazwan', 'Tahun 2', '19', 'TR-PENUH', 'Mohd Shazwan Bin Mohd Yassir', '0177250502', '0193381489', 'No 16, Jalan SA 10, Desa Salak Akasia, 43900 Sepang, Selangor'],
            ['Muhammad Izzul Al-Haq Bin Azizi', 'Prasekolah', '21', 'TR-T6-PRA', 'Azizi Bin Abd Aziz', '0133122029', '0172979185', 'No 35, Jalan Nilai Perdana 11, Taman Nilai Perdana, 71800 Nilai, Negeri Sembilan'],
            ['Muhammad Muaz Rifqi Bin Azizi', 'Tahun 6', '15', 'TR-T6-PRA', 'Azizi Bin Abd Aziz', '0133122029', '0172979185', 'No 35, Jalan Nilai Perdana 11, Taman Nilai Perdana, 71800 Nilai, Negeri Sembilan'],
            ['Nur Syifa Hannan Binti Azizi', 'Tahun 5', '16', 'TR-PTG', 'Azizi Bin Abd Aziz', '0133122029', '0172979185', 'No 35, Jalan Nilai Perdana 11, Taman Nilai Perdana, 71800 Nilai, Negeri Sembilan'],
            ['Nur Afrina Humaira Binti Azizi', 'Tahun 3', '18', 'TR-PTG', 'Azizi Bin Abd Aziz', '0133122029', '0172979185', 'No 35, Jalan Nilai Perdana 11, Taman Nilai Perdana, 71800 Nilai, Negeri Sembilan'],
            ['Umar Hakim Bin Marwanhakim', 'Tahun 4', '17', 'TR-PTG', 'Marwanhakim Bin Mohamed@Ismail', '0133503104', '0133024811', 'No 61, Jalan Ros Merah 4, Taman Ros Merah, 71800 Nilai'],
            ['Nur Hanna Leilany Nordin Binti Abdul Qayyum', 'Tahun 2', '19', 'TR-PAGI', 'Ahmad Nordin Bin Md Salleh', '0192044698', '0137795446', 'No. 7, Jalan Nilai Perdana 14, Taman Nilai Perdana, 71800 Nilai, Negeri Sembilan'],
            ['Muhammad Hafiz Aniq Bin Ahmad Azrulnizam', '4 Dinamik', '17', 'TR-PTG', 'Ahmad Azrulnizam Bin Arshad', '0102760820', '0193206356', 'No 18 Jalan Indah 15, Taman Desa Indah, 71800 Nilai, Negeri Sembilan'],
            ['Ulfah Binti Norizwan Zaffan', 'Tahun 5', '16', 'TR-PTG', 'Norizwan Zaffan Bin Zainudin', '0176700673', '0126951242', 'PT7751, Jalan BBN 5/3B, Taman Desa Jasmin, 71800 Nilai, Negeri Sembilan'],
            ['Uzaif Bin Norizwan Zaffan', 'Tahun 1', '20', 'TR-PENUH', 'Norizwan Zaffan Bin Zainudin', '0176700673', '0126951242', 'PT7751, Jalan BBN 5/3B, Taman Desa Jasmin, 71800 Nilai, Negeri Sembilan'],
            ['Ainan Raudhah Binti Mohamad Shahir Fauzi', 'Tahun 3', '18', 'TR-PTG', 'Mohamad Shahir Fauzi Bin Abdul Hamid', '0149646843', '01129339904', 'No 3A/2 Kampung Bukit Kadir, 71800 Nilai, Negeri Sembilan'],
            ['Afya Raisha Binti Mohamad Shahir Fauzi', 'Prasekolah', '21', 'TR-T6-PRA', 'Mohamad Shahir Fauzi Bin Abdul Hamid', '0149646843', '01129339904', 'No 3A/2 Kampung Bukit Kadir, 71800 Nilai, Negeri Sembilan'],
            ['Haura Nedeera Binti Abdul Hadi', 'Tahun 2', '19', 'TR-PAGI', 'Abdul Hadi Bin Mustapha', '0135014325', '0197486405', 'No 79 Jalan 4/3, Laman Orkid 4, Nilai Impian, 71800 Nilai, Negeri Sembilan'],
            ['Hannan Nazneen Binti Abdul Hadi', 'Tahun 5', '16', 'TR-PTG', 'Abdul Hadi Bin Mustapha', '0135014325', '0197486405', 'No 79 Jalan 4/3, Laman Orkid 4, Nilai Impian, 71800 Nilai, Negeri Sembilan'],
            ['Hana Hafiyya Binti Othman', '2 Dinamik', '19', 'TR-PAGI', 'Mohd Firdaus Helmi Bin Rezemi', '0167220754', '0136137289', 'PT 8143, Jalan BBN 5/4B, Taman Desa Jasmin, 71800 Nilai, Negeri Sembilan'],
            ['Muhammad Harris Hakimi Bin Othman', '4 Bestari', '17', 'TR-PTG', 'Mohd Firdaus Helmi Bin Rezemi', '0167220754', '0136137289', 'PT 8143, Jalan BBN 5/4B, Taman Desa Jasmin, 71800 Nilai, Negeri Sembilan'],
            ['Wan Sabrina Binti Wan Syarifudin', '4 Bestari', '17', 'TR-PTG', 'Wan Syarifudin Bin Che Wan Ahmad', '0193723492', '0132494269', 'No. 170, Lorong IV 2/5, Taman Impiana Villa, 71800 Nilai, Negeri Sembilan'],
            ['Noor Maryam Nuha Muhd Nazim', 'Tahun 2', '19', 'TR-PAGI', 'Muhd Nazim Mohd Kamaruzaman', '0183226216', '0174560179', 'PT8126 Jalan BBN 5/4B, Taman Desa Jasmin, 71800 Nilai'],
            ['Muhammad Umar Al Fateh Muhd Nazim', 'Tahun 5', '16', 'TR-PTG', 'Muhd Nazim Mohd Kamaruzaman', '0183226216', '0174560179', 'PT8126 Jalan BBN 5/4B, Taman Desa Jasmin, 71800 Nilai'],
            ['Dhia Mikayla Binti Muhamad Azmi', 'Tahun 2', '19', 'TR-PAGI', 'Muhamad Azmi Bin Sa\'at', '0197979553', '0172462034', 'PT 5501, Jalan BBN 9/2E, Taman Desa Anggerik, 71800 Nilai'],
            ['Muhammad Ali Bin Rafizul', 'Tahun 5', '16', 'TR-PTG', 'Rafizul Bin Rozlee', '0196606280', '0196606281', 'No 199 Jalan Jati 14, Acacia Park, 71800 Nilai, Negeri Sembilan'],
            ['Hani Aryan Rose Binti Mohd Ezhar', 'Tahun 2', '19', 'TR-PAGI-T', 'Mohd Ezhar Bin Zulkifli Chan', '0196011476', '0129121476', 'Ehsan Residence Condominium, 71800 Nilai'],
            ['Muhammad Umar Zhafran Bin Mohd Saiful', '4 Dinamik', '17', 'TR-PTG', 'Mohd Saiful Bin Supardy', '0177070034', '0177070064', 'PT22044 Jalan Kolej 10, Taman Desa Kolej, 71800 Nilai'],
            ['Muhammad Yusuf Aydin Bin Mohd Saiful', 'Tahun 1', '20', 'TR-PAGI', 'Mohd Saiful Bin Supardy', '0177070034', '0177070064', 'PT22044 Jalan Kolej 10, Taman Desa Kolej, 71800 Nilai'],
            ['Siti Humaira', '3 Dinamik', '18', 'TR-PTG-T', 'Ahmad Tarmizi Noh', '0137047418', '0197580048', 'No. 89 Jalan Jati 11, Taman Acacia Park, 71800 Nilai, Negeri Sembilan'],
            ['Siti Ayeesha', '3 Inovatif', '18', 'TR-PTG-T', 'Ahmad Tarmizi Noh', '0137047418', '0197580048', 'No. 89 Jalan Jati 11, Taman Acacia Park, 71800 Nilai, Negeri Sembilan'],
            ['Muhammad Daiyan Bin Mohd Herwan', 'Tahun 4', '17', 'TR-PTG', 'Nurul Bazilah', '0179754181', '0179754181', 'F709 Desa Palma Apartment, Bandar Baru Nilai, 71800 Nilai, Negeri Sembilan'],
            ['Riani Ayra Ramadhina Binti Mohamad Noorhisham', 'Tahun 3', '18', 'TR-PTG', 'Mohamad Noorhisham Bin Abdul Razak', '01155817076', '0193240347', 'No 202 Jalan Jati 14, Taman Desa Jati, 71800 Nilai'],
            ['Dany Hakeem', 'Tahun 3', '18', 'TR-PTG', 'Muhammad Syafiq', '0193912983', '0142989003', 'No 12 Jalan SA 10, Desa Salak Akasia, 43900 Sepang'],
            ['Aaliya Hasanah Binti Hasanuddin', '5 Inovatif', '16', 'TR-PTG', 'Hasanuddin Bin Alimuddin', '0197700277', '0197700266', 'No. 18, Jalan Jati 1/1, Taman Desa Jati, Bandar Baru Nilai'],
            ['Muhammad Miftah Bin Muhammad Faiz', 'Tahun 1', '20', 'TR-PAGI', 'Muhammad Faiz Bin Mohd Fauad', '0195916397', '0133086960', 'No 58, Jalan Laman 3/2, 71800 Nilai'],
            ['Arif Maliq Bin Rudi', '2 Inovatif', '19', 'TR-PAGI', 'Rudi Bin Ramadan', '0172747791', '0172110475', 'PT23652 Jalan Jati 5, Taman Desa Jati, 71800 Nilai, Negeri Sembilan'],
            ['Nur Ariana Binti Muhamad Adam', '1 Ungu', '20', 'TR-PAGI', 'Muhamad Adam Bin Jamaludin', '0122349603', '0197590109', 'PT5832, Jalan 9/3K, Taman Desa Anggerik, 71800 Nilai'],
            ['Aisya Khaulah Binti Mohd Amiru', '1 Aspirasi', '20', 'TR-PAGI', 'Mohd Amiru Bin Zailam', '0179609430', '0136303109', 'No 477 Jalan Tiara Sendayan 2/7, Taman Tiara Sendayan, 71900 Labu, Negeri Sembilan'],
            ['Nur Ayra Binti Mohd Azuan', '1 Bestari', '20', 'TR-PAGI', 'Mohd Azuan Bin Hanapi', '0148238359', '01121919128', 'PT 7606, Jalan BBN 4/1B, Taman Desa Jasmin, 71800 Nilai, Negeri Sembilan'],
        ];

        $familyUsers = [];
        $usedEmails = [];
        $students = [];

        foreach ($rows as $idx => $row) {
            [$childName, $school, $birthYr, $progCode, $guardianName, $phone, $famKey, $address] = $row;

            if (!isset($familyUsers[$famKey])) {
                $slug = Str::slug(Str::words(str_replace(['Bin ', 'Binti ', 'Bt '], '', $guardianName), 2, ''), '.');
                $email = $slug . '@gmail.com';
                $n = 2;
                while (in_array($email, $usedEmails)) {
                    $email = $slug . $n . '@gmail.com';
                    $n++;
                }
                $usedEmails[] = $email;

                $familyUsers[$famKey] = DB::table('users')->insertGetId([
                    'name' => $guardianName,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'role' => 'parent',
                    'status' => 'active',
                    'password' => $password,
                    'last_login_at' => '2026-12-05 09:15:00',
                    'created_at' => '2026-09-25 10:00:00',
                    'updated_at' => $now,
                ]);
            }

            $parentId = $familyUsers[$famKey];
            $program = $programMap[$progCode];
            $seq = $idx + 1;
            $ic = sprintf('%s%02d%02d-05-%04d', $birthYr, ($seq % 12) + 1, ($seq % 27) + 1, 5000 + $seq);

            $studentId = DB::table('students')->insertGetId([
                'user_id' => $parentId,
                'program_id' => $program['id'],
                'student_code' => sprintf('CI-2026-%03d', $seq),
                'full_name' => $childName,
                'ic_number' => $ic,
                'school_name' => $school,
                'registered_date' => '2026-09-28',
                'support_doc_path' => null,
                'status' => 'active',
                'deleted_at' => null,
                'created_at' => '2026-09-28 10:00:00',
                'updated_at' => $now,
            ]);

            $students[] = [
                'seq' => $seq,
                'student_id' => $studentId,
                'user_id' => $parentId,
                'base_fee' => (float) $program['base_fee'],
                'tuition_fee' => (float) $program['tuition_fee'],
            ];
        }

        $months = [
            '2026-10' => ['issue' => '2026-10-01', 'due' => '2026-10-07', 'ot' => 3],
            '2026-11' => ['issue' => '2026-11-01', 'due' => '2026-11-07', 'ot' => 8],
            '2026-12' => ['issue' => '2026-12-01', 'due' => '2026-12-07', 'ot' => 5],
        ];

        $methods = ['DuitNow QR', 'FPX', 'Bank Transfer'];

        foreach ($months as $month => $cfg) {
            $rcpt = 1;
            foreach ($students as $st) {
                $n = $st['seq'];
                $ot = ($n <= $cfg['ot']) ? 20.00 : 0.00;
                $total = $st['base_fee'] + $st['tuition_fee'] + $ot;

                $status = 'paid';
                if ($month === '2026-12') {
                    if (in_array($n, [46, 47])) {
                        $status = 'pending';
                    } elseif (in_array($n, [48, 49])) {
                        $status = 'unpaid';
                    }
                }

                $invoiceId = DB::table('invoices')->insertGetId([
                    'invoice_no' => sprintf('Yuran/%s/%03d', $month, $n),
                    'student_id' => $st['student_id'],
                    'billing_month' => $month,
                    'issue_date' => $cfg['issue'],
                    'due_date' => $cfg['due'],
                    'base_amount' => $st['base_fee'],
                    'tuition_amount' => $st['tuition_fee'],
                    'overtime_amount' => $ot,
                    'total_amount' => $total,
                    'status' => $status,
                    'notes' => null,
                    'deleted_at' => null,
                    'created_at' => $cfg['issue'] . ' 08:00:00',
                    'updated_at' => $cfg['issue'] . ' 08:00:00',
                ]);

                if ($status === 'paid') {
                    $payDate = sprintf('%s-%02d', $month, ($n % 5) + 1);
                    DB::table('payments')->insert([
                        'receipt_no' => sprintf('Resit/%s/%03d', $month, $rcpt++),
                        'invoice_id' => $invoiceId,
                        'submitted_by' => $st['user_id'],
                        'verified_by' => $adminId,
                        'amount_paid' => $total,
                        'payment_date' => $payDate,
                        'payment_method' => $methods[$n % count($methods)],
                        'proof_file_path' => null,
                        'approval_status' => 'approved',
                        'remarks' => null,
                        'verified_at' => $payDate . ' 14:30:00',
                        'created_at' => $payDate . ' 10:15:00',
                        'updated_at' => $payDate . ' 14:30:00',
                    ]);
                } elseif ($status === 'pending') {
                    DB::table('payments')->insert([
                        'receipt_no' => sprintf('Resit/%s/P%02d', $month, $n),
                        'invoice_id' => $invoiceId,
                        'submitted_by' => $st['user_id'],
                        'verified_by' => null,
                        'amount_paid' => $total,
                        'payment_date' => '2026-12-04',
                        'payment_method' => 'DuitNow QR',
                        'proof_file_path' => null,
                        'approval_status' => 'pending',
                        'remarks' => null,
                        'verified_at' => null,
                        'created_at' => '2026-12-04 11:20:00',
                        'updated_at' => '2026-12-04 11:20:00',
                    ]);
                }
            }
        }

        $categories = [
            'elektrik' => ['name' => 'Bil Elektrik',  'slug' => $elecSlug,    'monthly_budget' => 180.00],
            'air'      => ['name' => 'Bil Air',       'slug' => $waterSlug,   'monthly_budget' => 60.00],
            'internet' => ['name' => 'Bil Internet',  'slug' => 'internet',   'monthly_budget' => 100.00],
            'makan'    => ['name' => 'Makan & Minum', 'slug' => 'food-drink', 'monthly_budget' => 3500.00],
            'gaji'     => ['name' => 'Gaji Pekerja',  'slug' => 'salary',     'monthly_budget' => 2400.00],
        ];

        $catIds = [];
        foreach ($categories as $k => $cat) {
            $catIds[$k] = DB::table('expense_categories')->insertGetId(array_merge($cat, [
                'description' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $expenses = [
            ['elektrik', 'EXP/2026-10/001', 'TNB',                    '2026-10-05', '2026-10', 138.00],
            ['air',      'EXP/2026-10/002', 'SAINS',                  '2026-10-06', '2026-10', 38.00],
            ['internet', 'EXP/2026-10/003', 'Unifi',                  '2026-10-07', '2026-10', 100.00],
            ['makan',    'EXP/2026-10/004', 'Makan & Minum Transit',  '2026-10-25', '2026-10', 3124.00],
            ['gaji',     'EXP/2026-10/005', 'Gaji Pekerja (2 Orang)', '2026-10-28', '2026-10', 2400.00],

            ['elektrik', 'EXP/2026-11/001', 'TNB',                    '2026-11-05', '2026-11', 145.00],
            ['air',      'EXP/2026-11/002', 'SAINS',                  '2026-11-06', '2026-11', 43.00],
            ['internet', 'EXP/2026-11/003', 'Unifi',                  '2026-11-07', '2026-11', 100.00],
            ['makan',    'EXP/2026-11/004', 'Makan & Minum Transit',  '2026-11-25', '2026-11', 3212.00],
            ['gaji',     'EXP/2026-11/005', 'Gaji Pekerja (2 Orang)', '2026-11-28', '2026-11', 2400.00],

            ['elektrik', 'EXP/2026-12/001', 'TNB',                    '2026-12-05', '2026-12', 137.00],
            ['air',      'EXP/2026-12/002', 'SAINS',                  '2026-12-06', '2026-12', 39.00],
            ['internet', 'EXP/2026-12/003', 'Unifi',                  '2026-12-07', '2026-12', 100.00],
            ['makan',    'EXP/2026-12/004', 'Makan & Minum Transit',  '2026-12-23', '2026-12', 2924.00],
            ['gaji',     'EXP/2026-12/005', 'Gaji Pekerja (2 Orang)', '2026-12-26', '2026-12', 2400.00],
        ];

        foreach ($expenses as [$cat, $ref, $vendor, $date, $month, $amount]) {
            DB::table('expenses')->insert([
                'expense_category_id' => $catIds[$cat],
                'recorded_by' => $adminId,
                'ref_no' => $ref,
                'vendor_name' => $vendor,
                'expense_date' => $date,
                'billing_month' => $month,
                'amount' => $amount,
                'status' => 'paid',
                'receipt_image_path' => null,
                'notes' => null,
                'deleted_at' => null,
                'created_at' => $date . ' 16:00:00',
                'updated_at' => $date . ' 16:00:00',
            ]);
        }
    }
}
