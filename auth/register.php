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
            margin-top: 60px;
            width: 550px;
            height: 550px;
            padding: 60px 60px;
        }
    </style>
<body>
    <div class="container">
        <div class="form shadow">
            <h3 class="text-center">Form Register</h3>
            <form method="post" action="function.php">
                <div class="mb-3 form-group">
                    <label for="fullname" class="form-label">Fullname</label>
                    <input type="text" name="fullname" id="fullname" class="form-control">
                </div>
                <div class="mb-3 form-group">
                    <label for="gende" class="form-label">Gender</label>
                    <select name="gender" class="form-control" id="gender">
                        <option value="" selected>Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="mb-3 form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>
                <div class="mb-3 form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <p class="my-2 text-center">Already have an accoumnt <a href="login.php">Login</a></p>
                <div class="mb-3 form-group d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary" name="register">Register</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>