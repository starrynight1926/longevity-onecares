<?php

namespace Tests\Feature;

use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfExportTest extends TestCase
{
    use RefreshDatabase;

    private function makePatient(): Patient
    {
        return Patient::create([
            'full_name' => 'Nguyễn Văn PDF',
            'dob' => '1990-05-05',
            'gender' => 'nam',
            'record_code' => 'OC365-PDF-0001',
            'report_date' => '2026-12-20',
            'family_hypertension' => 'Có (bố)',
            'lifestyle_sleep' => '7 tiếng',
            'notes' => 'Ghi chú thử nghiệm xuất PDF.',
        ]);
    }

    public function test_pdf_route_returns_pdf_content_type(): void
    {
        $patient = $this->makePatient();
        $response = $this->get(route('patients.pdf', $patient));
        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_pdf_body_starts_with_pdf_signature(): void
    {
        $patient = $this->makePatient();
        $response = $this->get(route('patients.pdf', $patient));
        $this->assertSame('%PDF', substr($response->getContent(), 0, 4));
    }

    public function test_show_page_has_pdf_button(): void
    {
        $patient = $this->makePatient();
        $this->get(route('patients.show', $patient))
            ->assertOk()
            ->assertSee('In PDF');
    }
}
