<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary mb-0">Quản lý Sản phẩm</h2>
            <a href="/project1/Product/add" class="btn btn-success text-white fw-bold">
                + Thêm sản phẩm mới
            </a>
        </div>

        <div class="row g-4">
            <?php if(!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <span class="badge bg-secondary mb-2">ID: <?php echo htmlspecialchars($product->getID(), ENT_QUOTES, 'UTF-8'); ?></span>
                                <h5 class="card-title fw-bold text-dark text-truncate" title="<?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>
                                </h5>
                                <h6 class="card-subtitle mb-3 text-danger fw-bold">
                                    <?php echo number_format((float)$product->getPrice(), 0, ',', '.'); ?> VNĐ
                                </h6>
                                <p class="card-text text-muted" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo nl2br(htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8')); ?>
                                </p>
                            </div>
                            <div class="card-footer bg-white border-top-0 d-flex justify-content-between pb-3">
                                <a href="/project1/Product/edit/<?php echo $product->getID(); ?>" class="btn btn-sm btn-outline-primary" style="width: 48%;">Sửa</a>
                                <a href="/project1/Product/delete/<?php echo $product->getID(); ?>" class="btn btn-sm btn-outline-danger" style="width: 48%;" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này? Hành động này không thể hoàn tác.');">Xóa</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center py-4" role="alert">
                        Chưa có sản phẩm nào trong hệ thống.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>