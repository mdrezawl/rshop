@extends('layouts.seller')

@section('title', 'Subscription Plans')

@push('styles')
    <style>
        .pricing-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .pricing-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .pricing-header p {
            color: #6b7280;
            font-size: 1.125rem;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .pricing-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.08);
            border-color: #667eea;
        }

        .plan-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .plan-price {
            font-size: 3rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .plan-period {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }

        .plan-description {
            margin: 1.5rem 0;
            color: #4b5563;
            line-height: 1.6;
        }

        .features-list {
            margin: 0 0 2rem 0;
            padding: 0;
            list-style: none;
            flex: 1;
        }

        .features-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
            color: #4b5563;
        }

        .features-list li svg {
            width: 20px;
            height: 20px;
            margin-right: 0.75rem;
            color: #10b981;
            flex-shrink: 0;
            margin-top: 0.2rem;
        }

        .btn-subscribe {
            display: block;
            width: 100%;
            padding: 1rem 2rem;
            background: #1f2937;
            color: white;
            border-radius: 12px;
            font-weight: 600;
            text-align: center;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-subscribe:hover {
            background: #374151;
            transform: translateY(-2px);
        }

        .popular-badge {
            position: absolute;
            top: -12px;
            right: 24px;
            background-color: #667eea;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(102, 126, 234, 0.4);
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-main">
        <div class="pricing-header">
            <h2>Choose Your Plan</h2>
            <p>Select the subscription plan that best fits your business needs.</p>
        </div>

        @if(session('warning'))
            <div class="alert alert-warning text-center mb-5" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
            </div>
        @endif

        <div class="pricing-grid">
            @foreach($plans as $plan)
                <div class="pricing-card">
                    @if($loop->iteration === 2 && !$plan->new_sellers_only)
                        <!-- Only show popular if not a restricted starter plan -->
                        <div class="popular-badge">Most Popular</div>
                    @endif
                    @if($plan->new_sellers_only)
                        <div class="popular-badge"
                            style="background-color: #10b981; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.4);">New Sellers Only</div>
                    @elseif($plan->one_time_use)
                        <div class="popular-badge"
                            style="background-color: #f59e0b; box-shadow: 0 4px 6px rgba(245, 158, 11, 0.4);">One Time Offer</div>
                    @endif

                    <div class="plan-name">{{ $plan->name }}</div>
                    <div class="plan-price">
                        ${{ number_format($plan->price, 2) }}
                        <span class="plan-period">/ 
                            @switch($plan->billing_cycle)
                                @case('monthly') 1 Month @break
                                @case('quarterly') 3 Months @break
                                @case('semi_annual') 6 Months @break
                                @case('annual') 1 Year @break
                                @default {{ ucfirst($plan->billing_cycle) }}
                            @endswitch
                        </span>
                    </div>

                    <p class="plan-description">
                        {{ $plan->description ?? 'Unlock powerful features to grow your business.' }}
                    </p>

                    <ul class="features-list">
                        @if(is_array($plan->features))
                            @foreach($plan->features as $feature)
                                <li>
                                    <svg fill="none" class="w-6 h-6" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        @endif
                    </ul>

                    <form action="{{ route('seller.subscription.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <button type="submit" class="btn-subscribe">
                            Choose {{ $plan->name }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection