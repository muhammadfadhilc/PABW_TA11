<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
class BookController extends Controller
{
 public function index(): JsonResponse{return response()->json(Book::latest()->get());}
 public function show(int|string $id): JsonResponse{return response()->json(Book::findOrFail($id));}
 public function store(StoreBookRequest $request): JsonResponse
 {
   $data=$request->safe()->only(['judul','penulis','penerbit','tahun_terbit','stok']);
   if($request->hasFile('cover')) $data=[...$data,...$this->storeCover($request->file('cover'))];
   return response()->json(Book::create($data),201);
 }
 public function update(UpdateBookRequest $request,int|string $id): JsonResponse
 {
   $book=Book::findOrFail($id);$data=$request->safe()->only(['judul','penulis','penerbit','tahun_terbit','stok']);
   if($request->hasFile('cover')) {
      $new=$this->storeCover($request->file('cover'));
      $this->deleteCover($book);$data=[...$data,...$new];
   } elseif($request->boolean('remove_cover')) {
      $this->deleteCover($book);$data=[...$data,'cover_path'=>null,'cover_name'=>null];
   }
   $book->update($data);return response()->json($book->fresh());
 }
 public function destroy(int|string $id): JsonResponse
 {
   $book=Book::findOrFail($id);
   if($book->loans()->exists())return response()->json(['message'=>'Buku tidak dapat dihapus karena memiliki riwayat peminjaman'],409);
   $this->deleteCover($book);$book->delete();return response()->json(['message'=>'Buku berhasil dihapus']);
 }
 public function cover(int|string $id): StreamedResponse
 {
   $book=Book::findOrFail($id);
   if(!$book->cover_path || !Storage::disk('local')->exists($book->cover_path))abort(404,'Cover tidak ditemukan');
   return Storage::disk('local')->response($book->cover_path,$book->cover_name,[],'inline');
 }
 private function storeCover(UploadedFile $file): array{return ['cover_path'=>$file->store('covers','local'),'cover_name'=>$file->getClientOriginalName()];}
 private function deleteCover(Book $book):void{if($book->cover_path) Storage::disk('local')->delete($book->cover_path);}
}
