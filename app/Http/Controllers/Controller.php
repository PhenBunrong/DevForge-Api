<?php

namespace App\Http\Controllers;

use App\Concerns\CriteriaParseable;
use App\Concerns\Restable;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use CriteriaParseable, Restable, ValidatesRequests;

    protected int $limit = 20 {
        get {
            return $this->limit;
        }
        set {
            $this->limit = $this->checkLimit($value ?: 20);
        }
    }

    protected int $maxLimit = 500;

    protected int $minLimit = 1;

    private function checkLimit(int $limit): int
    {
        if (! is_numeric($limit)) {
            return $this->limit;
        }

        if ($limit < $this->minLimit) {
            return $this->minLimit;
        }

        if ($limit > $this->maxLimit) {
            return $this->maxLimit;
        }

        return $limit;
    }
}
