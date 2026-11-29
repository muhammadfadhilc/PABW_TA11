<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Loan extends Model
{
 protected $fillable=['book_id','user_id','tanggal_pinjam','tanggal_kembali','status'];
 protected function casts(): array {return ['tanggal_pinjam'=>'date:Y-m-d','tanggal_kembali'=>'date:Y-m-d'];}
 public function book(){return $this->belongsTo(Book::class);}
 public function user(){return $this->belongsTo(User::class);}
}
