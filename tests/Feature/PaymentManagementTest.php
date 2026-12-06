<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'is_system' => true,
        ]);

        return User::create([
            'name' => 'Gym Admin',
            'email' => 'admin@example.com',
            'password' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);
    }

    private function makeMember(): Member
    {
        return Member::create([
            'member_code' => 'GYM-00001',
            'full_name' => 'Ali Raza',
            'phone' => '03009998888',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ]);
    }

    private function makePayment(array $attributes = []): Payment
    {
        return Payment::create(array_merge([
            'payment_code' => 'PAY-00001',
            'payment_type' => 'membership',
            'amount' => 5000,
            'discount' => 0,
            'tax' => 0,
            'total' => 5000,
            'payment_method' => 'cash',
            'payment_date' => '2026-01-05',
            'status' => 'paid',
            'paid_at' => now(),
        ], $attributes));
    }

    public function test_payments_index_lists_and_filters_payments(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();

        $this->makePayment(['member_id' => $member->id]);
        $this->makePayment([
            'member_id' => $member->id,
            'payment_code' => 'PAY-00002',
            'payment_type' => 'training_package',
            'total' => 3000,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $this->get(route('payments.index'))
            ->assertOk()
            ->assertSee('PAY-00001')
            ->assertSee('PAY-00002')
            ->assertSee('Ali Raza');

        $this->get(route('payments.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('PAY-00002')
            ->assertDontSee('PAY-00001');
    }

    public function test_payment_can_be_recorded_with_calculated_total(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();

        $response = $this->actingAs($admin)->post(route('payments.store'), [
            'member_id' => $member->id,
            'payment_type' => 'membership',
            'amount' => 5000,
            'discount' => 500,
            'tax' => 250,
            'payment_method' => 'card',
            'payment_date' => '2026-01-10',
            'status' => 'paid',
            'reference' => 'TXN-123',
            'notes' => 'Monthly fee',
        ]);

        $payment = Payment::firstOrFail();

        $response->assertRedirect(route('payments.show', $payment));
        $this->assertSame('PAY-00001', $payment->payment_code);
        $this->assertSame('4750.00', $payment->total);
        $this->assertSame($admin->id, $payment->received_by);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame('2026-01-10', $payment->payment_date->toDateString());
    }

    public function test_pending_payment_can_be_updated_and_marked_paid(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $payment = $this->makePayment([
            'member_id' => $member->id,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $this->actingAs($admin)->put(route('payments.update', $payment), [
            'member_id' => $member->id,
            'payment_type' => 'membership',
            'amount' => 6000,
            'discount' => 1000,
            'tax' => 0,
            'payment_method' => 'bank_transfer',
            'payment_date' => '2026-01-05',
            'status' => 'pending',
            'reference' => 'BANK-99',
        ])->assertRedirect(route('payments.show', $payment));

        $payment->refresh();
        $this->assertSame('5000.00', $payment->total);
        $this->assertSame('bank_transfer', $payment->payment_method);
        $this->assertNull($payment->paid_at);

        $this->actingAs($admin)
            ->from(route('payments.show', $payment))
            ->patch(route('payments.paid', $payment))
            ->assertRedirect(route('payments.show', $payment));

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertNotNull($payment->fresh()->paid_at);
    }

    public function test_payment_can_be_deleted(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $payment = $this->makePayment(['member_id' => $member->id]);

        $this->actingAs($admin)->delete(route('payments.destroy', $payment))
            ->assertRedirect(route('payments.index'));

        $this->assertSoftDeleted($payment);
    }

    public function test_payment_reports_summarize_collections(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();

        $this->makePayment(['member_id' => $member->id]);
        $this->makePayment([
            'member_id' => $member->id,
            'payment_code' => 'PAY-00002',
            'payment_type' => 'training_package',
            'amount' => 2000,
            'total' => 2000,
            'payment_method' => 'card',
        ]);
        $this->makePayment([
            'member_id' => $member->id,
            'payment_code' => 'PAY-00003',
            'amount' => 1000,
            'total' => 1000,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $this->get(route('payments.reports', ['from' => '2026-01-01', 'to' => '2026-01-31']))
            ->assertOk()
            ->assertSee('Collected')
            ->assertSee('7,000')
            ->assertSee('Membership')
            ->assertSee('Training package')
            ->assertSee('Cash')
            ->assertSee('Card');
    }

    public function test_payment_pages_render(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();
        $payment = $this->makePayment(['member_id' => $member->id]);

        $this->get(route('payments.index'))->assertOk()->assertSee('Payments');
        $this->get(route('payments.create'))->assertOk()->assertSee('Add Payment');
        $this->get(route('payments.show', $payment))->assertOk()->assertSee('PAY-00001');
        $this->get(route('payments.edit', $payment))->assertOk()->assertSee('Edit Payment');
        $this->get(route('payments.reports'))->assertOk()->assertSee('Payment Reports');
    }
}
