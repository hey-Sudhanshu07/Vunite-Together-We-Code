<!-- Font Awesome and jQuery are loaded in the main layout to avoid duplicates -->
<style>
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #1976D2, #00897B, #000);
    color: #fff;
    box-shadow: 0 4px 15px rgba(25, 118, 210, 0.25);
}
.nav-pills .nav-link {
    background: rgba(25, 118, 210, 0.08);
    color: #0f1720;
    border: 1px solid rgba(25, 118, 210, 0.15);
}
.nav-pills .nav-link:hover,
.nav-pills .nav-link:focus {
    background: rgba(0, 151, 123, 0.12);
    color: #0f1720;
}
</style>


<!-- Modal -->
<div class="modal fade" id="twc" tabindex="-1" role="dialog" aria-labelledby="pillsLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
     
      <div class="modal-body">
<!-- twc-login -->
        <!-- Pills navs -->
<ul class="nav nav-pills nav-justified mb-3" id="ex1" role="tablist">
  <li class="nav-item" role="presentation">
    <a class="nav-link active" id="tab-login" data-toggle="pill" href="#twc-login" role="tab"
          aria-controls="twc-login" aria-selected="true">Login</a>
  </li>
  <li class="nav-item" role="presentation">
    <a class="nav-link" id="tab-register" data-toggle="pill" href="#twc-register" role="tab"
          aria-controls="twc-register" aria-selected="true">Register</a>
  </li>
</ul>
<!-- Pills navs -->

<!-- Pills content -->
<div class="tab-content">
  <div class="tab-pane fade show active" id="twc-login" role="tabpanel" aria-labelledby="tab-login">
    
  <form action="partials/_handleLogin.php" method="post">

<!-- Email input -->
<div class="form-group">
    <label class="sr-only" for="inlineFormInputGroup">Email</label>
    <div class="input-group mb-2">
        <div class="input-group-prepend">
            <div class="input-group-text">@</div>
        </div>
        <input type="email" class="form-control" id="loginEmail" name="loginEmail"
            placeholder="Enter email" required>
    </div>
</div>
<!-- Password input -->
<div class="form-group">
    <label class="sr-only" for="inputPassword6">Password</label>
    <div class="input-group" id="show_hide_password_login">
        <div class="input-group-prepend">
            <div class="input-group-text">🔒</div>
        </div>
        <input type="password" class="form-control" id="loginPassword" name="loginPassword"
            placeholder="Password" required autocomplete="new-password">
        <div class="input-group-append">
            <a href="#" class="input-group-text password-toggle" data-target="#loginPassword" aria-label="Show password" style="text-decoration: none;" onclick="return togglePassword(this);">
                <i class="fa fa-eye-slash" aria-hidden="true"></i>
            </a>
        </div>
    </div>
    <div class="my-2"><p>New here? <a href="#" id="switchToRegister">Register</a></p></div>
    <script>
    function togglePassword(toggle) {
        var targetSelector = toggle.getAttribute('data-target');
        var input = targetSelector ? document.querySelector(targetSelector) : null;
        var icon = toggle.querySelector('i');

        if (!input || !icon) {
            return false;
        }

        var isPasswordHidden = input.type === 'password';
        input.type = isPasswordHidden ? 'text' : 'password';
        toggle.setAttribute('aria-label', isPasswordHidden ? 'Hide password' : 'Show password');
        icon.classList.toggle('fa-eye', isPasswordHidden);
        icon.classList.toggle('fa-eye-slash', !isPasswordHidden);
        return false;
    }

    document.addEventListener('DOMContentLoaded', function() {
        var switchToRegister = document.getElementById('switchToRegister');
        if (switchToRegister) {
            switchToRegister.addEventListener('click', function(event) {
                event.preventDefault();
                var tabRegister = document.getElementById('tab-register');
                if (tabRegister && window.jQuery) {
                    window.jQuery(tabRegister).tab('show');
                }
            });
        }
    });
    </script>
</div>
      <!-- Submit button -->
    <button type="submit" class="btn btn-dark btn-block">Login</button>
    </form>

  </div>
  
  
  <div class="tab-pane fade" id="twc-register" role="tabpanel" aria-labelledby="tab-register">
    <form action="partials/_handleSignup.php" method="post" enctype="multipart/form-data">

<!-- Email input -->
<div class="form-group">
    <label class="sr-only" for="inlineFormInputGroup">Email</label>
    <div class="input-group mb-2">
        <div class="input-group-prepend">
            <div class="input-group-text">@ </div>
        </div>
        <input type="email" class="form-control" id="signupEmail" name="signupEmail"
            placeholder="Enter email" required>
    </div>
</div>
<!-- Username -->
<div class="form-group">
    <label class="sr-only" for="inlineFormInputGroup">Username</label>
    <div class="input-group mb-2">
        <div class="input-group-prepend">
            <div class="input-group-text">🗣️</div>
        </div>
        <input type="text" class="form-control" id="username" name="username" placeholder="Username"
            required pattern="(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+">
    </div>
    <small id="usernameHelpInline" class="text-muted">
        <ul>
            <li>Contain alphabets and at least one number</li>
        </ul>
    </small>


</div>
<!-- Password input -->
<div class="form-group">
    <label class="sr-only" for="inputPassword6">Password</label>
    <div class="input-group" id="show_hide_password_signup">
        <div class="input-group-prepend">
            <div class="input-group-text">🔒</div>
        </div>
        <input type="password" class="form-control" id="signupPassword" name="signupPassword"
            placeholder="Password" required autocomplete="new-password" 
        minlength="8" maxlength="20" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@#$%^&+=]).{8,20}">
        <div class="input-group-append">
            <a href="#" class="input-group-text password-toggle" data-target="#signupPassword" aria-label="Show password" style="text-decoration: none;" onclick="return togglePassword(this);">
                <i class="fa fa-eye-slash" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <small id="passwordHelpInline" class="text-muted">
        <ul>
            <li>Must be 8-20 characters long</li>
            <li>Contain at least one uppercase & lowercase letter</li>
            <li>Contain at least one number</li>
            <li>Contain at least one special character</li>
        </ul>
    </small>
</div>

<!-- Confirm Password input -->

<div class="form-group">
    <label class="sr-only" for="inputPassword6">Confirm Password</label>
    <div class="input-group" id="confirm_password_group">
        <div class="input-group-prepend">
            <div class="input-group-text text-center">* * *</div>
        </div>
        <input type="password" class="form-control" id="signupcPassword" name="signupcPassword"
            placeholder="Confirm Password" required>
        <div class="input-group-append">
            <span class="input-group-text" id="password_match_status"><i class="fa fa-times text-danger"></i></span>
        </div>
    </div>
    <small id="passwordMatchHelpInline" class="text-muted"></small>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var passwordField = document.getElementById('signupPassword');
        var confirmField = document.getElementById('signupcPassword');
        var status = document.getElementById('password_match_status');
        var helpText = document.getElementById('passwordMatchHelpInline');

        function updatePasswordMatch() {
            if (!passwordField || !confirmField || !status || !helpText) return;

            var password = passwordField.value;
            var confirmPassword = confirmField.value;

            if (password !== '' && password === confirmPassword) {
                status.innerHTML = '<i class="fa fa-check text-success"></i>';
                helpText.textContent = 'Passwords match';
                helpText.style.color = 'green';
            } else {
                status.innerHTML = '<i class="fa fa-times text-danger"></i>';
                helpText.textContent = 'Passwords do not match';
                helpText.style.color = 'red';
            }
        }

        if (passwordField) passwordField.addEventListener('input', updatePasswordMatch);
        if (confirmField) confirmField.addEventListener('input', updatePasswordMatch);
    });
</script>

    <button type="submit" class="btn btn-dark btn-block">Signup</button>

</form>
  </div>
</div>
<!-- Pills content -->
      </div>
      
    </div>
  </div>
</div>