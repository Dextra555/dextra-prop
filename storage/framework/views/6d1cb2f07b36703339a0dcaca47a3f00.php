

<?php $__env->startSection('head_title', trans('words.profile').' | '.getcong('site_name') ); ?>

<?php $__env->startSection('head_url', Request::url()); ?>

<?php $__env->startSection('content'); ?>

  
  <!--Breadcrumb section starts-->
  <div class="breadcrumb-section bg-xs" style="background-image: url(<?php echo e(URL::asset('site_assets/images/breadcrumb-1.jpg')); ?>)">
    <div class="overlay op-2"></div>
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <div class="breadcrumb-menu">
            <h2><?php echo e(trans('words.edit_profile')); ?></h2>
            <span><a href="<?php echo e(URL::to('/')); ?>"><?php echo e(trans('words.home')); ?></a></span> <span><?php echo e(trans('words.edit_profile')); ?></span></div>
        </div>
      </div>
    </div>
  </div>
  <!--Breadcrumb section ends--> 
  
  <!--Edit Profile section starts-->
  <div class="about-section pt-30 pb-20">
    <div class="container">
      <div class="row">
         <div class="col-lg-10 col-md-10 m-auto">
		 <?php echo e(html()->form('POST', url('/profile'))
                     ->attributes(['class' => '', 'id' => 'profile_form','role' => 'form','enctype' => 'multipart/form-data'])->open()); ?>

       
			  <div class="vfx-dashboard-add-list-wrap">
				<div class="vfx-dashboard-add-listing">
				  <div class="row">
					<div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 col-6 m-auto">
					  <div class="vfx-change-photo-btn-item"> 
					   	 
					  	<?php if(Auth::User()->user_image): ?>
						<img class="fileupload_img" src="<?php echo e(URL::asset('upload/'.Auth::User()->user_image)); ?>"  alt="profile pic" title="profile pic">
						<?php else: ?>  
						<img class="fileupload_img" src="<?php echo e(URL::asset('site_assets/images/user-avatar.png')); ?>" alt="profile pic" title="profile pic">
						<?php endif; ?>
 
						<div class="change-photo-btn">
						  <div class="vfx-contact-upload-btn xs-left">
							<input class="vfx-contact-input-file" id="user_image" type="file" name="user_image" aria-label="Profile picture browse" onchange="readURL(this);" accept=".png, .jpg, .jpeg">
							<span><?php echo e(trans('words.upload_photos')); ?></span> 
						  </div>
						</div>
					  </div>
					</div>
					<div class="col-lg-10 col-md-9 col-sm-8 col-xs-12 col-12">
					  <div class="row">
						<div class="col-lg-6 col-md-6 col-sm-12">
						  <div class="form-group">
							<label><?php echo e(trans('words.name')); ?></label>
							<input type="text" name="name" id="name" value="<?php echo e($user->name); ?>" class="form-control filter-input" placeholder="">
						  </div>
						</div>						 
						<div class="col-lg-6 col-md-6 col-sm-12">
						  <div class="form-group">
							<label><?php echo e(trans('words.email')); ?></label>
							<input type="text" name="email" id="email" value="<?php echo e($user->email); ?>" class="form-control filter-input" placeholder="info@example.com">
						  </div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-12">
						  <div class="form-group">
							<label><?php echo e(trans('words.phone')); ?></label>
							<div class="input-group">
								<input type="text" name="phone" id="phone" value="<?php echo e($user->phone); ?>" class="form-control filter-input" placeholder="(+21) 124 123 4546" readonly>
							</div>
						  </div>
						</div>
						<div class="col-md-12">
							<button type="submit" name="profile_submit" class="btn vfx3 pull-right"><?php echo e(trans('words.save_settings')); ?></button>
						</div>

					  </div>
					</div>
				  </div>
				</div>
			  </div>
			   
			  <?php echo e(html()->form()->close()); ?>

         </div>
      </div>
    </div>
  </div>
  <!--Edit Profile section ends--> 
  
  <!-- Scroll to top starts--> 
  <span class="vfx-scroll-top-btn"><i class="lnr lnr-arrow-up"></i></span> 
  <!-- Scroll to top ends--> 
</div>
<!--Page Wrapper ends--> 

<script type="text/javascript">
    'use strict';
    <?php if(Session::has('flash_message')): ?>     
 
      const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: false,         
      })

      Toast.fire({
        icon: 'success',
        title: '<?php echo e(Session::get('flash_message')); ?>'
      })     
     
  <?php endif; ?>
 
   
		<?php if(is_object($errors) && $errors->any()): ?>
                  
					Swal.fire({
						icon: 'error',
						title: 'Oops...',
						html: '<p><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo e($error); ?><br/> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p>',
						showConfirmButton: true,
						confirmButtonColor: '#10c469',
						background:"#1a2234",
						color:"#fff"
					 }) 
	<?php endif; ?>
 

  </script>

<script>
function readURL(input) {
	'use strict';
	if (input.files && input.files[0]) {
	var reader = new FileReader();

	reader.onload = function(e) {
		 $(".fileupload_img").attr('src', e.target.result);
	}
<?php echo $__env->make('partials.phone-popup', ['uid' => 'profile_user', 'context' => 'profile'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function(){
	// Open profile phone popup
	$('#openPhoneVerify').on('click', function(e){
		e.preventDefault();
		const uid = 'profile_user';
		// prefill the phone input if available
		const current = $('#phone').val() || '';
		const phoneInput = document.getElementById('phonePopup_phone_' + uid);
		if (phoneInput) phoneInput.value = current;
		// set requested action
		const actionInput = document.getElementById('phonePopup_action_' + uid);
		if (actionInput) actionInput.value = 'update_phone';
		$('#phonePopupModal_' + uid).modal({backdrop:'static', keyboard:false}).modal('show');
	});

	// When popup reveals a verified phone, save it to user profile
	window.addEventListener('phonePopupRevealed', function(ev){
		const d = ev.detail || {};
		if (!d || d.uid !== 'profile_user') return;
		const phone = d.phone;
		if (!phone) return;
		// Save using existing phone_update endpoint
		$.post('<?php echo e(url("phone_update")); ?>', {_token: '<?php echo e(csrf_token()); ?>', phone: phone})
			.done(function(){
				$('#phone').val(phone);
				Swal.fire({icon:'success', title:'Phone verified and saved'});
			})
			.fail(function(){
				Swal.fire({icon:'error', title:'Failed to save phone number'});
			});
	});
});
</script>
<?php $__env->stopPush(); ?>

	reader.readAsDataURL(input.files[0]);
	}
}
</script>
 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/floorlocator/resources/views/pages/user/profile.blade.php ENDPATH**/ ?>