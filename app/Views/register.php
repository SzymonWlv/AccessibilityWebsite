<link rel="stylesheet" type="text/css" href="/assets/css/style.css">
<div id="register" class="container">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 mt-7 pt-3 pb-3 bg-white form-wrapper">
            <div class="container">
                <!-- Registration form -->
                <h3 class="text-center">Register</h3><hr>
                <form class="" action="/register" method="post">
                    <div class="row"> 
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="firstname">First Name</label>
                                <input type="text" class="form-control" name="firstname" id="firstname" value="<?= set_value('firstname') ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="lastname">Last Name</label>
                                <input type="text" class="form-control" name="lastname" id="lastname" value="<?= set_value('lastname') ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-9">                      
                            <div class="form-group">
                                <label for="email">Email address</label>
                                <input type="text" class="form-control" name="email" id="email" value="<?= set_value('email') ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6"> 
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" name="password" id="password" value="">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6"> 
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" value="">
                            </div>
                        </div>
                        <!-- User alert if details are wrong -->
                        <?php if (isset($validation)): ?>
                            <div class="col-12">
                                <div class="alert alert-danger" role="alert">
                                    <?= $validation->listErrors() ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-4">
                            <button type="submit" class="btn btn-primary">Register</button>
                        </div>
                        <!-- Redirect to login page -->
                        <div class="col-12 col-sm-8 text-right">
                            <a href="/login">Already have an account</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>