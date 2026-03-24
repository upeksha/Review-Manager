<?php

namespace App\Http\Middleware;

use App\Support\Campaigns\CampaignAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailCampaignsEnabled
{
    public function __construct(
        protected CampaignAccessService $access,
    ) {
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $business = $request->user()?->business;

        if ($business && ! $this->access->enabled($business)) {
            return redirect()
                ->route('dashboard.billing')
                ->withErrors(['campaigns' => $this->access->upgradeMessage($business)]);
        }

        return $next($request);
    }
}
