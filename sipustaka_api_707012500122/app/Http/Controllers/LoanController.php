<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class LoanController extends Controller
{
 public function index(Request $request): JsonResponse
 {
   return response()->json(Loan::with('book:id,judul')->where('user_id',$request->user()->id)->latest()->get());
 }
 public function show(Request $request,int|string $id): JsonResponse
 {
   return response()->json($this->owned($request,$id)->load('book:id,judul'));
 }
 public function store(StoreLoanRequest $request): JsonResponse
 {
   $data=$request->safe()->only(['book_id','tanggal_pinjam','tanggal_kembali','status']);
   $data['status']=$data['status']??'Dipinjam';
   // user_id berasal dari token login, bukan browser
   $loan=$request->user()->loans()->create($data);
   return response()->json($loan->load('book:id,judul'),201);
 }
 public function update(UpdateLoanRequest $request,int|string $id): JsonResponse
 {
   $loan=$this->owned($request,$id);
   $loan->update($request->safe()->only(['book_id','tanggal_pinjam','tanggal_kembali','status']));
   return response()->json($loan->fresh()->load('book:id,judul'));
 }
 public function destroy(Request $request,int|string $id): JsonResponse
 {
   $this->owned($request,$id)->delete();
   return response()->json(['message'=>'Peminjaman berhasil dihapus']);
 }
 private function owned(Request $request,int|string $id): Loan
 {
   $loan=Loan::findOrFail($id);
   if((int)$loan->user_id !== (int)$request->user()->id)abort(403,'Anda tidak berhak mengelola peminjaman ini');
   return $loan;
 }
}
