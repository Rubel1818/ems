<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfLocked
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // যদি ইউজারের স্ট্যাটাস 'draft' না হয় (অর্থাৎ submitted বা approved), তবে তাকে আটকে দাও
        if (auth()->check() && auth()->user()->status !== 'draft' && auth()->user()->status !== 'rejected') {
            return redirect()->route('lockdashboardView')
                ->with('error', 'আপনার তথ্য জমা দেওয়া হয়েছে বা অনুমোদিত হয়েছে। আপনি এখন আর কোনো পরিবর্তন করতে পারবেন না।');
        }


        return $next($request);
    }
}
