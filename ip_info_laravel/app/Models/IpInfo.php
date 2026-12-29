<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpInfo extends Model
{
    protected $table = 'ip_infos';
    protected $fillable = [
        'user_id',
        'vendor_id',
        'commodity_type_id',
        'ip',
        'asn',
        'as_name',
        'as_domain',
        'country_code',
        'country',
        'continent_code',
        'continent',
        'platform',
        'browser',
        'device',
        'is_mobile',
        'is_tablet',
        'is_desktop',
        'is_robot',
        'robot_name',
    ];
}
