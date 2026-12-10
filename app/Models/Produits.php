<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produits extends Model
{
    use HasFactory;
   
    protected function casts() : array 
    {
        return [
            'ingredients' => 'array',
        ];
    }
    
    public function users() : BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

}