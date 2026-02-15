<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>
<body style="background-color: rgba(197, 101, 101, 0.8)">
  <div style="border: 3px solid rgb(158, 26, 26); text-align: center; font-size: x-large;  border-radius: 20px; width: 600px; margin:100px 0 0 350px ; padding-bottom: 10px; justify-content: center; background-color: white; font-style: italic;">
  <h2 style="color: red; text-align: center; text-transform: uppercase;">signin</h2>
    <form action="{{ route('store') }}" method="POST">
       @csrf
        <label for="">First name</label>
        <input type="text" placeholder="First name" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px;text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
       <br><br>
        <label for="">Second Name</label>
        <input type="text" placeholder="Second name" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px; text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
       <br><br>
        <label for="">Email</label>
        <input type="email" placeholder="Enter your email" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px; text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
       <br><br>
        <label for="">Password</label>
        <input type="password" placeholder="Enter your password" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px; text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
       <br><br>
        <label for="">Confirm password</label>
        <input type="password" placeholder="Confirm password" required style="margin: 10px 0 5px; font-weight: 100; text-size-adjust: 2px; text-align: center; border: 2px solid #962828; border-radius: 5px; display: inline-block; width: 300px; padding: 10px; box-sizing: border-box;">
    
    <br><br>
    <button class="a" type="submit" style="font-size: large; background-color: red; border-radius: 3px; border: none; width: 100px; padding: 8px; color: white;">signup</button>
   <br> 
   <p>Already have an account?<a href="{{ route('login') }}"> login now</a></p>
   </form>
  </div>
</body>
</html>