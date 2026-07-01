<?php

namespace App\Services\TeknisiServices;

use App\Repositories\TeknisiRepositories\TeknisiRepository;

class TeknisiService
{
    private TeknisiRepository $teknisiRepository;

    public function __construct(TeknisiRepository $teknisiRepository)
    {
        $this->teknisiRepository = $teknisiRepository;
    }
}
