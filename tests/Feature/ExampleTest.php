<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_admin_dapat_membuka_dashboard_dan_laporan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/')->assertOk();
        $this->actingAs($admin)->get('/reports')->assertOk();
    }

    public function test_staf_tidak_dapat_membuka_halaman_admin(): void
    {
        $branch = Branch::create(['name' => 'Cabang Tes', 'address' => 'Alamat tes']);
        $staff = User::factory()->create(['role' => 'staff', 'branch_id' => $branch->id]);

        $this->actingAs($staff)->get('/users')->assertForbidden();
        $this->actingAs($staff)->get('/reports')->assertForbidden();
        $this->actingAs($staff)->get('/transactions/create')->assertOk();
    }
}
