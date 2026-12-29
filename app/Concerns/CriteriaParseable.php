<?php

namespace App\Concerns;

use Illuminate\Http\Request;
use InvalidArgumentException;

trait CriteriaParseable
{
    protected array $methodWhitelist = ['index', 'show', 'export'];

    protected array $criteria = [];

    protected function criteria(Request $request): ?array
    {
        return $this->criteria ?: null;
    }

    protected function parserCriteria(Request $request, string $type): void
    {
        if (! isset($this->repository) || ! class_exists($this->repository::class)) {
            throw new InvalidArgumentException('Repository class does not exist.');
        }

        if (! in_array($type, $this->methodWhitelist, true)) {
            $type = implode(', ', $this->methodWhitelist);
            throw new InvalidArgumentException("Type must be one of $type");
        }

        $criteria = $this->criteria($request)[$type] ?? [];

        foreach ($criteria as $criterion => $value) {
            $v = is_int($criterion) ? new $value : new $criterion($value);
            $this->repository->pushCriteria($v);
        }
        // if ($request->boolean('onlyTrashed')) {
        //     $this->repository->pushCriteria(WhereOnlyTrashedCriteria::class);
        // } elseif ($request->boolean('withTrashed')) {
        //     $this->repository->pushCriteria(WithTrashedCriteria::class);
        // }
    }
}
