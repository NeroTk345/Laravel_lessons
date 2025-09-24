<?php

namespace App\Models;

class job
{
    public static function all(): array 
    {

        return [
            [
                'id' => 1,
                'title' => 'Director',
                'salary' => '$900,000'
            ],
            [
                'id' => 2,
                'title' => 'Programmer',
                'salary' => '$50,000'
            ],
            [
                'id' => 3,
                'title' => 'Nurse',
                'salary' => '$500,000'
            ]
        ];
    }
}