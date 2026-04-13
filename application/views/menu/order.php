<div class="container-fluid pt-3">
    <h2 class="mb-4">Confirmed Orders</h2>
    <?php if (!empty($orders)): ?>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Process</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <!-- Menampilkan gambar produk -->
                        <td><img src="<?= base_url('assets/img/uploads/' . $order['image']); ?>" width="100"
                                alt="<?= $order['name']; ?>"></td>

                        <!-- Menampilkan nama produk -->
                        <td><?= $order['name']; ?></td>

                        <!-- Menampilkan harga produk -->
                        <td>Rp. <?= number_format($order['price'], 0, ',', '.'); ?></td>

                        <!-- Menampilkan status proses -->
                        <td><?= $order['process']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No confirmed orders available.</p>
    <?php endif; ?>
</div>