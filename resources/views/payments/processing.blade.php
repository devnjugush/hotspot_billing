@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #007E33 0%, #00CC66 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .processing-container {
        background: #fff;
        padding: 2rem;
        border-radius: 1rem;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        text-align: center;
        max-width: 500px;
        width: 100%;
        position: relative;
    }

    .spinner {
        width: 40px;
        height: 40px;
        margin: 1rem auto;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #007E33;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .status-text {
        margin-top: 1rem;
        color: #666;
    }

    .phone-number {
        font-weight: bold;
        color: #007E33;
    }

    .timer {
        font-size: 0.9rem;
        color: #666;
        margin-top: 1rem;
    }

    .error-message {
        color: #dc3545;
        margin-top: 1rem;
        display: none;
    }
</style>

<div class="processing-container">
    <h2>Payment Processing</h2>
    <div class="spinner"></div>
    <p class="status-text">
        Please check your phone <span class="phone-number">{{ substr_replace($payment->phone_number, '*****', 4, 5) }}</span>
        <br>and enter your M-Pesa PIN to complete the payment
    </p>
    <p class="timer">Time remaining: <span id="countdown">2:00</span></p>
    <p class="error-message" id="error-message">
        There seems to be a delay in confirming your payment. 
        You will be redirected to check your payment status manually.
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let timeLeft = 120; // 2 minutes in seconds
    const countdownEl = document.getElementById('countdown');
    const errorEl = document.getElementById('error-message');
    const paymentId = "{{ $payment->id }}";
    const confirmUrl = "{{ route('payments.confirm', $payment->id) }}";

    function updateTimer() {
        if (!countdownEl) return;
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        countdownEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        if (timeLeft > 0) {
            timeLeft--;
        }
    }

    const checkStatus = async () => {
        try {
            console.log(`Checking status for payment ID: ${paymentId}`);
            const response = await fetch(`/payments/${paymentId}/status`);

            if (!response.ok) {
                throw new Error(`Network response was not ok, status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('Received status response:', data);
            
            if (data && data.redirect) {
                console.log('Redirecting to:', data.redirect);
                window.location.href = data.redirect;
                clearInterval(statusInterval); // Stop polling
                clearInterval(timerInterval); // Stop timer
            } else {
                console.log('Payment status is still:', data.status);
            }
        } catch (error) {
            console.error('Error checking payment status:', error);
            if(errorEl) errorEl.style.display = 'block';
            clearInterval(statusInterval); // Stop polling on error
        }
    };

    // Immediately check status on page load
    checkStatus();

    // Then check every 5 seconds
    const statusInterval = setInterval(checkStatus, 5000);
    const timerInterval = setInterval(updateTimer, 1000);

    // Stop checking after 2 minutes
    setTimeout(() => {
        clearInterval(statusInterval);
        clearInterval(timerInterval);
        if (errorEl) errorEl.style.display = 'block';
        
        // Redirect to confirmation page after a delay
        setTimeout(() => {
            window.location.href = confirmUrl;
        }, 3000);
    }, 120000);
});
</script>
@endsection
