<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests;

    protected function modalRedirect(RedirectResponse $response): JsonResponse|RedirectResponse
    {
        if (request()->header('X-Modal-Form') === '1') {
            return response()->json(['redirect' => $response->getTargetUrl()]);
        }

        return $response;
    }

    protected function recordActivity(string $activity, string $description): void
    {
        request()->attributes->set('activity_log', [
            'activity' => $activity,
            'description' => $description,
        ]);
    }
}
