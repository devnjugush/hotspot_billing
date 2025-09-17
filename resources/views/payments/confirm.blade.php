@extends('layouts.app')

@section('content')
<script src="{{ asset('js/mac-address.js') }}"></script>
<style>
  /* Page + Theme */
  body {
    background: linear-gradient(135deg, #007E33 0%, #00CC66 100%);
    color: #333;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .device-info {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    color: #0369a1;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    display: none;
  }

  .error-message {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
  }

  .payment-form {
    background: #fff;
    width: 100%;
    max-width: 540px;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    text-align: center;
    animation: fadeInUp 0.6s ease;
    border: 4px solid rgba(255,255,255,0.05);
  }

  /* Step Indicator */
  .steps {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 600;
  }

  .step {
    flex: 1;
    text-align: center;
    position: relative;
    color: #aaa;
  }

  .step.active {
    color: #007E33;
  }

  .step::after {
    content: '';
    position: absolute;
    top: 50%;
    right: -50%;
    width: 100%;
    height: 3px;
    background: rgba(0,0,0,0.06);
    z-index: -1;
  }

  .step:last-child::after {
    display: none;
  }

  .step.active::after {
    background: #00CC66;
  }

  .form-header h2 {
    color: #007E33;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 18px;
  }

  .selected-package {
    background: linear-gradient(180deg, #f5fff8 0%, #f2fff6 100%);
    padding: 18px;
    border-radius: 12px;
    margin-bottom: 18px;
    box-shadow: inset 0 2px 8px rgba(0,0,0,0.03);
    border: 1px solid rgba(0, 126, 51, 0.06);
  }

  .selected-package h3 {
    font-size: 20px;
    color: #007E33;
    margin-bottom: 6px;
  }

  .selected-package p {
    font-size: 18px;
    font-weight: 700;
    color: #E60000;
    margin: 0;
  }

  .confirmation-text {
    font-size: 15px;
    margin-bottom: 20px;
    color: #555;
  }

  .pay-btn {
    background: #007E33;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 50px;
    width: 100%;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.25s ease, transform 0.12s ease;
  }

  .pay-btn:hover {
    background: #005a25;
    transform: translateY(-2px);
  }

  .cancel-link {
    display: block;
    margin-top: 12px;
    font-size: 14px;
    color: #007E33;
    text-decoration: none;
    font-weight: 500;
  }

  .cancel-link:hover {
    text-decoration: underline;
  }

  /* Secure Notice */
  .secure-note {
    margin-top: 18px;
    font-size: 13px;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .secure-note i {
    color: #007E33;
    font-size: 16px;
  }

  /* Modal overlay (M-Pesa popup) */
  .modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(3, 20, 12, 0.75);
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .modal.open {
    display: flex;
    opacity: 1;
  }

  .form-group {
    margin-bottom: 1rem;
  }

  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
  }

  .form-group small {
    display: block;
    color: #666;
    margin-top: 0.25rem;
    font-size: 0.875rem;
  }

  .spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s linear infinite;
    margin-left: 0.5rem;
  }

  .modal-content {
    background: #fff;
    border-radius: 14px;
    padding: 22px;
    width: 100%;
    max-width: 420px;
    text-align: left;
    box-shadow: 0 10px 40px rgba(0,0,0,0.25);
    animation: fadeInUp 0.4s ease;
    border-top: 6px solid #007E33;
  }

  .modal-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
  }

  .modal-header h3 {
    margin: 0;
    color: #007E33;
    font-size: 20px;
  }

  .modal-body {
    margin-top: 12px;
  }

  .modal-body label {
    display:block;
    font-size: 13px;
    color: #444;
    margin-bottom: 6px;
    font-weight:600;
  }

  .modal-body input[type="text"] {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
    font-size: 15px;
    box-sizing: border-box;
  }

  .modal-actions {
    margin-top: 14px;
    display:flex;
    gap: 10px;
    justify-content: space-between;
    align-items: center;
  }

  .btn-primary {
    background: #007E33;
    color: #fff;
    border: none;
    padding: 11px 14px;
    border-radius: 10px;
    font-weight:700;
    cursor:pointer;
    width: 100%;
  }

  .btn-primary:disabled { opacity: 0.7; cursor: not-allowed; }

  .btn-outline {
    background: transparent;
    color: #007E33;
    border: 1px solid #007E33;
    padding: 10px 12px;
    border-radius: 10px;
    cursor:pointer;
    width: 100%;
    font-weight:700;
  }

  .close-modal {
    font-size: 13px;
    color: #666;
    text-align:center;
    display:block;
    margin-top:10px;
    cursor:pointer;
  }

  .helper {
    margin-top:10px;
    font-size:13px;
    color:#666;
  }

  .error {
    color: #d32f2f;
    font-size: 13px;
    margin-top: 8px;
  }

  /* Spinner */
  .spinner {
    display:inline-block;
    width:18px;
    height:18px;
    border:3px solid rgba(0,0,0,0.08);
    border-top-color:#007E33;
    border-radius:50%;
    animation: spin 0.9s linear infinite;
    vertical-align:middle;
    margin-right:8px;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }

  /* Success message */
  .result {
    margin-top: 12px;
    background: #f0fff3;
    border: 1px solid #b7f3c8;
    color: #076f36;
    padding: 10px 12px;
    border-radius: 8px;
    font-weight:600;
    font-size: 14px;
  }

  /* Animation */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive */
  @media (max-width: 480px) {
    .payment-form {
      padding: 18px;
      border-radius: 15px;
    }
    .form-header h2 {
      font-size: 22px;
    }
    .selected-package h3 {
      font-size: 18px;
    }
    .selected-package p {
      font-size: 16px;
    }
    .confirmation-text {
      font-size: 14px;
    }
    .pay-btn {
      font-size: 15px;
      padding: 12px;
    }
    .steps {
      font-size: 12px;
    }
  }
</style>

<div class="payment-form" role="region" aria-label="Confirm purchase">
  <!-- Step Progress -->
  <div class="steps">
    <div class="step">1. Select</div>
    <div class="step active">2. Confirm</div>
    <div class="step">3. Payment</div>
  </div>

  <div class="form-header">
    <h2>Confirm Purchase</h2>
  </div>
  
  <div class="device-info"></div>

  <div class="selected-package">
    <h3>{{ $package->name }}</h3>
    <p>KES {{ number_format($package->price_kes, 2) }}</p>
  </div>
  
  <p class="confirmation-text">
    You are about to buy <strong>{{ $package->name }}</strong> 
    for <strong>KES {{ number_format($package->price_kes, 2) }}</strong>.
  </p>
  
  <!-- Button opens modal -->
  <button type="button" class="pay-btn" id="openModal" aria-haspopup="dialog">
    Confirm & Pay with M-Pesa
  </button>

  <a href="{{ url('/') }}" class="cancel-link">Cancel & Go Back</a>

  <div class="secure-note">
    <i class="fas fa-lock"></i>
    <span>Your payment is secure & encrypted</span>
  </div>
</div>

<!-- M-Pesa Phone Number Popup / Modal -->
<div class="modal" id="mpesaModal" role="dialog" aria-modal="true" aria-labelledby="mpesaTitle">
  <div class="modal-content" role="document">
    <div class="modal-header">
      <h3 id="mpesaTitle">Enter M-Pesa Number</h3>
    </div>

    <div class="modal-body">
      <form id="mpesaForm" method="POST" action="{{ route('payments.confirm', $payment->id) }}">
        @csrf

        <!-- phone input (user visible) -->
        <label for="phoneInput">Phone number</label>
        <input id="phoneInput" name="phone_display" type="text" placeholder="e.g. 2547XXXXXXXX or 07XXXXXXXX" inputmode="numeric" autocomplete="tel" required>

        <!-- hidden normalized phone value posted to server -->
        <input id="phoneHidden" name="phone_number" type="hidden">
        
        <!-- hidden MAC address field -->
        <input type="hidden" id="mac_address" name="mac_address">

        <!-- optionally include amount or payment id hidden fields -->
        <input type="hidden" name="amount" value="{{ $package->price_kes }}">

        <div class="helper">We will send an STK push to your phone to complete payment.</div>
        <div id="mpesaError" class="error" style="display:none"></div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary">Send M-Pesa STK Push</button>
        </div>
      </form>

      <span class="close-modal" id="closeModal">Cancel</span>
    </div>
  </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
  // DOM elements
  const openModalBtn = document.getElementById('openModal');
  const mpesaModal = document.getElementById('mpesaModal');
  const closeModal = document.getElementById('closeModal');
  const closeX = document.getElementById('closeX');
  const phoneInput = document.getElementById('phoneInput');
  const phoneHidden = document.getElementById('phoneHidden');
  const mpesaForm = document.getElementById('mpesaForm');
  const mpesaError = document.getElementById('mpesaError');

  // open modal
  openModalBtn.addEventListener('click', () => {
    mpesaError.style.display = 'none';
    phoneInput.value = '';
    mpesaModal.classList.add('open');
    setTimeout(() => phoneInput.focus(), 120);
  });

  // close modal helper
  const closeModalFn = () => mpesaModal.classList.remove('open');
  closeModal.addEventListener('click', closeModalFn);

  // close when clicking outside content
  mpesaModal.addEventListener('click', (e) => {
    if (e.target === mpesaModal) closeModalFn();
  });

  // basic input sanitation: allow only digits and + sign initially
  phoneInput.addEventListener('input', (e) => {
    const before = e.target.value;
    // allow digits, spaces, +, and remove other characters
    const cleaned = before.replace(/[^0-9+]/g, '');
    if (cleaned !== before) e.target.value = cleaned;
  });

  // Normalize a variety of input formats to E.164-like "2547XXXXXXXX" (no +)
  function normalizePhone(raw) {
    if (!raw) return '';
    let digits = raw.replace(/\D/g, ''); // remove non-digits
    // Remove leading plus if present
    if (digits.startsWith('0')) {
      // 07XXXXXXXX -> 2547XXXXXXXX
      digits = '254' + digits.slice(1);
    } else if (digits.startsWith('7') && digits.length === 9) {
      // 7XXXXXXXX -> 2547XXXXXXXX
      digits = '254' + digits;
    } else if (digits.startsWith('254') ) {
      // already normalized-ish
      // keep as is
    } else if (digits.startsWith('2540')) {
      // accidental extra 0: 25407... -> remove zero after country code
      digits = '254' + digits.slice(4);
    }
    return digits;
  }

  // Validate normalized phone: must start with 254 and be 12 digits (Kenya)
  function isValidKenyaPhone(norm) {
    return /^254\d{9}$/.test(norm);
  }

  // Show error
  function showError(msg) {
    mpesaError.textContent = msg;
    mpesaError.style.display = 'block';
  }

  // Clear result & error
  function clearMessages() {
    mpesaError.style.display = 'none';
    resultBox.style.display = 'none';
    resultBox.innerHTML = '';
  }

  // Handle form submission
  mpesaForm.addEventListener('submit', (e) => {
    clearMessages();
    const raw = phoneInput.value.trim();
    const norm = normalizePhone(raw);

    if (!isValidKenyaPhone(norm)) {
      e.preventDefault();
      showError('Please enter a valid Kenyan phone number before continuing.');
      return false;
    }

    // set normalized value to hidden input so server receives standard format
    phoneHidden.value = norm;

    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span>Sending STK Push...';
    phoneInput.disabled = true;
    
    return true; // allow form submit
  });

  // Accessibility: close modal via Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mpesaModal.classList.contains('open')) {
      closeModalFn();
    }
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const openModalBtn = document.getElementById('openModal');
    const mpesaModal = document.getElementById('mpesaModal');
    const closeModal = document.getElementById('closeModal');
    const phoneInput = document.getElementById('phoneInput');
    const phoneHidden = document.getElementById('phoneHidden');
    const mpesaForm = document.getElementById('mpesaForm');
    const mpesaError = document.getElementById('mpesaError');
    const submitBtn = mpesaForm.querySelector('button[type="submit"]');
    const submitBtnText = submitBtn.querySelector('.btn-text');
    const submitBtnSpinner = submitBtn.querySelector('.spinner');

    // Function to normalize phone number
    function normalizePhone(phone) {
        phone = phone.replace(/\D/g, '');
        if (phone.startsWith('0')) {
            phone = '254' + phone.slice(1);
        } else if (phone.startsWith('7')) {
            phone = '254' + phone;
        }
        return phone;
    }

    // Function to validate phone number
    function validatePhone(phone) {
        const normalized = normalizePhone(phone);
        return /^254[7][0-9]{8}$/.test(normalized);
    }

    // Open modal
    openModalBtn.addEventListener('click', () => {
        mpesaModal.classList.add('open');
        phoneInput.focus();
    });

    // Close modal
    closeModal.addEventListener('click', () => {
        mpesaModal.classList.remove('open');
    });

    // Close modal on outside click
    mpesaModal.addEventListener('click', (e) => {
        if (e.target === mpesaModal) {
            mpesaModal.classList.remove('open');
        }
    });

    // Form validation
    mpesaForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const phone = phoneInput.value.trim();
        if (!validatePhone(phone)) {
            mpesaError.textContent = 'Please enter a valid Kenyan phone number (e.g. 0712345678)';
            mpesaError.style.display = 'block';
            return;
        }

        // Hide error if any
        mpesaError.style.display = 'none';

        // Set normalized phone number
        phoneHidden.value = normalizePhone(phone);

        // Show loading state
        submitBtn.disabled = true;
        submitBtnText.style.display = 'none';
        submitBtnSpinner.style.display = 'inline-block';

        // Submit the form
        this.submit();
    });

    // Initialize MAC address
    async function initializeMacAddress() {
        try {
            const macAddress = await getClientMacAddress();
            const macAddressInput = document.getElementById('mac_address');
            const deviceInfo = document.querySelector('.device-info');

            if (macAddress) {
                macAddressInput.value = macAddress;
                deviceInfo.textContent = 'Device identified: ' + macAddress;
                deviceInfo.style.display = 'block';
                openModalBtn.disabled = false;
            } else {
                deviceInfo.textContent = 'Could not identify your device. Please ensure you are connected to the hotspot network.';
                deviceInfo.classList.add('error-message');
                deviceInfo.style.display = 'block';
                openModalBtn.disabled = true;
            }
        } catch (error) {
            console.error('Error getting MAC address:', error);
            const deviceInfo = document.querySelector('.device-info');
            deviceInfo.textContent = 'An error occurred while identifying your device.';
            deviceInfo.classList.add('error-message');
            deviceInfo.style.display = 'block';
            openModalBtn.disabled = true;
        }
    }

    // Initialize MAC address on load
    initializeMacAddress();
});
</script>
@endsection
