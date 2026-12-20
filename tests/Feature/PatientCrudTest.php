<?php

namespace Tests\Feature;

use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Nguyễn Văn A',
            'dob' => '1990-01-01',
            'gender' => 'nam',
            'record_code' => 'OC365-TEST-0001',
            'report_date' => '2026-12-20',
        ], $overrides);
    }

    public function test_index_returns_200_with_empty_state(): void
    {
        $this->get('/patients')
            ->assertOk()
            ->assertSee('Chưa có hồ sơ');
    }

    public function test_root_redirects_to_patients(): void
    {
        $this->get('/')->assertRedirect('/patients');
    }

    public function test_store_creates_patient(): void
    {
        $this->post('/patients', $this->validData())
            ->assertRedirect('/patients');
        $this->assertDatabaseHas('patients', ['record_code' => 'OC365-TEST-0001']);
    }

    public function test_store_fails_without_full_name(): void
    {
        $this->post('/patients', $this->validData(['full_name' => '']))
            ->assertSessionHasErrors('full_name');
        $this->assertDatabaseCount('patients', 0);
    }

    public function test_store_fails_with_duplicate_record_code(): void
    {
        Patient::create($this->validData());
        $this->post('/patients', $this->validData(['full_name' => 'Trùng mã']))
            ->assertSessionHasErrors('record_code');
    }

    public function test_search_filters_by_full_name(): void
    {
        Patient::create($this->validData(['full_name' => 'Trần Minh Anh', 'record_code' => 'A1']));
        Patient::create($this->validData(['full_name' => 'Phạm Quốc Khánh', 'record_code' => 'A2']));

        $this->get('/patients?q=Anh')
            ->assertOk()
            ->assertSee('Trần Minh Anh')
            ->assertDontSee('Phạm Quốc Khánh');
    }

    public function test_update_changes_patient(): void
    {
        $p = Patient::create($this->validData());
        $this->put("/patients/{$p->id}", $this->validData(['full_name' => 'Tên Mới']))
            ->assertRedirect('/patients');
        $this->assertEquals('Tên Mới', $p->fresh()->full_name);
    }

    public function test_destroy_removes_patient(): void
    {
        $p = Patient::create($this->validData());
        $this->delete("/patients/{$p->id}")->assertRedirect('/patients');
        $this->assertDatabaseMissing('patients', ['id' => $p->id]);
    }
}
