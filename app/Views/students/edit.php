<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <h2>Edit Student Record</h2>
    
    <form action="<?= base_url('student/update/' . $student['id']) ?>" method="post">
        <?= csrf_field() ?> <div class="mb-3">
            <label>Student Number</label>
            <input type="text" name="student_number" class="form-control" 
                   value="<?= $student['student_number'] ?>" readonly>
            <small class="text-muted">Student number cannot be changed.</small>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" 
                       value="<?= $student['first_name'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" 
                       value="<?= $student['last_name'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" 
                   value="<?= $student['email'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <input type="text" name="course" class="form-control" 
                   value="<?= $student['course'] ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="<?= base_url('student') ?>" class="btn btn-secondary">Cancel</a>
    </form>
<?= $this->endSection() ?>