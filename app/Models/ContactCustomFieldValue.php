<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactCustomFieldValue extends Model
{
   protected $guarded = [];
    public function contact() { return $this->belongsTo(Contact::class); }
    public function customField() { return $this->belongsTo(CustomField::class); }
}
