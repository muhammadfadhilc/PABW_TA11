<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Book extends Model
{
 protected $fillable=['judul','penulis','penerbit','tahun_terbit','stok','cover_path','cover_name'];
 protected $hidden=['cover_path'];
 protected $appends=['cover_url'];
 protected function coverUrl(): Attribute {return Attribute::get(fn()=> $this->cover_path ? url('/api/books/'.$this->id.'/cover') : null);}
 public function loans(){return $this->hasMany(Loan::class);}
}
