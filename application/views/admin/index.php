<div class="container-fluid">
    <h2 class="mb-4">Manage Orders</h2>

    <?php if (!empty($orders)): ?>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $index => $order): ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><?= $order['name']; ?></td>
                        <td>Rp. <?= number_format($order['price'], 0, ',', '.'); ?></td>
                        <td>
                            <img src="<?= base_url('assets/img/' . $order['image']); ?>" alt="<?= $order['name']; ?>"
                                style="width: 100px;">
                        </td>
                        <td><?= $order['process']; ?></td>
                        <td>
                            <a href="<?= base_url('admin/confirm_order/' . $order['id']); ?>"
                                class="btn btn-success btn-sm">Confirm</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders available for confirmation.</p>
    <?php endif; ?>
</div>