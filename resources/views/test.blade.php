<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hello</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #4f46e5, #06b6d4);
      font-family: Arial, sans-serif;
      color: white;
      animation: fadeIn 1s ease-in-out;
    }

    h1 {
      font-size: 60px;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
      margin-bottom: 10px;
    }

    p {
      font-size: 1.5rem;
    }

    .highlight {
      font-weight: bold;
      color: #ffeb3b;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <h1>Bravo 🎉</h1>
  <p>Vous êtes un <span class="highlight">spécialiste Laravel</span> !</p>
</body>
</html>
