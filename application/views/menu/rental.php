<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <br>
    <a class="btn btn-secondary col-1" href=" <?= base_url('menu/store'); ?>"><i class="fas fa-backward"></i></a>
    <div class="row row-cols-1 row-cols-md-3 justify-content-center">
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Sony A9</h5>
                </div>
                <img src="<?= base_url('assets/img/camera/Sony A9.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Sony A9.jpg"
                            data-price="Rp. 300000,-" href="javascript:void(0);">Rp. 300.000,-</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Fujifilm X-T5v</h5>
                </div>
                <img src="<?= base_url('assets/img/camera/Fujifilm X-T5v.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Fujifilm X-T5v"
                            data-price="Rp. 250000,-" href="javascript:void(0);">Rp. 250.000,-</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Panasonic Lumix S1R</h5>
                </div>
                <img src="<?= base_url('assets/img/camera/Panasonic Lumix S1R.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Panasonic Lumix S1R"
                            data-price="Rp. 200000,-" href="javascript:void(0);">Rp. 200.000,-</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Canon 1D X Mark III</h5>
                </div>
                <img src="<?= base_url('assets/img/camera/Canon 1D X Mark III.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Canon 1D X Mark III"
                            data-price="Rp. 300000,-" href="javascript:void(0);">Rp. 300.000,-</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Canon XF705</h5>
                </div>
                <img src="<?= base_url('assets/img/camera/Canon XF705.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Canon XF705"
                            data-price="Rp. 420000,-" href="javascript:void(0);">Rp. 420.000,-</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">ony HDC-5500</h5>
                </div>
                <img src="<?= base_url('assets/img/camera/Sony HDC-5500.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Sony HDC-5500"
                            data-price="Rp. 375000,-" href="javascript:void(0);">Rp. 375.000,-</a>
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