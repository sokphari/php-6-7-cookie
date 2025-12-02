<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- style bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
    <style>
        .container{
            display: flex; 
            justify-content: center;
        }
        .form{
            margin-top: 110px;
            width: 500px;
            height: 400px;
            padding: 60px 60px;
        }
    </style>
<body>
    <div class="container">
        <div class="form shadow">
            <h3 class="text-center">Form Login</h3>
            <form method="post" action="function.php">
                <div class="mb-3 form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>
                <div class="mb-3 form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <p class="my-2 text-center">Don't have an account ? <a href="register.php">Register</a></p>
                <div class="mb-3 form-group d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary" name="login">login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>