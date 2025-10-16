<?php

        require_once(BASE_PATH . '/app/Views/admin/layouts/head-tag.php');


?>
     <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h5"><i class="fas fa-newspaper"></i> Người dùng</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a role="button" href="<?= url('admin/users/create') ?>" class="btn btn-sm btn-success">Tạo mới</a>
        </div>
    </div>
    <section class="table-responsive">
        <table class="table table-striped table-sm">
            <caption>Danh sách người dùng</caption>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>Quyền</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $key => $user) { ?>
                <tr>
                    <td><?= $key += 1 ?></td>
                    <td><?= $user['username'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td>
                        <?php if($user['permission'] == 'admin') { ?>
                            <span class="badge bg-success">Quản trị</span>
                        <?php } elseif($user['permission'] == 'journalist') { ?>
                            <span class="badge bg-warning">Nhà báo</span>
                        <?php } else { ?>
                            <span class="badge bg-primary">Thành viên</span>
                        <?php } ?>
                    </td>
                    <td><?= date('Y-m-d H:i', strtotime($user['created_at'])) ?></td>
                    <td>
                    <td>
                        <a role="button" class="btn btn-sm btn-primary me-1" href="<?= url('admin/users/' . $user['id'] . '/edit') ?>">
                            <i class="fas fa-edit"></i> Sửa
                        </a>
                        <a role="button" class="btn btn-sm btn-danger" href="<?= url('admin/users/' . $user['id']) ?>" onclick="return confirm('Bạn có chắc chắn không?')">
                            <i class="fas fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>

                <?php } ?>
                </tbody>
                </table>
                </section>


    <?php

        require_once(BASE_PATH . '/app/Views/admin/layouts/footer.php');


?>
