<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

 <style>   


.form-structor {
  background-color: rgba(70, 67, 67, 0.8);
  border-radius: 15px;
  padding: 30px;
  color: #fff;
}

	.form-structor::after {
    content: '';
    position: absolute;
    top: 0; right: 0; bottom: 0; left: 0;
    background-color: rgba(0, 0, 0, 0.5); 
    background-blend-mode: darken;       
    background-repeat: no-repeat;
    background-position: left bottom;
    background-size: 500px;
    opacity: 1;                          
    z-index: -1;
}

</style>
</head>
<body style="background-image: url('/images/gallery/bg5.jpg'); background-size: cover; background-position: center; min-height: 100vh;">
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="form-structor w-100" style="max-width: 400px;">
      <div class="signup">
        <h2 class="form-title text-white text-center mb-4" id="signup">Sign up</h2>
        <form method="POST" action="{{url('register')}}">
            @csrf
        <div class="form-holder">
          <input type="text" class="input form-control mb-2" placeholder="Name" name="name" />
          <input type="text" class="input form-control mb-2" placeholder="Contact" name="number"/>
          <input type="email" class="input form-control mb-2" placeholder="Email" name="email"/>
          <input type="password" class="input form-control mb-3" placeholder="Password" name="password"/>
        </div>
        <button class="submit-btn btn btn-dark w-100">Sign up</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>