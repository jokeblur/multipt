<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use LogicException;
use Symfony\Component\HttpFoundation\Response;

class LogActivityMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $activity = $request->attributes->get('activity_log');

        if ($activity === null || (! $response->isSuccessful() && ! $response->isRedirection())) {
            return $response;
        }

        if (
            ! is_array($activity)
            || ! isset($activity['activity'], $activity['description'])
            || ! is_string($activity['activity'])
            || ! is_string($activity['description'])
        ) {
            throw new LogicException('Activity log data must contain string activity and description values.');
        }

        $user = $request->user();

        if ($user === null) {
            throw new LogicException('An authenticated user is required to record activity.');
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => $activity['activity'],
            'description' => $activity['description'],
            'ip_address' => $request->ip(),
        ]);

        return $response;
    }
}
