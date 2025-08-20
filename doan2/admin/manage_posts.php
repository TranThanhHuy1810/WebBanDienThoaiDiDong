<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php');

// Xử lý xóa bài viết
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_post_id'])) {
    $postId = intval($_POST['delete_post_id']);
    
    // Sửa câu lệnh SQL để sử dụng đúng biến
    $sql = "DELETE FROM posts WHERE id = '$postId'";
    
    // Thực hiện câu lệnh xóa bài viết
    execute($sql);

    // Chuyển hướng về trang quản lý bài viết sau khi xóa thành công
    header('Location: admin.php?page=manage_posts');
    exit();
}

// Lấy danh sách bài viết
$sql = "SELECT posts.*, product.title AS product_name 
        FROM posts 
        LEFT JOIN product ON posts.product_id = product.id";
$posts = executeResult($sql);

?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Quản lý bài viết</h2>
    <a href="add_post.php" class="btn btn-success mb-3"><i class="fas fa-plus"></i> Thêm bài viết</a>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Sản phẩm liên kết</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td><?php echo htmlspecialchars($post['title']); ?></td>
                    <td><?php echo htmlspecialchars(substr($post['content'], 0, 50)) . '...'; ?></td>
                    <td><?php echo htmlspecialchars($post['product_name']); ?></td> <!-- Cập nhật để hiển thị tên sản phẩm -->
                    <td>
                        <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">Sửa</a>
                        
                        <!-- Form để xóa bài viết -->
                        <form method="post" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                            <input type="hidden" name="delete_post_id" value="<?php echo $post['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
