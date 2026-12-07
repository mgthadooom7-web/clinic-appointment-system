<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    /* background-image: url(img/admin&user.jpg); */
    background: lightblue;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow: hidden;
}

.login-container {
    
    border-radius: 8px;
    box-shadow: 0 4px 8px 6px rgba(22, 81, 207, 0.966);
    padding: 20px;
    width: 300px;
    text-align: center;
    color: white;
}
.input-group {
    margin-bottom: 15px;

}

input {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 4px;
    background-color: aquamarine;
    color: #0c0303;
    font-size: 20px;
    cursor: pointer;
}

input:hover {
    background-color: #118AB2;
}
    </style>
</head>
<body>
    <div class="login-container">
        <h2>LOGIN PAGE !</h2>
            <div class="input-group">
                <input type="submit" onclick="Admin()" value="Admin">
            </div>
            <div class="input-group">
               
                <input  type="submit" onclick="User()" value="User">
            </div>
    </div>
</body>
<script>
    function Admin(){
      
        window.location="adminlogin.php";
    }
    function User(){
        window.location="userlogin.php";
    }
</script>
</html>