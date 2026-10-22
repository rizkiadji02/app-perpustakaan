<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanReturnTest extends TestCase
{
    use RefreshDatabase;

    public function test_loan_can_be_returned_with_todays_date(): void
    {
        $loan = $this->createLoan();

        $this->put(route('loans.kembalikan', $loan->id))
            ->assertRedirect(route('loans.index'))
            ->assertSessionHas('success', 'Buku berhasil dikembalikan.');

        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now()->toDateString(),
        ]);
    }

    public function test_loan_list_shows_status_badges_and_return_action_only_for_active_loans(): void
    {
        $borrowedLoan = $this->createLoan('dipinjam');
        $this->createLoan('dikembalikan');
        $this->createLoan('terlambat');

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertSee('badge-borrowed')
            ->assertSee('badge-returned')
            ->assertSee('badge-overdue')
            ->assertSee(route('loans.kembalikan', $borrowedLoan->id))
            ->assertSee('Kembalikan');
    }

    private function createLoan(string $status = 'dipinjam'): Loan
    {
        $member = Member::create([
            'nama' => 'Anggota Uji',
            'nim' => fake()->unique()->numerify('##########'),
            'email' => fake()->unique()->safeEmail(),
            'nomor_telepon' => '081234567890',
            'alamat' => 'Alamat Uji',
            'status' => 'aktif',
        ]);
        $user = User::create([
            'name' => 'Petugas Uji',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $loan = Loan::create([
            'member_id' => $member->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => now()->addDays(7)->toDateString(),
            'status' => $status,
        ]);

        $category = Category::create(['nama_kategori' => 'Kategori Uji']);
        $book = Book::create([
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun_terbit' => 2026,
            'isbn' => fake()->unique()->numerify('#############'),
            'stok' => 1,
            'category_id' => $category->id,
        ]);

        $loan->loanItems()->create(['book_id' => $book->id]);

        return $loan;
    }
}
