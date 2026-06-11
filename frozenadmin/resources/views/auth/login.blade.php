<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Responsive Login</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Fira+Sans&display=swap" rel="stylesheet">

  <style>
    body {
      background-image: url('/images/gallery/bg6.jpeg');
      background-size: cover;
      background-position: center;
      font-family: 'Fira Sans', sans-serif;
      min-height: 100vh;
      margin: 0;
    }

    .form-wrapper {
      background-color: rgba(70, 67, 67, 0.8);
      border-radius: 15px;
      padding: 30px;
      max-width: 400px;
      width: 100%;
      color: #fff;
    }

    .form-title {
      font-size: 1.7em;
      text-align: center;
      margin-bottom: 25px;
    }

    .form-holder input {
      border: none;
      border-bottom: 1px solid #ccc;
      border-radius: 0;
      margin-bottom: 20px;
      padding: 10px;
      width: 100%;
      font-size: 14px;
      background: transparent;
      color: #fff;
    }

    .form-holder input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .submit-btn {
      background-color: #6B92A4;
      border: none;
      width: 100%;
      padding: 12px;
      color: #fff;
      border-radius: 10px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .submit-btn:hover {
      background-color: #4e6e84;
    }

    .forgot-link {
      text-align: center;
      margin-top: 15px;
    }

    .forgot-link a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      font-size: 14px;
    }

    .forgot-link a:hover {
      color: #fff;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="form-wrapper">
      <h2 class="form-title">Log In</h2>
      
      <form method="POST" action="{{url('login')}}">
        @csrf
        <div class="form-holder">
          <input type="email" class="form-control bg-transparent text-white" placeholder="Email" name="email" required>
          <input type="password" class="form-control bg-transparent text-white" placeholder="Password" name="password" required>
        </div>
        <button type="submit" class="submit-btn mt-3">Log In</button>
      </form>

      <!-- Forgot Password Link -->
      <div class="forgot-link">
        <a href="{{ route('admin.password.request') }}">Forgot Password?</a>
      </div>
    </div>
  </div>
</body>
</html>