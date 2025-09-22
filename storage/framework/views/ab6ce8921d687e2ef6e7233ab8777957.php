<?php $__env->startSection('head_title', 'Request Submitted - '.getcong('site_name')); ?>
<?php $__env->startSection('head_url', Request::url()); ?>

<?php $__env->startSection('content'); ?>

<div class="breadcrumb-section bg-xs" style="background-image: url(<?php echo e(URL::asset('site_assets/images/breadcrumb-1.jpg')); ?>)">
  <div class="overlay op-2"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="breadcrumb-menu">
          <h2>Request Submitted</h2>
          <span><a href="<?php echo e(URL::to('/')); ?>"><?php echo e(trans('words.home')); ?></a></span> <span>Request Submitted</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="about-section pt-30 pb-30">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="card-box p-4 text-center">
          <i class="fa fa-check-circle" style="font-size:64px;color:#10c469"></i>
          <h3 class="mt-3">Your request has been submitted</h3>
          <p class="mb-1">Status: <strong><?php echo e(strtoupper($request->status)); ?></strong></p>
          <p class="text-muted">Our team will review your requirements and get back with the finalized plan and payment details.</p>
          <a href="<?php echo e(url('custom-plan/requests')); ?>" class="btn vfx7 mt-2">Go to My Custom Plan Requests</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/pages/payment/custom_plan_submitted.blade.php ENDPATH**/ ?>