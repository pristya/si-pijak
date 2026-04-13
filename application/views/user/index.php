<!-- Begin Page Content -->
<div class="container-fluid dashboard-background">
    <!-- Page Heading -->
    <br>
    <h1 class="h3 mb-4 text-gray-600"><?= $title ?> </h1>
    <div class="card " style="max-width: 540px;">
        <div class="row m-1 ">
            <div class="col-md-4 bg-light">
                <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" class="img-fluid rounded-start">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?= $user['name']; ?></h5>
                    <p class="card-text"><?= $user['email']; ?></p>
                    <p class="card-text"><small class="text-body-secondary">Member since
                            <?= date('d F Y', $user['date_created']); ?></small></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->