<?php

namespace App\Interfaces\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

interface AbstractControllerInterface
{
    public function index(Request $request): JsonResponse;

    public function store(Request $request): JsonResponse;

    public function show(Request $request, string $id): JsonResponse;

    public function update(Request $request, string $id): JsonResponse;

    public function destroy(string $id): JsonResponse;
}
