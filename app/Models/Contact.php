<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    
    protected $guarded = [];
    public function customFieldValues() {
        return $this->hasMany(ContactCustomFieldValue::class);
    }


    public function getSecondary(){

        return $this->hasOne(Contact::class,'merged_into_id');
    }

}
