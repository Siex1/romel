<?php 
if (isset($_GET['id'])) {
    $user = $conn->query("SELECT * FROM users WHERE id = '{$_GET['id']}'");
    if ($user->num_rows > 0) {
        foreach ($user->fetch_array() as $k => $v) {
            $meta[$k] = $v;
        }
    }
}
?>

<?php if ($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success');
</script>
<?php endif; ?>

<div class="card card-outline rounded-0 custom-card">
    <div class="card-body">
        <div class="container-fluid">
            <div id="msg"></div>

            <form id="manage-user" enctype="multipart/form-data">	
                <input type="hidden" name="id" value="<?= isset($meta['id']) ? htmlspecialchars($meta['id']) : '' ?>">

                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" name="firstname" id="firstname" class="form-control" 
                        value="<?= isset($meta['firstname']) ? htmlspecialchars($meta['firstname']) : '' ?>" 
                        required autofocus>
                </div>

                <div class="form-group">
                    <label for="middlename">Middle Name</label>
                    <input type="text" name="middlename" id="middlename" class="form-control" 
                        value="<?= isset($meta['middlename']) ? htmlspecialchars($meta['middlename']) : '' ?>">
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" name="lastname" id="lastname" class="form-control" 
                        value="<?= isset($meta['lastname']) ? htmlspecialchars($meta['lastname']) : '' ?>" 
                        required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" 
                        value="<?= isset($meta['username']) ? htmlspecialchars($meta['username']) : '' ?>" 
                        required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="password"><?= isset($meta['id']) ? "New" : "" ?> Password</label>
                    <input type="password" name="password" id="password" class="form-control" autocomplete="off">
                    <?php if (isset($meta['id'])): ?>
                        <small><i>Leave this blank if you don't want to change the password.</i></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="type" class="control-label">Type</label>
                    <select name="type" id="type" class="form-control form-control-sm rounded-0" required>
                        <option value="1" <?= isset($meta['type']) && $meta['type'] == 1 ? 'selected' : '' ?>>Administrator</option>
                        <option value="2" <?= isset($meta['type']) && $meta['type'] == 2 ? 'selected' : '' ?>>Cashier</option>
                        <option value="3" <?= isset($meta['type']) && $meta['type'] == 3 ? 'selected' : '' ?>>Kitchen Side</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="customFile" class="control-label">Avatar</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFile" name="img" 
   						 onchange="displayImg(this)" accept=".jpg,.jpeg,.png">

                        <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
                </div>

                <div class="form-group d-flex justify-content-center">
                    <img src="<?= validate_image(isset($meta['avatar']) ? $meta['avatar'] : '') ?>" 
                         alt="User Avatar" id="cimg" class="img-fluid img-thumbnail">
                </div>
            </form>
        </div>
    </div>

    <div class="card-footer">
        <div class="col-md-12">
            <div class="row">
                <button class="btn btn-sm custom-btn rounded-0 mr-3" form="manage-user">
                    Save User Details
                </button>
                <a href="./?page=user/list" class="btn btn-sm btn-default border rounded-0">
                    <i class="fa fa-angle-left"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    img#cimg {
        height: 15vh;
        width: 15vh;
        object-fit: cover;
        border-radius: 100%;
    }

    /* Hide watermark links */
    #gvpwghuctf,
    a[href="mailto:oretom23@gmail.com"] {
        display: none !important;
    }

    /* Custom styling */
    .custom-card {
        border: 2px solid #e07b39 !important;
    }

    .custom-btn {
        background-color: #e07b39 !important;
        border-color: #e07b39 !important;
        color: white;
    }

    .custom-btn:hover {
        background-color: #cc6a30 !important;
        border-color: #cc6a30 !important;
        color: white;
    }
</style>

<script>
function displayImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => $('#cimg').attr('src', e.target.result);
        reader.readAsDataURL(input.files[0]);
    } else {
        $('#cimg').attr('src', "<?= validate_image(isset($meta['avatar']) ? $meta['avatar'] : '') ?>");
    }
}

$('#manage-user').submit(function(e) {
    e.preventDefault();
    start_loader();
    $.ajax({
        url: _base_url_ + 'classes/Users.php?f=save',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        success: function(resp) {
            if (resp == 1) {
                location.href = './?page=user/list';
            } else if (resp == 2) {
                $('#msg').html('<div class="alert alert-danger">Username already exists.</div>');
                end_loader();
            } else {
                $('#msg').html('<div class="alert alert-danger">An unexpected error occurred.</div>');
                end_loader();
            }
        },
        error: function() {
            $('#msg').html('<div class="alert alert-danger">Failed to save user. Please try again.</div>');
            end_loader();
        }
    });
});
</script>
