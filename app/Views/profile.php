<link rel="stylesheet" type="text/css" href="/assets/css/style.css">
<div id="profile" class="container">
    <div class="row">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 mt-5 pt-3 pb-3 from-wrapper" style="background-color: #262626; color: #fff;">
            <div class="container">
                <h3 style="color: #fff;"><?= $user['firstname'] . ' ' . $user['lastname'] ?></h3>
                <hr style="border-color: #fff;">
                <!-- Update user details in profile -->
                <form class="" action="/profile" method="post">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="firstname" style="color: #fff;">First Name</label>
                                <input type="text" class="form-control" name="firstname" id="firstname" value="<?= set_value('firstname', $user['firstname']) ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="lastname" style="color: #fff;">Last Name</label>
                                <input type="text" class="form-control" name="lastname" id="lastname" value="<?= set_value('lastname', $user['lastname']) ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="email" label style="color: #fff;">Email address</label>
                                <input type="text" class="form-control" name="email" id="email" readonly value="<?= $user['email'] ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="phone" style="color: #fff;">Phone</label>
                                <input type="text" class="form-control" name="phone" id="phone" value="<?= set_value('phone', $user['phone']) ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="address" style="color: #fff;">Address</label>
                                <input type="text" class="form-control" name="address" id="address" value="<?= set_value('address', $user['address']) ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="password" style="color: #fff;">Password</label>
                                <input type="password" class="form-control" name="password" id="password" value="">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="confirm_password" style="color: #fff;">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" value="">
                            </div>
                        </div>
                        <!-- Update user profile - Success and error alert -->
                        <?php if (isset($validation)): ?>
                            <div class="col-12">
                                <div class="alert alert-danger" role="alert">
                                    <?= $validation->listErrors() ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if (session()->get('success')): ?>
                        <div class="col-12">
                            <div class="alert alert-success" role="alert">
                                <?= session()->get('success') ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-12 col-sm-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
