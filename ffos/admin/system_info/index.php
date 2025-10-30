<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>

<style>
	/* Image previews without oval shape */
img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    /* border-radius removed */
}

img#cimg2 {
    height: 50vh;
    width: 100%;
    object-fit: contain;
    /* border-radius removed */
}

/* Card header color only */
.card.card-outline.rounded-0 .card-header {
    background-color: #e07b39 !important;
    color: #fff !important;
}

/* Footer button color only */
.card-footer .btn-primary {
    background-color: #e07b39 !important;
    border-color: #e07b39 !important;
    color: #fff !important;
}


	/* Hide developer badge */
	#gvpwghuctf,
	a[href="mailto:oretom23@gmail.com"] {
		display: none !important;
	}

	/* Card header custom color */
	.card.card-outline.rounded-0 {
		border: 1px solid #e07b39;
	}
	.card-header {
		background-color: #e07b39 !important;
		color: #fff !important;
		font-weight: bold;
	}
	.card-footer .btn-primary {
		background-color: #e07b39 !important;
		border-color: #e07b39 !important;
		color: #fff !important;
	}

	
</style>

<div class="col-lg-12">
	<div class="card card-outline rounded-0">
		<div class="card-header">
			<h5 class="card-title">System Information</h5>
		</div>
		<div class="card-body">
			<form id="system-frm">
				<div id="msg" class="form-group"></div>
				<div class="form-group">
					<label for="name" class="control-label">System Name</label>
					<input type="text" class="form-control form-control-sm" name="name" id="name" value="<?= $_settings->info('name') ?>">
				</div>
				<div class="form-group">
					<label for="short_name" class="control-label">System Short Name</label>
					<input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?= $_settings->info('short_name') ?>">
				</div>

				<div class="form-group">
					<label class="control-label">System Logo</label>
					<div class="custom-file">
						<input type="file" class="custom-file-input rounded-circle" id="customFile1" name="img" onchange="displayImg(this,$(this))">
						<label class="custom-file-label" for="customFile1">Choose file</label>
					</div>
				</div>
				<div class="form-group d-flex justify-content-center">
					<img src="<?= validate_image($_settings->info('logo')) ?>" id="cimg" class="img-fluid img-thumbnail">
				</div>

				<div class="form-group">
					<label class="control-label">Website Cover</label>
					<div class="custom-file">
						<input type="file" class="custom-file-input" id="customFile2" name="cover" onchange="displayImg2(this,$(this))">
						<label class="custom-file-label" for="customFile2">Choose file</label>
					</div>
				</div>
				<div class="form-group d-flex justify-content-center">
					<img src="<?= validate_image($_settings->info('cover')) ?>" id="cimg2" class="img-fluid img-thumbnail border">
				</div>
			</form>
		</div>

		<div class="card-footer">
			<div class="col-md-12">
				<div class="row">
					<button class="btn btn-sm btn-primary" form="system-frm">Update</button>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        	_this.siblings('.custom-file-label').html(input.files[0].name)
	        }
	        reader.readAsDataURL(input.files[0]);
	    }
	}

	function displayImg2(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg2').attr('src', e.target.result);
	        	_this.siblings('.custom-file-label').html(input.files[0].name)
	        }
	        reader.readAsDataURL(input.files[0]);
	    }
	}

	function delete_img($path){
        start_loader();
        $.ajax({
            url: _base_url_+'classes/Master.php?f=delete_img',
            data:{path:$path},
            method:'POST',
            dataType:"json",
            error:err=>{
                console.log(err)
                alert_toast("An error occurred while deleting an Image","error");
                end_loader()
            },
            success:function(resp){
                $('.modal').modal('hide');
                if(typeof resp =='object' && resp.status == 'success'){
                    $('[data-path="'+$path+'"]').closest('.img-item').hide('slow', function(){
                        $(this).remove();
                    });
                    alert_toast("Image Successfully Deleted","success");
                }else{
                    alert_toast("An error occurred while deleting an Image","error");
                }
                end_loader();
            }
        })
    }

	$(document).ready(function(){
		$('.rem_img').click(function(){
            _conf("Are you sure to delete this image permanently?", 'delete_img', ["'"+$(this).attr('data-path')+"'"])
        });

		$('.summernote').summernote({
			height: 200,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ol', 'ul', 'paragraph', 'height']],
				['table', ['table']],
				['view', ['undo', 'redo', 'fullscreen', 'help']]
			]
		})
	})
</script>
