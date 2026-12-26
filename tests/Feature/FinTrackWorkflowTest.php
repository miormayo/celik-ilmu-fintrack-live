<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinTrackWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createSetup(): array
    {
        $admin = User::create([
            'name' => 'Mior Admin',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $parent = User::create([
            'name' => 'Puan Faridah',
            'email' => 'parent@test.com',
            'role' => 'parent',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $program = Program::create([
            'code' => 'TR-RENDAH',
            'name' => 'Transit + Tuisyen Sekolah Rendah',
            'base_fee' => 250.00,
            'tuition_fee' => 130.00,
            'is_active' => true,
        ]);

        $student = Student::create([
            'user_id' => $parent->id,
            'program_id' => $program->id,
            'student_code' => 'CIM-2026-001',
            'full_name' => 'Muhammad Adam Harith',
            'ic_number' => '160412-10-1423',
            'school_name' => 'SK Jalan Empat',
            'registered_date' => '2026-01-03',
            'status' => 'active',
        ]);

        return compact('admin', 'parent', 'program', 'student');
    }

    public function test_login_screen_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_parent_is_blocked_from_admin_expenses_and_reports(): void
    {
        ['parent' => $parent] = $this->createSetup();

        $this->actingAs($parent)->get('/expenses')->assertStatus(403);
        $this->actingAs($parent)->get('/reports')->assertStatus(403);
        $this->actingAs($parent)->get('/users')->assertStatus(403);
    }

    public function test_admin_can_generate_bulk_monthly_invoices(): void
    {
        ['admin' => $admin, 'student' => $student] = $this->createSetup();

        $response = $this->actingAs($admin)->post('/invoices/generate-bulk', [
            'billing_month' => '2026-12',
            'due_day' => 10,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('invoices', [
            'student_id' => $student->id,
            'billing_month' => '2026-12',
            'total_amount' => 380.00,
            'status' => 'unpaid',
        ]);
    }

    public function test_receipt_pdf_is_locked_until_admin_approves_payment(): void
    {
        Storage::fake('public');
        ['admin' => $admin, 'parent' => $parent, 'student' => $student] = $this->createSetup();

        $invoice = Invoice::create([
            'invoice_no' => Invoice::generateInvoiceNo('2026-12'),
            'student_id' => $student->id,
            'billing_month' => '2026-12',
            'issue_date' => '2026-12-01',
            'due_date' => '2026-12-10',
            'base_amount' => 250.00,
            'tuition_amount' => 130.00,
            'overtime_amount' => 0.00,
            'total_amount' => 380.00,
            'status' => 'unpaid',
        ]);

        // 1. Sebelum bayar / lulus, muat turun Resit Rasmi PDF dikunci (redirect kembali)
        $lockedResponse = $this->actingAs($parent)->get(route('invoices.receipt-pdf', $invoice));
        $lockedResponse->assertRedirect(route('invoices.show', $invoice));

        // 2. Ibu bapa muat naik bukti resit -> status bertukar kepada pending
        $fakeSlip = UploadedFile::fake()->create('resit-duitnow.pdf', 120, 'application/pdf');
        $this->actingAs($parent)->post(route('payments.store', $invoice), [
            'amount_paid' => 380.00,
            'payment_date' => '2026-12-05',
            'payment_method' => 'fpx_transfer',
            'proof_file' => $fakeSlip,
            'remarks' => 'Bayaran penuh Disember',
        ])->assertRedirect(route('invoices.show', $invoice));

        $invoice->refresh();
        $this->assertEquals('pending', $invoice->status);

        // 3. Admin klik Approve -> status invois bertukar kepada paid
        $payment = Payment::where('invoice_id', $invoice->id)->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('payments.approve', $payment), ['remarks' => 'Disahkan dalam penyata BIMB'])
            ->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);

        // 4. Selepas diluluskan, muat turun Resit Rasmi PDF berjaya (HTTP 200 application/pdf)
        $pdfResponse = $this->actingAs($parent)->get(route('invoices.receipt-pdf', $invoice));
        $pdfResponse->assertStatus(200);
    }

    public function test_soft_deleted_student_can_be_restored_by_admin(): void
    {
        ['admin' => $admin, 'student' => $student] = $this->createSetup();

        $this->actingAs($admin)->delete(route('students.destroy', $student))->assertRedirect();
        $this->assertSoftDeleted('students', ['id' => $student->id]);

        $this->actingAs($admin)->patch(route('students.restore', $student->id))->assertRedirect();
        $this->assertDatabaseHas('students', ['id' => $student->id, 'deleted_at' => null]);
    }

    public function test_admin_can_view_financial_reports_page(): void
    {
        ['admin' => $admin] = $this->createSetup();

        $response = $this->actingAs($admin)->get('/reports');
        $response->assertStatus(200);
    }
}
