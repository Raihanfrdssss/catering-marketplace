<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    protected $fillable = ['user_id', 'organization_name', 'organization_type', 'address', 'contact_name', 'telephone', 'company_email', 'verified_at'];
}
