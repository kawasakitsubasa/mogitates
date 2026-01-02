<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    use HasFactory;Schema::create('seasons', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->timestamps();
});
public function products()
{
    return $this->belongsToMany(Product::class);
}

}
