<?php

namespace Tests\Feature;

use App\Seeders\PortfolioDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }

    public function test_demo_sign_in_and_main_pages(): void
    {
        $this->seed(PortfolioDemoSeeder::class);
        $this->seed(PortfolioDemoSeeder::class);
        $this->withoutExceptionHandling();
        $this->get('/login')->assertOk();
        $this->post('/login', [
            'email' => 'admin@example.test', 'password' => 'demo-test-only',
        ])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/employee')->assertOk()->assertSee('Pengasuh Demo');
        $this->get('/admin/nanny')->assertOk()->assertSee('Peserta 01');
        $this->get('/admin/transaction')->assertOk()->assertSee('Peserta 01');
        $this->post('/nanny/InputNanny', ['idchild' => 1, 'idnanny' => 1, 'idwaitinglist' => 1])
            ->assertRedirect('/admin/nanny');
        $this->assertDatabaseHas('waitinglist', ['id_waitingList' => 1, 'status' => 'Progress']);
        $this->assertDatabaseHas('nanny', ['id_biodataChild' => 1, 'id_biodataEmployee' => 1]);
        $this->post('/employee/InputForm', [
            'full_name' => 'Tester', 'email' => 'example@example.test', 'password' => 'demo-test-only',
            'join_date' => '2025-01-01', 'brith_date' => '1990-01-01', 'brith_place' => 'Contoh',
            'gender' => 'F', 'address' => 'Contoh', 'phone_number' => '00000',
            'status' => 'Aktif', 'religion' => '-', 'last_education' => '-', 'institution' => '-',
        ])->assertRedirect('/admin/employee');
        $this->assertDatabaseHas('biodataemployee', ['full_name' => 'Tester']);
    }

    public function test_guarded_actions_and_parent_and_employee_logins(): void
    {
        $this->seed(PortfolioDemoSeeder::class);
        $this->post('/nanny/InputNanny')->assertRedirect('/login');
        foreach ([2 => 'user', 3 => 'employee'] as $role => $prefix) {
            $this->post('/login', [
                'email' => 'demo'.$role.'@example.test', 'password' => 'demo-test-only',
            ])->assertRedirect('/'.$prefix.'/dashboard');
            $this->get('/'.$prefix.'/dashboard')->assertOk();
            $this->get($role === 2 ? '/user/registerChild' : '/employee/child')->assertOk();
            $this->post('/logout')->assertRedirect('/login');
        }
    }

    public function test_parent_registers_a_child_and_requests_care(): void
    {
        $this->seed(PortfolioDemoSeeder::class);
        $this->post('/register', [
            'email' => 'parent@example.test', 'username' => 'Orang Tua Uji',
            'address' => 'Contoh', 'phone_number' => '0000',
            'password' => 'demo-test-only', 'password_confirmation' => 'demo-test-only',
        ])->assertRedirect('/login');
        $this->post('/login', ['email' => 'parent@example.test', 'password' => 'demo-test-only'])
            ->assertRedirect('/user/dashboard');
        $this->post('/registerChild/Entrusted', ['id_child' => 1])->assertNotFound();
        $this->post('/registerChild/InputForm', [
            'full_name' => 'Anak Uji', 'gender' => 'F', 'brith_place' => 'Contoh', 'brith_date' => '2023-01-01',
        ])->assertRedirect('/user/registerChild');
        $this->get('/user/registerChild')->assertOk()->assertSee('Anak Uji')->assertDontSee('Peserta 01');
        $childId = \DB::table('biodatachild')->where('full_name', 'Anak Uji')->value('id_biodataChild');
        $response = $this->post('/registerChild/Entrusted', ['id_child' => $childId]);
        $paymentId = \DB::table('transaction')->where('id_biodataChild', $childId)->value('id_transaction');
        $response->assertRedirect('/user/payment?id='.$paymentId);
        $this->get('/user/payment?id='.$paymentId)->assertOk()->assertSee('Anak Uji');
        $this->post('/payment/uploadTf', ['id' => $paymentId])->assertRedirect('/user/registerChild');
        $this->assertDatabaseHas('transaction', ['id_transaction' => $paymentId, 'status' => 'Validation']);
    }
}
