<link rel="stylesheet" type="text/css" href="/assets/css/style.css">
<!-- Dashboard view after user logs in -->
<div class="container" style="min-height:1000px">
    <div class="row">
        <h1 id="username" style="font-size: 36px; font-weight: bold;">Welcome to your user Dashboard, <?= $user['firstname'] ?>!</h1>
    </div>
    <section class="contact" id="Resources">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="headerText text-left">
                        <h2 data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="200"></h2>
                    </div>
                </div>
            </div>
            <div class="row clearfix">
                <!-- User Details Card -->
                <div class="col-sm-6" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="200">
                    <div class="card" style="background-color: #262626; color: #fff;">
                        <div class="card-body">
                            <h2 class="headerText text-left" style="color: #fff;" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="200">User Details</h2>
                            <ul class="contact-info">
                                <li><i class="fa fa-phone-square fa-fw"></i><?= $user['phone'] ?></li>
                                <li><i class="fa fa-envelope fa-fw"></i><span class="__cf_email__" data-cfemail="cca5a2aaa38cb5a3b9bebfa5b8a9e2afa3a1"><?= $user['email'] ?></span></li>
                                <li><i class="fa fa-home fa-fw"></i><?= $user['address'] ?></li>
                                <hr>
                                <a class="btn btn-primary" href="https://www.google.com/maps/place/<?= $user['address'] ?>" target="_blank">Show Address</a>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- General Enquiries Card -->
                <div id="contactform" class="col-sm-6" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="350">
                    <div class="card" style="background-color: #262626; color: #fff;">
                        <div class="card-body">
                            <h2 class="headerText text-left" style="color: #fff;" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="200">General enquiries</h2>
                            <?php if (session()->getFlashdata('message')): ?>
                                <div class="alert alert-info"><?= session()->getFlashdata('message') ?></div>
                            <?php endif; ?>
                            
                            <?php if (session()->getFlashdata('errors')): ?>
                                <div class="alert alert-danger">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <p><?= $error ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <form action="<?= base_url('dashboard/sendMail') ?>" method="post" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-delay="350">
                                <div class="form-group">
                                    <input type="text" name="username" class="form-control" placeholder="Username" value="<?= old('username') ?>">
                                </div>
                                <div class="form-group">
                                    <input type="text" name="email" class="form-control" placeholder="Email address" value="<?= old('email') ?>">
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control textarea" name="message" placeholder="Question!"><?= old('message') ?></textarea>
                                </div>
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-primary">Send</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
