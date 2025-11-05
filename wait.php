<!DOCTYPE html>
<html>
<head>
  <title>Stopwatch - 5 Minutes</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: rgba(0, 0, 0, 0.5); /* semi-transparent black background */
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .timer-container {
      background-color: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="timer-container">
    <h2>Please wait for 5 Minutes. Please do not press back.</h2>
    <p id="timer" class="display-4">05:00</p>
  </div>

  <script>
    let timeLeft = 300;

    function updateTimer() {
      const minutes = Math.floor(timeLeft / 60);
      let seconds = timeLeft % 60;

      if (seconds < 10) {
        seconds = `0${seconds}`;
      }

      document.getElementById('timer').textContent = `${minutes}:${seconds}`;

      if (timeLeft === 0) {
        clearInterval(timerInterval);
        window.location.href = 'makuta_paycall.php';
      }

      timeLeft--;
    }

    updateTimer();

    const timerInterval = setInterval(updateTimer, 1000);
  </script>
</body>
</html>
