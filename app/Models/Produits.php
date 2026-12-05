<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produits extends Model
{
   
    protected function casts() : array 
    {
        return [
            'ingredients' => 'array',
        ];
    }
    
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault(['name' => "Pas de user"]);
    }

}