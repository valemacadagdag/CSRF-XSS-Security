<?php
namespace Config;
class Filters {
    public $aliases = [
        'csrf' => \CodeIgniter\Filters\CSRF::class
    ];
    public $globals = [
        'before' => [
            'csrf'
        ]
    ];
}