<?php

namespace App\Transformers;

use Illuminate\Support\Carbon;
use League\Fractal\TransformerAbstract;

abstract class BaseTransformer extends TransformerAbstract
{
    public function addTimesHumanReadable($entity, $responseData, array $columns = [], bool $isIncludeDefault = true): array
    {
        $auth = app('auth');
        if (! $auth->check()) {
            $responseData['created_at'] = isset($entity->created_at) ? $entity->created_at->toDateTimeString() : null;

            return $responseData;
        }

        $readable = function ($column) use ($entity) {
            $at = Carbon::parse($entity->{$column});

            return [$column => $at->format(config('date-format.ymdhis'))];
        };
        $isHasCustom = count($columns) > 0;
        $defaults = ['created_at', 'updated_at', 'deleted_at'];
        // only custom
        if ($isHasCustom && ! $isIncludeDefault) {
            $toBeConvert = $columns;
        }  // custom and defaults
        elseif ($isHasCustom && $isIncludeDefault) {
            $toBeConvert = array_merge($columns, $defaults);
        } // only defaults
        else {
            $toBeConvert = $defaults;
        }
        $return = [];
        foreach ($toBeConvert as $column) {
            $date = $entity->{$column} ?? null;
            $return = array_merge($return, (! is_null($date)) ? array_merge($return, $readable($column)) : []);
        }

        return array_merge($responseData, $return);
    }
}
