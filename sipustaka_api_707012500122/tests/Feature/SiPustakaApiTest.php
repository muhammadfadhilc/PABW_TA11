<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
class SiPustakaApiTest extends TestCase
{
 use RefreshDatabase;
 private function book(): Book{return Book::create(['judul'=>'Belajar Laravel','penulis'=>'Budi','penerbit'=>'Kampus','tahun_terbit'=>2026,'stok'=>5]);}
 public function test_public_books_and_login_required_to_mutate(): void
 {
  $this->getJson('/api/books')->assertOk();
  $this->getJson('/api/books/999')->assertNotFound();
  $this->postJson('/api/books',['judul'=>'A'])->assertUnauthorized();
  $this->postJson('/api/loans',['book_id'=>1])->assertUnauthorized();
 }
 public function test_book_validation_and_private_cover(): void
 {
  Storage::fake('local');$u=User::factory()->create();
  $this->actingAs($u,'sanctum')->postJson('/api/books',['judul'=>'','stok'=>'huruf'])->assertUnprocessable();
  $id=$this->actingAs($u,'sanctum')->post('/api/books',['judul'=>'Buku Gambar','penulis'=>'Budi','penerbit'=>'Penerbit','tahun_terbit'=>2026,'stok'=>4,'cover'=>UploadedFile::fake()->image('buku.png')],['Accept'=>'application/json'])->assertCreated()->json('id');
  $this->get('/api/books/'.$id.'/cover')->assertOk();
  $this->actingAs($u,'sanctum')->post('/api/books',['judul'=>'Salah','penulis'=>'Budi','penerbit'=>'Penerbit','tahun_terbit'=>2026,'stok'=>1,'cover'=>UploadedFile::fake()->create('code.ino',1)],['Accept'=>'application/json'])->assertUnprocessable();
  $this->actingAs($u,'sanctum')->post('/api/books',['judul'=>'Terlalu Besar','penulis'=>'Budi','penerbit'=>'Penerbit','tahun_terbit'=>2026,'stok'=>1,'cover'=>UploadedFile::fake()->image('besar.png')->size(2500)],['Accept'=>'application/json'])->assertUnprocessable();
  $this->actingAs($u,'sanctum')->deleteJson('/api/books/'.$id)->assertOk();
  $this->get('/api/books/'.$id.'/cover')->assertNotFound();
 }
 public function test_loan_ownership_and_crud():void
 {
  $b=$this->book();$u=User::factory()->create();$other=User::factory()->create();
  $id=$this->actingAs($u,'sanctum')->postJson('/api/loans',['book_id'=>$b->id,'tanggal_pinjam'=>'2026-11-27','status'=>'Dipinjam'])->assertCreated()->json('id');
  $this->actingAs($other,'sanctum')->getJson('/api/loans/'.$id)->assertForbidden();
  $this->actingAs($other,'sanctum')->patchJson('/api/loans/'.$id,['status'=>'Dikembalikan'])->assertForbidden();
  $this->actingAs($other,'sanctum')->deleteJson('/api/loans/'.$id)->assertForbidden();
  $this->actingAs($u,'sanctum')->patchJson('/api/loans/'.$id,['status'=>'Dikembalikan','tanggal_kembali'=>'2026-12-01'])->assertOk();
  $this->actingAs($u,'sanctum')->deleteJson('/api/loans/'.$id)->assertOk();
 }
}
