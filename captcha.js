let captchaCode = '';

    function generateCaptcha() {
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      captchaCode = '';
      for (let i = 0; i < 5; i++) {
        captchaCode += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      document.getElementById('captcha').textContent = captchaCode;
      document.getElementById('captcha-input').value = '';
      document.getElementById('captcha-error').textContent = '';
    }

    function validateCaptcha() {
      const userInput = document.getElementById('captcha-input').value.trim();
      if (userInput !== captchaCode) {
        document.getElementById('captcha-error').textContent = "Captcha doesn't match!";
        generateCaptcha(); // Refresh captcha
        return false; // Block form submission
      }
      return true; // Allow form submission
    }
  