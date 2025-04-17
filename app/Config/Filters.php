<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    public array $aliases = [
        'csrf'       => \CodeIgniter\Filters\CSRF::class,
        'toolbar'    => \CodeIgniter\Filters\DebugToolbar::class,  
        'roleFilter' => \App\Filters\RoleFilter::class, // Jika ada filter role
    ];

    public array $globals = [
        'before' => [
            'csrf' => ['except' => [
                'admin/delete/*',
                'admin/add',
                'masterdata/tambahBarangApbn',
                'masterdata/tambahBarangNonApbn',
                'api/kode-barang/*',
                'barang/hapus_dokumentasi'
            ]],
        ],
        'after' => [
            'toolbar',  
        ],
    ];
}
