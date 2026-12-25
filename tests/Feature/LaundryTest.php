<?php

namespace Tests\Feature;

use App\Models\ComplaintSuggestion;
use App\Models\Item;
use App\Models\PriceList;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserVoucher;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaundryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    private PriceList $price;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@laundryxyz.com')->sole();
        $this->member = User::factory()->create(['point' => 10]);
        $this->price = PriceList::create([
            'item_id' => Item::value('id'),
            'category_id' => 1,
            'service_id' => Service::value('id'),
            'price' => 5000,
        ]);
    }

    private function fillCart(): void
    {
        $this->actingAs($this->admin)->post('/admin/transactions/session', [
            'item' => $this->price->item_id,
            'service' => $this->price->service_id,
            'category' => 1,
            'member-id' => $this->member->id,
            'quantity' => 3,
        ])->assertRedirect('/admin/transactions/create')->assertSessionHas('memberIdTransaction');
    }

    private function checkout(): Transaction
    {
        $this->fillCart();
        $this->post('/admin/transactions', ['service-type' => 2, 'voucher' => 0, 'payment-amount' => 25000])
            ->assertSessionHas('success');

        return Transaction::sole();
    }

    public function test_every_page_renders_with_data(): void
    {
        $transaction = $this->checkout();
        $voucher = Voucher::create(['name' => 'V', 'description' => 'D', 'discount_value' => 1000, 'point_need' => 5]);
        UserVoucher::create(['voucher_id' => $voucher->id, 'user_id' => $this->member->id, 'used' => 0]);
        $complaint = ComplaintSuggestion::create(['body' => 'Halo', 'type' => 1, 'user_id' => $this->member->id]);
        $this->fillCart();

        foreach (['', '/transactions/create', '/transactions', "/transactions/print/{$transaction->id}", '/price-lists', '/members', '/vouchers', '/complaint-suggestions', '/reports'] as $url) {
            $this->get('/admin'.$url)->assertOk();
        }
        $this->get('/profile')->assertOk();

        foreach (['transactions' => $transaction, 'price-lists' => $this->price, 'complaint-suggestions' => $complaint] as $path => $model) {
            $this->getJson("/admin/$path/{$model->id}")->assertOk()->assertJsonPath('id', $model->id);
        }

        $this->actingAs($this->member);
        foreach (['', '/price-lists', '/points', '/transactions', "/transactions/{$transaction->id}", '/complaint-suggestions'] as $url) {
            $this->get('/member'.$url)->assertOk();
        }
    }

    public function test_checkout_applies_voucher_and_service_cost(): void
    {
        $voucher = Voucher::create(['name' => 'V', 'description' => 'D', 'discount_value' => 2000, 'point_need' => 5]);
        $this->actingAs($this->member)->get("/member/vouchers/redeem/{$voucher->id}")->assertSessionHas('success');
        $owned = UserVoucher::sole();
        $this->assertSame(5, $this->member->refresh()->point);

        // 3 x 5.000 - 2.000 + 10.000 = 23.000
        $this->fillCart();
        $payment = ['service-type' => 2, 'voucher' => $owned->id];

        $this->post('/admin/transactions', [...$payment, 'payment-amount' => 22999])->assertSessionHas('error');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertEquals(0, $owned->refresh()->used);

        $this->post('/admin/transactions', [...$payment, 'payment-amount' => 23000])
            ->assertSessionHas('success')->assertSessionMissing('transaction');
        $this->assertDatabaseHas('transactions', ['total' => 23000, 'discount' => 2000, 'service_cost' => 10000]);
        $this->assertDatabaseHas('transaction_details', ['quantity' => 3, 'price' => 5000, 'sub_total' => 15000]);
        $this->assertEquals(1, $owned->refresh()->used);
        $this->assertSame(6, $this->member->refresh()->point);

        // A used voucher cannot be spent again
        $this->fillCart();
        $this->post('/admin/transactions', [...$payment, 'payment-amount' => 99999])->assertNotFound();
    }

    public function test_status_change_sets_finish_date(): void
    {
        $transaction = $this->checkout();

        $this->patchJson("/admin/transactions/{$transaction->id}", ['val' => 3])->assertOk();
        $this->assertNotNull($transaction->refresh()->finish_date);
    }

    public function test_members_cannot_open_someone_elses_transaction(): void
    {
        $transaction = $this->checkout();

        $this->actingAs(User::factory()->create())->get("/member/transactions/{$transaction->id}")->assertNotFound();
    }

    public function test_report_pdf_and_month_list(): void
    {
        $this->checkout();

        $this->postJson('/admin/reports/get-month', ['year' => now()->year])->assertJsonPath('0.Bulan', now()->month);

        $pdf = $this->post('/admin/reports/print', ['month' => now()->month, 'year' => now()->year])
            ->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
    }

    public function test_profile_photo_upload_replace_and_reset(): void
    {
        Storage::fake('public');
        $data = ['name' => 'Budi', 'gender' => 'L', 'address' => 'Badung', 'phone_number' => '0812'];
        $this->actingAs($this->member);

        $this->patch('/profile', [...$data, 'profile_picture' => UploadedFile::fake()->create('x.html', 1, 'text/html')])
            ->assertSessionHasErrors('profile_picture');

        $this->patch('/profile', [...$data, 'profile_picture' => $this->photo()])->assertSessionHas('success');
        $first = $this->member->refresh()->profile_picture;
        Storage::disk('public')->assertExists("images/$first");

        $this->patch('/profile', [...$data, 'profile_picture' => $this->photo()])->assertSessionHas('success');
        Storage::disk('public')->assertMissing("images/$first");

        $this->get('/profile/photo/delete')->assertSessionHas('success');
        $this->assertSame('default.jpg', $this->member->refresh()->profile_picture);
        $this->assertEmpty(Storage::disk('public')->files('images'));
    }

    private function photo(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('foto.jpg', (string) file_get_contents(public_path('img/profile/default.jpg')));
    }
}
