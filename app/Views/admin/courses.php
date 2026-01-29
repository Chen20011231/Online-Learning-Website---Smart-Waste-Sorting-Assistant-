<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Courses</h2>
    <a href="<?= base_url('admin/add-course') ?>" class="btn btn-primary">
        <i class="fas fa-plus-circle me-1"></i> Add Course
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($courses)): ?>
            <div class="alert alert-info alert-dismissible fade show">
                No courses yet. Click the "Add Course" button to create a new course.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $index => $course): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?php if (!empty($course['image'])): ?>
                                        <img src="<?= base_url('uploads/courses/' . $course['image']) ?>" alt="<?= $course['title'] ?>" class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $course['title'] ?></td>
                                <td><?= substr($course['description'], 0, 80) . (strlen($course['description']) > 80 ? '...' : '') ?></td>
                                <td>
                                    <?php if ($course['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($course['created_at']) && $course['created_at'] != '0000-00-00 00:00:00' && strtotime($course['created_at']) > 0): ?>
                                        <?= date('Y-m-d', strtotime($course['created_at'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Unknown</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('admin/quizzes/' . $course['id']) ?>" class="btn btn-sm btn-info me-2" title="View Quizzes">
                                            <i class="fas fa-question-circle"></i>
                                        </a>
                                        <a href="<?= base_url('admin/edit-course/' . $course['id']) ?>" class="btn btn-sm btn-warning me-2" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('admin/delete-course/' . $course['id']) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this course? Related quizzes and questions will also be deleted.');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?> 