<a href="{{ route('dashboard') }}" class="brest-home-button" aria-label="Go to Dashboard">
    <span class="brest-home-icon">⌂</span>
    <span>Home</span>
</a>

<style>
    .brest-home-button {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 99999;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 13px 21px;
        background: #166534;
        color: #ffffff !important;
        border-radius: 50px;
        text-decoration: none !important;
        font-family: Arial, sans-serif;
        font-size: 15px;
        font-weight: 700;
        box-shadow: 0 5px 18px rgba(0,0,0,0.25);
        transition: 0.2s ease;
    }

    .brest-home-button:hover {
        background: #14532d;
        transform: translateY(-3px);
    }

    .brest-home-icon {
        font-size: 23px;
        line-height: 1;
    }

    @media (max-width: 600px) {
        .brest-home-button {
            right: 15px;
            bottom: 15px;
            padding: 11px 17px;
        }
    }

    @media print {
        .brest-home-button {
            display: none !important;
        }
    }
</style>
