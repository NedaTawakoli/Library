<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    /** @use HasFactory<\Database\Factories\BorrowingFactory> */
    use HasFactory;
    protected $fillable = [
        "book_id",
        "member_id",
        "borrowed_date",
        "due_date",
        "returned_date",
        "status"
    ];
    protected $casts = [
        "borrowed_date"=>"date",
        "due_date"=>"date",
        "returned_date",
    ];
    public function book(){
        return $this->belongsTo(book::class);
    }
    public function member(){
        return $this->belongsTo(member::class);
    }
    public function inOverdue(){
        return $this->due_date< Carbon::today() && $this->status ==="borrowed";
    }
}
