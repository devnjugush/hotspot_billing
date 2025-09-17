<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pay To Connect - WiFi Packages</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background: #f8fdf9;
      min-height: 100vh;
      display: flex; flex-direction: column;
    }

    /* Navbar */
    nav {
      background: #007E33;
      padding: 15px 20px;
      display: flex; justify-content: center; align-items: center;
      color: #fff;
    }
    nav .logo {
      display: flex; align-items: center; gap: 10px;
      font-size: 20px; font-weight: 600;
      text-align: center;
    }
    nav .logo i { font-size: 22px; }

    /* Hero */
    .hero {
      text-align: center;
      padding: 60px 20px;
      background: linear-gradient(135deg, #007E33 0%, #00CC66 100%);
      color: #fff;
      border-bottom-left-radius: 40px;
      border-bottom-right-radius: 40px;
      margin-bottom: 40px;
    }
    .hero h1 { font-size: 40px; font-weight: 700; margin-bottom: 15px; }
    .hero p { font-size: 18px; color: #eaffea; }

    /* Packages */
    .packages-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      padding: 20px;
      max-width: 1200px;
      margin: auto;
    }
    .package-card {
      background: #fff;
      border-radius: 18px;
      padding: 25px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
    }
    .package-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.18);
    }
    .badge {
      position: absolute; top: 15px; right: 15px;
      background: #E60000; color: #fff;
      font-size: 12px; padding: 5px 12px;
      border-radius: 20px; font-weight: 600;
    }
    .package-card h3 {
      font-size: 22px; font-weight: 600; color: #007E33; margin-bottom: 10px;
    }
    .price {
      font-size: 28px; font-weight: 700; color: #E60000; margin-bottom: 15px;
    }
    .details-list {
      list-style: none; margin-bottom: 20px;
      color: #555; font-size: 15px;
    }
    .details-list li {
      margin-bottom: 10px;
      display: flex; align-items: center; gap: 8px;
    }
    .details-list i { color: #007E33; }
    .select-btn {
      background: #007E33; color: white;
      border: none; padding: 12px 25px;
      border-radius: 50px; font-size: 16px; font-weight: 600;
      cursor: pointer; text-decoration: none; text-align: center;
      display: inline-block;
      transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }
    .select-btn:hover {
      background: #005a25;
      transform: scale(1.05);
      box-shadow: 0 4px 15px rgba(230,0,0,0.4);
    }

    /* Why Choose Us */
    .features {
      max-width: 1200px; margin: 60px auto; padding: 20px;
      text-align: center;
    }
    .features h2 {
      font-size: 28px; color: #007E33; margin-bottom: 30px;
    }
    .feature-grid {
      display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
      gap: 25px;
    }
    .feature {
      background: #fff; padding: 20px; border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .feature i {
      font-size: 28px; color: #007E33; margin-bottom: 12px;
    }
    .feature h3 { font-size: 18px; margin-bottom: 8px; }
    .feature p { font-size: 14px; color: #555; }

    /* Footer */
    footer {
      background: #007E33;
      color: #fff;
      padding: 25px;
      margin-top: auto;
    }
    footer .footer-grid {
      display: grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
      gap: 20px; margin-bottom: 15px;
    }
    footer h4 { margin-bottom: 10px; font-size: 16px; }
    footer ul { list-style: none; }
    footer ul li { margin-bottom: 6px; }
    footer ul li a { color: #eaffea; text-decoration: none; font-size: 14px; }
    footer p { text-align: center; font-size: 13px; margin-top: 15px; }

    /* Responsive Tweaks */
    @media (max-width: 992px) {
      .hero h1 { font-size: 34px; }
      .hero p { font-size: 16px; }
    }
    @media (max-width: 768px) {
      nav .logo { font-size: 18px; }
      .hero { padding: 50px 15px; }
      .hero h1 { font-size: 28px; }
      .hero p { font-size: 15px; }
      .package-card { padding: 20px; }
      .price { font-size: 24px; }
      .features h2 { font-size: 24px; }
    }
    @media (max-width: 480px) {
      nav .logo { font-size: 16px; }
      .hero { padding: 40px 10px; }
      .hero h1 { font-size: 24px; }
      .hero p { font-size: 14px; }
      .select-btn { width: 100%; padding: 14px; font-size: 15px; }
      .feature h3 { font-size: 16px; }
      .feature p { font-size: 13px; }
    }
  </style>
</head>
<body>
  <!-- Nav -->
  <nav>
    <div class="logo">
      <i class="fas fa-wifi"></i> Pay To Connect
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <h1>Pay To Connect</h1>
    <p>Affordable, reliable, and blazing fast internet packages at your fingertips.</p>
  </section>

  <!-- Packages -->
  <div class="packages-container">
    @foreach($packages as $package)
      <div class="package-card">
        @if($loop->first)
          <div class="badge">Most Popular</div>
        @endif
        <h3>{{ $package->name }}</h3>
        <div class="price">KES {{ $package->price_kes }}</div>
        <ul class="details-list">
          <li><i class="fas fa-clock"></i> <strong>{{ $package->duration_minutes }} mins</strong></li>
          @if($package->data_limit_mb)
            <li><i class="fas fa-database"></i> <strong>{{ $package->data_limit_mb }} MB</strong></li>
          @else
            <li><i class="fas fa-infinity"></i> <strong>Unlimited</strong></li>
          @endif
          <li><i class="fas fa-info-circle"></i> {{ $package->description }}</li>
        </ul>
        <a href="{{ route('payments.create', $package->id) }}" class="select-btn">Buy Now</a>
      </div>
    @endforeach
  </div>

  <!-- Why Choose Us -->
  <section class="features">
    <h2>Why Choose Pay To Connect?</h2>
    <div class="feature-grid">
      <div class="feature">
        <i class="fas fa-tachometer-alt"></i>
        <h3>High Speed</h3>
        <p>Enjoy blazing fast browsing, streaming, and downloads anytime.</p>
      </div>
      <div class="feature">
        <i class="fas fa-lock"></i>
        <h3>Secure Connection</h3>
        <p>Top-level encryption keeps your data safe and protected.</p>
      </div>
      <div class="feature">
        <i class="fas fa-headset"></i>
        <h3>24/7 Support</h3>
        <p>Our support team is always available to assist you instantly.</p>
      </div>
      <div class="feature">
        <i class="fas fa-wifi"></i>
        <h3>Reliable Coverage</h3>
        <p>Stay connected wherever you are with strong WiFi signals.</p>
      </div>
    </div>
  </section>

</body>
</html>
