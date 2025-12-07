<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TALA Beach Reservation</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        
        .login-header {
            background: linear-gradient(135deg, #2ec1ac 0%, #1a9d88 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .login-header i {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .login-body {
            padding: 40px;
        }
        
        .form-control:focus {
            border-color: #2ec1ac;
            box-shadow: 0 0 0 0.2rem rgba(46, 193, 172, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #2ec1ac 0%, #1a9d88 100%);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 193, 172, 0.4);
            color: white;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card mx-auto">
            <div class="login-header">
                <i class="bi bi-shield-lock-fill"></i>
                <h3 class="mb-0">Admin Login</h3>
                <p class="mb-0 small">TALA Beach Reservation</p>
            </div>
            <div class="login-body">
                <form id="admin-login-form">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-person-fill me-2"></i>Username
                        </label>
                        <input type="text" name="admin_username" class="form-control" placeholder="Enter admin username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-lock-fill me-2"></i>Password
                        </label>
                        <input type="password" name="admin_password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>LOGIN
                    </button>
                </form>
            </div>
        </div>
        <div class="back-link">
            <a href="../index.php">
                <i class="bi bi-arrow-left me-2"></i>Back to Main Site
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let admin_login_form = document.getElementById('admin-login-form');

        admin_login_form.addEventListener('submit', (e) => {
            e.preventDefault();

            let data = new FormData();
            data.append('email_or_mobile', admin_login_form.elements['admin_username'].value);
            data.append('password', admin_login_form.elements['admin_password'].value);
            data.append('admin_login', '');

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "../ajax/login_register.php", true);

            xhr.onload = function() {
                try {
                    var response = JSON.parse(this.responseText);
                    
                    if(response.status == 'success' && response.data && response.data.role == 'admin') {
                        window.location.href = "dashboard.php";
                    } else if(response.status == 'error') {
                        alert(response.message);
                    } else {
                        alert('Login failed. Please try again.');
                    }
                } catch(e) {
                    console.error('Error parsing response:', e);
                    alert('Login failed: ' + this.responseText);
                }
            }

            xhr.send(data);
        });
    </script>
</body>
</html>
