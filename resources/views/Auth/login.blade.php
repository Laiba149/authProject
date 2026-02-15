<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="form.css">
</head>
<body style="background-color: rgba(197, 101, 101, 0.8)">
    
  <div class="mainbox" style="border: 3px solid rgb(158, 26, 26); text-align: center; font-size: x-large;  border-radius: 20px; width: 600px; margin:100px 0 0 350px ; padding-bottom: 10px; justify-content: center; background-color: white; font-style: italic;">
    <h2 style="color: red; text-align: center; text-transform: uppercase;">login </h2>
   <form >
    @csrf
    <label for="name">Username</label>
    <input type="text" placeholder="Enter your Username" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px;  text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
   <br><br>
   <label for="">Email</label>
    <input type="email" placeholder="Enter your email" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px;  text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
    <br><br>
    <label for="">Password</label>
    <input type="password" placeholder="Enter your password" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px;  text-align: center;  border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
   
   <br><br>
   
<button type="submit" style="font-size: large; background-color: red; border-radius: 3px; border: none; width: 100px; padding: 8px; color: white;">login</button>
   <p>don't have an account?</p><a href="{{ route('signin') }}"> Sign in now</a>
   </form>
   </div>
</body>
</html>