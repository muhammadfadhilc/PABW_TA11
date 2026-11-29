<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreBookRequest extends FormRequest
{
 public function authorize(): bool {return true;}
 public function rules(): array{return ['judul'=>['required','string','max:200'],'penulis'=>['required','string','max:150'],'penerbit'=>['required','string','max:150'],'tahun_terbit'=>['required','integer','between:1000,2100'],'stok'=>['required','integer','min:0'],'cover'=>['nullable','image','mimes:jpg,jpeg,png','max:2048']];}
 public function messages():array{return ['cover.max'=>'Ukuran sampul maksimal 2 MB.','cover.mimes'=>'Sampul harus JPG, JPEG, atau PNG.','cover.image'=>'Sampul harus berupa gambar.'];}
}
