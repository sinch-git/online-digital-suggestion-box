<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup Form</title>
</head>
<body>
  <form acttion="dbconnect.php" method="POST">
    <label for="id">User id</label>
     <input type="text" name="id" id="id">
    <label for="username">Username</label>
     <input type="text" name="username" id="username">
    <label for="password">Password</label>
     <input type="text" name="password" id="password">
    <label for="email">Email-id</label>
     <input type="text" name="email" id="email">
      <input type="submit" value="Register" name="submit">
      <input type="reset" value="clear">
</form>
</body>
</html>