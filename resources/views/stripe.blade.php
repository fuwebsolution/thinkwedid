<!DOCTYPE html>
<html>
<head>
    <title>Stripe Checkout Test</title>
</head>
<body>
    @if(request()->has('success'))
        <h2 style="color:green">Payment Successful!</h2>
    @elseif(request()->has('canceled'))
        <h2 style="color:red">Payment Canceled!</h2>
    @endif

    <form action="{{ route('stripe.checkout') }}" method="POST">
        @csrf
        <button type="submit" style="padding:10px 20px;background:#6772e5;color:white;border:none;border-radius:5px;">
            Pay $10
        </button>
    </form>
</body>
</html>