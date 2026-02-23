<link rel="stylesheet" type="text/css" href="/assets/css/login.css">
<div class="wrapper fadeInDown">
  <div id="formContent"><br><br><br>
    <!-- Login Form -->
    <form id="form" class="" action="/login" method="post">
        <input id="loginEmail" type="text" placeholder="Email address" name="email" value="<?= set_value('email') ?>" class="fadeIn second"><br>
        <input type="password" placeholder="Password" name="password" id="password" value="" class="fadeIn third"><br>
        <input type="submit" class="fadeIn fourth" value="Log In">
        <!-- User login - Success and error alert -->
        <?php if (session()->get('success')): ?>
            <div class="col-12">
                <div class="alert alert-success" role="alert">
                    <?= session()->get('success') ?>
                </div>
            </div>
        <?php endif; ?> 
        <?php if (isset($validation)): ?>
            <div class="col-12">
                <div class="alert alert-danger" role="alert">
                    <?= $validation->listErrors() ?>
                </div>
            </div>
        <?php endif; ?>
    </form>

    <!-- Redirect to register page -->
    <div id="formFooter">
        <a id="registerLink" href="/register">Don't have an account yet?</a>
    </div>
  </div>
</div>