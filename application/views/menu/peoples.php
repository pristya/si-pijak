<!-- Begin Page Content -->
<div class="container-fluid pt-3">
    <!-- Page Heading -->
    <a class="btn btn-secondary col-1" href=" <?= base_url('menu/store'); ?>"><i class="fas fa-backward"></i></a>
    <div class="row row-cols-1 row-cols-md-4 justify-content-center">
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Mrs. Anna Belle</h5>
                </div>
                <img src="<?= base_url('assets/img/peoples/fotografer6.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Photographer + Camera(Sony A9) + 25 Edited Photo(GDrive)</p>
                    <h6 class="card-title">Rp. 800.000,-</h6>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Mrs. Anna Belle"
                            data-price="Rp. 800000,-" href="javascript:void(0);">Photographer</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Mr. Tom Chris</h5>
                </div>
                <img src="<?= base_url('assets/img/peoples/videografer4.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Videographer + Camera(Canon XF705) + 10 Edited video(GDrive)</p>
                    <h6 class="card-title">Rp. 1.100.000,-</h6>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Mr. Tom Chris"
                            data-price="Rp. 1100000,-" href="javascript:void(0);">Videographer</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Mrs. Kyra Elizabeth</h5>
                </div>
                <img src="<?= base_url('assets/img/peoples/editor1.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Photographer + Camera() + 25 edited Photo(GDrive)</p>
                    <h6 class="card-title">Rp. 700.000,-</h6>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Mrs. Kyra Elizabeth"
                            data-price="Rp. 700000,-" href="javascript:void(0);">Editor</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Mr. James Rafflesh</h5>
                </div>
                <img src="<?= base_url('assets/img/peoples/kreatif2.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Photographer + Camera() + 25 edited Photo(GDrive)</p>
                    <h6 class="card-title">Rp. 700.000,-</h6>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Mr. James Rafflesh"
                            data-price="Rp. 700000,-" href="javascript:void(0);">Creative Team</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Mrs. Jean Clare</h5>
                </div>
                <img src="<?= base_url('assets/img/peoples/cameramen1.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Cameramen + Camera(Sony HDC-5500) + Raw(Photo + Video) + 25 Edited
                        photo + 10 Edited video(GDrive)</p>
                    <h6 class="card-title">Rp. 2.200.000,-</h6>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Mrs. Jean Clare"
                            data-price="Rp. 2200000,-" href="javascript:void(0);">Cameramen</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Mr. Andra Kahle</h5>
                </div>
                <img src="<?= base_url('assets/img/peoples/cameramen2.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Cameramen + Camera(Canon XF705) + Raw(Photo + Video) + 25 Edited photo
                        + 10 Edited video(GDrive)</p>
                    <h6 class="card-title">Rp. 2.300.000,-</h6>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Mr. Andra Kahle"
                            data-price="Rp. 2300000,-" href="javascript:void(0);">Cameramen</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<br>
<!-- /.container-fluid -->

<script>
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.dataset.name;
            const price = this.dataset.price;
            alert(`${name} (${price}) has been added to the cart.`);

            // Example: Use AJAX to send this data to the backend for processing.
            console.log('Added to cart:', { name, price });
        });
    });

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.dataset.name;
            const price = this.dataset.price;
            const image = this.closest('.card').querySelector('img').src;

            // Send data to the backend using AJAX
            fetch('<?= base_url("menu/add_to_cart"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ name, price, image })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`${name} has been added to the cart.`);
                    } else {
                        alert(`Failed to add ${name} to the cart.`);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
</script>