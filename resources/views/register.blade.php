<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <div class="main">
        <div class="auth-card">

            <div class="hero">
                <img src="{{ asset('assets/hero1.jpg') }}" alt="">

                <div class="hero-overlay"></div>

                <div class="hero-content">
                    <h4>DesignConnect</h4>

                    <h1>
                        Join the elite network of creative talent.
                    </h1>

                </div>
            </div>

            <div class="auth-form">

                <div class="form-container">

                    <h1>Create Account</h1>

                    <p class="subtitle">
                        Start your journey with the world's most talented design community.
                    </p>

                    <div class="role-switch">

                        <input
                            class="btn-check"
                            type="radio"
                            name="role"
                            id="client"
                            value="client"
                            checked>

                        <label
                            class="role-option"
                            for="client">
                            I'm a Client
                        </label>

                        <input
                            class="btn-check"
                            type="radio"
                            name="role"
                            id="designer"
                            value="designer">

                        <label
                            class="role-option"
                            for="designer">
                            I'm a Designer
                        </label>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Alex Rivers">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            placeholder="alex@designconnect.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            placeholder="••••••••">
                    </div>

                    <button class="btn create-btn w-100">
                        Create Account
                    </button>

                    <div class="login-link">
                        Already have an account?
                        <a href="/">Log In</a>
                    </div>

                </div>

            </div>

        </div>
    </div>   

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>