<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Enrolled Students</h2>
        <a href="<?= base_url('student/create') ?>" class="btn btn-primary">Add New Student</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Student #</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $s): ?>
            <tr>
                <td><?= $s['student_number'] ?></td>
                <td><?= $s['first_name'] ?></td>
                <td><?= $s['last_name'] ?></td>
                <td><?= $s['email'] ?></td>
                <td><?= $s['course'] ?></td>
                <td>
                    <a href="<?= base_url('student/edit/'.$s['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('student/delete/'.$s['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>