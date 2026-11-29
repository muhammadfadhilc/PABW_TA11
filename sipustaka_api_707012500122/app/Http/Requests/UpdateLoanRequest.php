<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateLoanRequest extends FormRequest
{
 public function authorize():bool{return true;}
 public function rules():array{return ['book_id'=>['sometimes','required','integer','exists:books,id'],'tanggal_pinjam'=>['sometimes','required','date_format:Y-m-d'],'tanggal_kembali'=>['nullable','date_format:Y-m-d'],'status'=>['sometimes','required',Rule::in(['Dipinjam','Dikembalikan'])]];}
 public function withValidator($validator): void
 {
   $validator->after(function ($validator) {
     $loan=$this->route('id')?\App\Models\Loan::find($this->route('id')):null;
     $start=$this->input('tanggal_pinjam',$loan?->tanggal_pinjam?->format('Y-m-d'));
     $end=$this->input('tanggal_kembali',$loan?->tanggal_kembali?->format('Y-m-d'));
     if($start&&$end&&strtotime($end)<strtotime($start)) $validator->errors()->add('tanggal_kembali','Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.');
   });
 }
}
