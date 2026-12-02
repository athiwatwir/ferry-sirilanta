@php
    $referral = session('referral', []);
    $name = $referral['name'] ?? null;
@endphp

@if (! empty($name))
@once
<style>
    @keyframes referral-float-in {
        0% {
            opacity: 0;
            transform: translateY(18px) scale(0.96);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes referral-pulse {
        0%,
        100% {
            box-shadow:
                0 12px 28px rgba(241, 100, 36, 0.28),
                0 0 0 0 rgba(241, 100, 36, 0.35);
        }
        50% {
            box-shadow:
                0 14px 32px rgba(241, 100, 36, 0.34),
                0 0 0 8px rgba(241, 100, 36, 0);
        }
    }

    @keyframes referral-dot {
        0%,
        100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(0.75);
            opacity: 0.65;
        }
    }

    .referral-float {
        position: fixed;
        right: 1rem;
        bottom: 1rem;
        z-index: 1080;
        width: min(300px, calc(100vw - 2rem));
        color: #fff;
        background: linear-gradient(135deg, #F16424 0%, #ff8a3d 55%, #ffb347 100%);
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 1rem;
        box-shadow: 0 12px 28px rgba(241, 100, 36, 0.28);
        padding: 0.85rem 0.95rem 0.9rem;
        line-height: 1.25;
        animation:
            referral-float-in 0.45s ease-out both,
            referral-pulse 2.4s ease-in-out 0.6s infinite;
    }

    .referral-float__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .referral-float__copy {
        min-width: 0;
        flex: 1 1 auto;
    }

    .referral-float__label {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.68rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.2rem;
    }

    .referral-float__dot {
        width: 0.45rem;
        height: 0.45rem;
        border-radius: 999px;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.25);
        animation: referral-dot 1.4s ease-in-out infinite;
    }

    .referral-float__name {
        display: block;
        font-size: 1rem;
        font-weight: 800;
        color: #fff;
        word-break: break-word;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
    }

    .referral-float__cancel {
        flex: 0 0 auto;
        border: 1px solid rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        padding: 0.35rem 0.7rem;
        line-height: 1;
        transition: background 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
    }

    .referral-float__cancel:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: #fff;
        color: #fff;
        transform: translateY(-1px);
    }

    .referral-float__hint {
        display: block;
        margin-top: 0.55rem;
        font-size: 0.72rem;
        color: rgba(255, 255, 255, 0.88);
    }

    @media (max-width: 576px) {
        .referral-float {
            right: 0.75rem;
            bottom: 0.75rem;
            padding: 0.75rem 0.8rem 0.8rem;
        }

        .referral-float__name {
            font-size: 0.95rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .referral-float,
        .referral-float__dot {
            animation: none;
        }
    }
</style>
@endonce

<div class="referral-float" role="status" aria-live="polite">
    <div class="referral-float__top">
        <div class="referral-float__copy">
            <span class="referral-float__label">
                <span class="referral-float__dot" aria-hidden="true"></span>
                Booking with
            </span>
            <span class="referral-float__name">{{ $name }}</span>
        </div>
        <form method="POST" action="{{ route('referral.clear') }}" class="m-0">
            @csrf
            <button type="submit" class="referral-float__cancel" title="Cancel referral and book normally">
                Cancel
            </button>
        </form>
    </div>
    <span class="referral-float__hint">Tap Cancel to book without this partner</span>
</div>
@endif
