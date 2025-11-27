<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Lấy page và search từ URL
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Lấy dữ liệu clients
$data = getClients($connection, $page, $search);

// Extract variables
$clients = $data['clients'];
$current_page = $data['current_page'];
$total_pages = $data['total_pages'];
$total_records = $data['total_records'];
$query_string = buildQueryString($search);
?>

<?php require_once 'includes/header.php'; ?>

        <h2>List of Clients</h2>
        <a class="btn btn-primary" href="create.php" role="button">New Client</a>
        
        <br><br>
        
        <!-- Search Form -->
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên..." value="<?php echo $search; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success">Tìm kiếm</button>
                </div>
                <div class="col-md-2">
                    <a href="index.php" class="btn btn-secondary">Xóa bộ lọc</a>
                </div>
            </div>
        </form>

        <?php if ($total_records == 0): ?>
            <div class="alert alert-info">Không có dữ liệu</div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Create At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?php echo $client['id']; ?></td>
                    <td><?php echo $client['name']; ?></td>
                    <td><?php echo $client['email']; ?></td>
                    <td><?php echo $client['phone']; ?></td>
                    <td><?php echo $client['address']; ?></td>
                    <td><?php echo $client['created_at']; ?></td>
                    <td>
                        <a class='btn btn-primary btn-sm' href='edit.php?id=<?php echo $client['id']; ?>'>Edit</a>
                        <a class='btn btn-danger btn-sm' href='delete.php?id=<?php echo $client['id']; ?>'>Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <!-- Previous Button -->
                <li class="page-item <?php echo $current_page == 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $current_page - 1; ?><?php echo $query_string; ?>">Previous</a>
                </li>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo $query_string; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>

                <!-- Next Button -->
                <li class="page-item <?php echo $current_page == $total_pages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $current_page + 1; ?><?php echo $query_string; ?>">Next</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
        <?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
