<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <h2>Add New Student</h2>
    <form action="<?= base_url('student/store') ?>" method="post">
        <?= csrf_field() ?> <div class="mb-3">
            <label>Student Number</label>
            <input type="text" name="student_number" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Course</label>
            <input type="text" name="course" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-success">Save Student</button>
        <a href="<?= base_url('student') ?>" class="btn btn-secondary">Cancel</a>
    </form>
<?= $this->endSection() ?>