<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Document extends Model {
    use HasFactory;
    protected $fillable = ['document_name','document_type','file_path','file_name','file_size','mime_type','documentable_type','documentable_id','notes'];
    public function documentable(){ return $this->morphTo(); }
}