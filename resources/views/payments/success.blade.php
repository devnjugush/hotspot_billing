@extends('layouts.app')

@section('content')
<style>
  body {
    background: linear-gradient(135deg, #007E33 0%, #00CC66 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 15px;
    color: #333;
    position: relative;
    overflow: hidden;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .success-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    padding: 25px 20px;
    max-width: 420px;
    width: 100%;
    animation: fadeInUp 0.6s ease;
    position: relative;
    z-index: 2;
  }

  .success-icon {
    font-size: 70px;
    color: #007E33;
    margin-bottom: 15px;
    animation: scaleIn 0.6s ease;
  }

  h2 {
    color: #007E33;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 8px;
  }

  p {
    font-size: 14px;
    margin-bottom: 12px;
    color: #555;
  }

  .details-list {
    text-align: left;
    background: #f5fdf8;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
    font-size: 13px;
    box-shadow: inset 0 1px 5px rgba(0,0,0,0.05);
  }

  .details-list p {
    margin-bottom: 6px;
  }

  .badge {
    padding: 3px 8px;
    border-radius: 6px;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
  }

  .badge.bg-success {
    background-color: #28a745;
  }

  .cta-btn {
    background: #007E33;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.3s ease, transform 0.2s ease;
    display: inline-block;
    margin-top: 10px;
  }

  .cta-btn:hover {
    background: #005a25;
    transform: scale(1.04);
  }

  .secure-note {
    margin-top: 12px;
    font-size: 12px;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }

  .secure-note i {
    color: #007E33;
    font-size: 14px;
  }

  /* Confetti */
  .confetti {
    position: absolute;
    top: -10px;
    width: 8px;
    height: 16px;
    background-color: #fff;
    opacity: 0.7;
    animation: fall 3s linear infinite;
    z-index: 1;
  }

  @keyframes fall {
    0% { transform: translateY(0) rotate(0deg); }
    100% { transform: translateY(100vh) rotate(360deg); }
  }

  /* Animations */
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes scaleIn {
    from { transform: scale(0.6); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
  }

  /* Responsive */
  @media (max-width: 480px) {
    .success-card {
      padding: 20px 15px;
      border-radius: 12px;
    }
    .success-icon {
      font-size: 60px;
    }
    h2 {
      font-size: 20px;
    }
    p {
      font-size: 13px;
    }
    .details-list {
      font-size: 12px;
      padding: 12px;
    }
    .cta-btn {
      font-size: 13px;
      padding: 10px 20px;
    }
  }
</style>

<div class="success-card">
  <div class="success-icon">
    <i class="fas fa-check-circle"></i>
  </div>
  <h2>Payment Successful 🎉</h2>
  <p>Your payment has been processed successfully. You’re now connected!</p>

  <div class="details-list">
    <p>📦 Package: <strong>{{ $payment->package->name }}</strong></p>
    <p>💵 Amount: <strong>KES {{ number_format($payment->amount, 2) }}</strong></p>
    <p>✅ Status: <span class="badge bg-success">{{ ucfirst($payment->status) }}</span></p>
    <p>🔑 Transaction ID: <strong>{{ $payment->transaction_id }}</strong></p>
  </div>

  <a href="{{ url('/') }}" class="cta-btn">Back to Packages</a>

  <div class="secure-note">
    <i class="fas fa-lock"></i>
    <span>All transactions are secured & encrypted</span>
  </div>
</div>

<!-- Confetti -->
<script>
  for (let i = 0; i < 25; i++) {
    let confetti = document.createElement("div");
    confetti.classList.add("confetti");
    document.body.appendChild(confetti);
    confetti.style.left = Math.random() * 100 + "vw";
    confetti.style.backgroundColor =
      ["#007E33", "#00CC66", "#FFD700", "#FF5733", "#3498db"][Math.floor(Math.random() * 5)];
    confetti.style.animationDuration = (Math.random() * 3 + 2) + "s";
    confetti.style.opacity = Math.random();
    confetti.style.transform = "rotate(" + (Math.random() * 360) + "deg)";
  }
</script>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
