<div id="content" class="container mt-5">
    <h2 class="mb-4 text-primary fw-bold">Products List</h2>
    <?php if (!empty($content)) : ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th class="text-white">Id</th>
                        <th class="text-white">Name</th>
                        <th class="text-white">Price</th>
                        <th class="text-white">Description</th>
                        <th class="text-white">Category</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($content as $product) : ?>
                        <tr class="align-middle">
                            <td><span class="badge bg-info text-dark"><?php echo $product->getId(); ?></span></td>
                            <td><strong><?php echo $product->getName(); ?></strong></td>
                            <td><span class="badge bg-success">$<?php echo $product->getPrice(); ?></span></td>
                            <td><?php echo $product->getDescription(); ?></td>
                            <td>
                                <?php 
                                    if ($product->getCategory()) {
                                        echo '<span class="badge bg-warning text-dark">' . $product->getCategory()->getName() . '</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <div class="alert alert-info" role="alert">
            <i class="bi bi-info-circle"></i> No products found.
        </div>
    <?php endif; ?>
</div>
