<?php

  
  
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>OTP Generator</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .otp-container {
      background: #fff;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 300px;
      text-align: center;
    }

    .otp-container h2 {
      margin-bottom: 1rem;
      color: #333;
    }

    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 0.8rem;
      margin: 0.5rem 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      width: 100%;
      padding: 0.8rem;
      margin-top: 1rem;
      background-color: #007bff;
      border: none;
      color: white;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
    }

    button:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }

    .timer {
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #555;
    }
  </style>
</head>
<body>

  <div class="otp-container">
    <h2>OTP Generator</h2>
    <input type="text" id="userInput" placeholder="Enter Email or Phone" />
    <button id="sendBtn">Send OTP</button>
    
    <div id="otpSection" style="display:none;">
      <input type="number" id="otpInput" placeholder="Enter OTP" maxlength="6" />
      <button id="verifyBtn">Verify OTP</button>
      <div class="timer" id="timer">Resend OTP in 30s</div>
    </div>
  </div>

  <script>
    const sendBtn = document.getElementById("sendBtn");
    const otpSection = document.getElementById("otpSection");
    const timer = document.getElementById("timer");

    let countdown;

    sendBtn.addEventListener("click", () => {
      otpSection.style.display = "block";
      sendBtn.disabled = true;
      startTimer(30);
    });

    function startTimer(duration) {
      let time = duration;
      timer.textContent = `Resend OTP in ${time}s`;

      countdown = setInterval(() => {
        time--;
        timer.textContent = `Resend OTP in ${time}s`;
        if (time <= 0) {
          clearInterval(countdown);
          timer.textContent = "You can resend OTP now.";
          sendBtn.disabled = false;
        }
      }, 1000);
    }
  </script>
</body>
</html>
