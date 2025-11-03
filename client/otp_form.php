<?php
echo <<<HTML
<style>
    @import url('https://fonts.cdnfonts.com/css/satoshi');

* {
    font-family: 'Satoshi', sans-serif;
}

.no-spinner::-webkit-inner-spin-button,
.no-spinner::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.no-spinner {
    -moz-appearance: textfield;
}

</style>

<div style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f4f6f8;">
  <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; max-width: 90%;">
    <div style="text-align: center;">
      <img src="../img/logo.svg" alt="JobSeek Logo" style="height: 40px; margin-bottom: 20px;">
      <h2 style="margin-bottom: 10px;">Verify Your Email</h2>
      <p style="color: #555;">An OTP has been sent to <strong>{$_SESSION['email']}</strong></p>
    </div>
HTML;

if (isset($_SESSION['verify']) && $_SESSION['verify'] === false && !isset($_POST['resend_otp'])) {
  echo '<div style="color: red; font-weight: 500; text-align: center; margin-bottom: 10px;">❌ OTP verification failed. Try again.</div>';
}

if (isset($_SESSION['verify']) && $_SESSION['verify'] === true) {
  echo '<div style="color: green; font-weight: 500; text-align: center; margin-bottom: 10px;">✅ OTP verified successfully!</div>';
}

if (isset($_POST['resend_otp'])) {
  echo '<div style="color: blue; font-weight: 500; text-align: center; margin-bottom: 10px;">OTP resent successfully.</div>';
}

echo <<<HTML
    <form action="verify_otp.php" method="post" style="margin-top: 20px;">
      <input type="number" name="enterotp" class="no-spinner" placeholder="Enter OTP" required
             style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
      <button type="submit" name="otp_verify" 
              style="width: 100%; padding: 12px; background-color: #0b5ed7; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer;">
        Verify OTP
      </button>
    </form>

    <form action="./register_server.php" method="post" style="margin-top: 10px;">
      <button type="submit" name="resend_otp"
              style="width: 100%; padding: 12px; background-color: #f0f0f0; color: #333; border: none; border-radius: 6px; font-size: 15px; cursor: pointer;">
        Resend OTP
      </button>
    </form>
  </div>
</div>
HTML;
