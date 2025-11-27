<?php
/**
 * Lấy danh sách clients với phân trang và tìm kiếm
 */
function getClients($connection, $page = 1, $search = '') {
    $records_per_page = 5;
    
    // Validate page
    if ($page < 1) $page = 1;
    
    // Tính toán OFFSET
    $offset = ($page - 1) * $records_per_page;

    // Build SQL query
    $sql = "SELECT * FROM clients";
    
    // Nếu có từ khóa tìm kiếm, thêm WHERE clause
    if (!empty($search)) {
        $search = $connection->real_escape_string($search);
        $sql .= " WHERE name LIKE '$search%'";
    }
    
    // Lấy tổng số bản ghi
    $count_sql = str_replace("SELECT *", "SELECT COUNT(*) as total", $sql);
    $count_result = $connection->query($count_sql);
    if (!$count_result) {
        die("Invalid query: " . $connection->error);
    }
    
    $count_row = $count_result->fetch_assoc();
    $total_records = $count_row['total'];
    $total_pages = ceil($total_records / $records_per_page);
    
    // Thêm LIMIT và OFFSET vào query
    $sql .= " LIMIT $records_per_page OFFSET $offset";
    
    $result = $connection->query($sql);
    if (!$result) {
        die("Invalid query: " . $connection->error);
    }
    
    // Fetch all rows
    $clients = [];
    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }
    
    return [
        'clients' => $clients,
        'current_page' => $page,
        'total_pages' => $total_pages,
        'total_records' => $total_records
    ];
}

/**
 * Tạo query string với search parameter
 */
function buildQueryString($search = '') {
    $params = [];
    if (!empty($search)) {
        $params[] = 'search=' . urlencode($search);
    }
    return !empty($params) ? '&' . implode('&', $params) : '';
}
?>
