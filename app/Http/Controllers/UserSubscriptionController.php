<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class UserSubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $subscriptions = Subscription::where('end_date', '>', Carbon::today())->get();

        return view('pages.usersubscription.index', compact('subscriptions'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function table()
    {
        $today = \Carbon\Carbon::today();

        $userSubscriptions = UserSubscription::with('subscription')
            ->where('user_id', auth()->id())
            ->get();

        // Total subscriptions
        $userSubscriptionTotal = $userSubscriptions->count();

        // ✅ TOTAL ALLOWED POSTS (ACTIVE + EXPIRED)
        $totalAllowedPosts = $userSubscriptions
            ->sum(fn($sub) => $sub->subscription->post_number ?? 0);

        // ✅ ACTIVE ALLOWED POSTS (ONLY CURRENT)
        $activeAllowedPosts = $userSubscriptions
            ->filter(function ($sub) use ($today) {
                return $sub->status === 'active'
                    && $sub->start_date
                    && $sub->end_date
                    && $today->between($sub->start_date, $sub->end_date);
            })
            ->sum(fn($sub) => $sub->subscription->post_number ?? 0);

        // Used posts
        $usedPosts = Blog::where('user_id', auth()->id())->count();

        // Remaining posts (ONLY from active)
        $remainingPosts = max($activeAllowedPosts - $usedPosts, 0);

        return view(
            'pages.usersubscription.table',
            compact(
                'userSubscriptions',
                'userSubscriptionTotal',
                'totalAllowedPosts',
                'activeAllowedPosts',
                'usedPosts',
                'remainingPosts'
            )
        );
    }



    // public function subscribe(Request $request)
    // {
    //     $subscription = Subscription::find($request->subscription_id);

    //     if (!$subscription) {
    //         return response()->json(['success' => false, 'message' => 'Subscription not found']);
    //     }

    //     // Check if the user already subscribed
    //     // $existing = UserSubscription::where('user_id', auth()->id())->first();
    //     // if ($existing) {
    //     //     return response()->json(['success' => false, 'message' => 'You already have a subscription']);
    //     // }

    //     // Create subscription for the user
    //     UserSubscription::create([
    //         'user_id' => auth()->id(),
    //         'subscription_id' => $subscription->id,
    //         'start_date'      => $subscription->start_date,
    //         'end_date'        => $subscription->end_date,
    //         'status' => 'active',
    //         'price' => $subscription->price,
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Subscription successful!',
    //         'redirect' => route('user.subscription.table') // the page to show subscribed table
    //     ]);
    // }



    public function subscribe(Request $request)
    {
        // 1. Check Authentication
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }

        // 2. Validate Plan
        $subscription = Subscription::find($request->subscription_id);
        if (!$subscription) {
            return response()->json(['success' => false, 'message' => 'Selected plan not found'], 404);
        }

        // 3. Configuration
        $apiKey = trim(env('ZIINA_API_KEY'));
        $ziinaUrl = env('ZIINA_BASE_URL', 'https://api-dev.ziina.com/api/v1/payment-intent');
        $isMock = env('ZIINA_MOCK', false); // Add this to .env for local testing

        try {
            // --- LOCAL TESTING BLOCK ---
            if ($isMock) {
                $ziinaData = [
                    'id' => 'mock_id_' . time(),
                    'redirect_url' => route('user.subscription.table') . '?mock_success=true'
                ];
            } else {
                // --- REAL API CALL ---
                $amountInFils = (int)round($subscription->price * 100);

                $response = Http::withToken($apiKey)
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ])
                    ->timeout(30)
                    ->post($ziinaUrl, [
                        'amount'      => $amountInFils,
                        'currency'    => 'AED',
                        'success_url' => route('user.subscription.table'),
                        'cancel_url'  => url()->previous(),
                        'metadata'    => [
                            'user_id' => Auth::id(),
                            'plan_id' => $subscription->id
                        ]
                    ]);

                if ($response->failed()) {
                    Log::error('Ziina API Error: ' . $response->body());
                    return response()->json([
                        'success' => false,
                        'message' => 'Ziina Error: ' . ($response->json()['message'] ?? 'Could not initialize payment')
                    ], 400);
                }

                $ziinaData = $response->json();
            }

            // 4. Store in Database (This runs in both Mock and Real mode)
            $userSub = UserSubscription::create([
                'user_id'         => Auth::id(),
                'subscription_id' => $subscription->id,
                'start_date'      => now(),
                'end_date'        => now()->addMonths(1), // Adjust logic as per your plan
                'status'          => 'pending',
                'price'           => $subscription->price,
                'ziina_id'        => $ziinaData['id'],
            ]);

            // 5. Return Success Response
            return response()->json([
                'success'  => true,
                'message'  => 'Redirecting to payment...',
                'redirect' => $ziinaData['redirect_url'],
                'data'     => $userSub // Returning the created DB record for verification
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Network Error: Could not reach Ziina API. Try setting ZIINA_MOCK=true in .env to test locally.'
            ], 502);
        } catch (\Exception $e) {
            Log::error('System Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'System Error: ' . $e->getMessage()
            ], 500);
        }
    }


    public function renew($id)
    {
        $subscription = UserSubscription::with('subscription')->findOrFail($id);

        if ($subscription->user_id !== auth()->id()) {
            abort(403);
        }

        $plan = $subscription->subscription;
        if (!$plan) {
            return back()->with('error', 'Subscription plan not found.');
        }

        $today = \Carbon\Carbon::today();

        if ($today->lte($subscription->end_date)) {
            // ACTIVE: extend current subscription
            $subscription->end_date = $subscription->end_date->copy()->addDays($plan->duration ?? 30);
            $subscription->status = 'active';
            $subscription->save();

            return redirect()
                ->route('user.subscription.table')
                ->with('success', "Subscription extended by {$plan->duration} days.");
        } else {
            // EXPIRED: create new UserSubscription
            $newStart = $today;
            $newEnd = $newStart->copy()->addDays($plan->duration ?? 30);

            UserSubscription::create([
                'user_id' => auth()->id(),
                'subscription_id' => $plan->id,
                'start_date' => $newStart->toDateString(),
                'end_date' => $newEnd->toDateString(),
                'status' => 'active',
                'price' => $plan->price,
            ]);

            // Create new general Subscription record
            Subscription::create([
                'user_id' => auth()->id(),
                'title' => $plan->title ?? 'Default Title',
                'description' => $plan->description ?? 'No description',
                'price' => $plan->price ?? 0,
                'duration' => $plan->duration ?? 30,
                'start_date' => $newStart->toDateString(),
                'end_date' => $newEnd->toDateString(),
                'is_active' => true,
                'created_by' => auth()->id(),
                'post_number' => $plan->post_number ?? 0,
            ]);

            return redirect()
                ->route('user.subscription.table')
                ->with('success', "Subscription renewed successfully for {$plan->duration} days.");
        }
    }


    // Show available plans
    public function upgrade()
    {

        $userSubscriptions = Subscription::where('end_date', '>', Carbon::today())->get();

        return view('pages.usersubscription.upgrade', compact('userSubscriptions'));
    }
}
