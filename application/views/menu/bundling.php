<!-- Begin Page Content -->
<div class="container-fluid pt-3">
    <!-- Page Heading -->
    <a class="btn btn-secondary col-1" href=" <?= base_url('menu/store'); ?>"><i class="fas fa-backward"></i></a>
    <div class="row row-cols-1 row-cols-md-3 justify-content-center">
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Packet 1</h5>
                </div>
                <img src="<?= base_url('assets/img/sidebar/sidebar.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Photographer + Camera(Sony A9) + 25 Edited Photo(GDrive)</p>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Packet 1"
                            data-price="Rp. 3250000,-" href="javascript:void(0);">Rp. 3.250.000,-</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col pt-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="text-body-secondary">Packet 2</h5>
                </div>
                <img src="<?= base_url('assets/img/sidebar/sidebar2.jpg') ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">Include Videographer + Camera(Canon XF705) + 10 Edited video(GDrive)</p>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <a class="btn btn-primary col-9 mx-1 add-to-cart" data-name="Packet 2"
                            data-price="Rp. 3100000,-" href="javascript:void(0);">Rp. 3.100.000,-</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br>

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