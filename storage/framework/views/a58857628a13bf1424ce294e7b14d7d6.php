

<?php $__env->startSection('head_title', trans('words.pricing') . ' - ' . getcong('site_name')); ?>

<?php $__env->startSection('head_url', Request::url()); ?>

<?php $__env->startSection('content'); ?>

    <!--Breadcrumb section starts-->
    <div class="breadcrumb-section bg-xs"
        style="background-image: url(<?php echo e(URL::asset('site_assets/images/breadcrumb-1.jpg')); ?>)">
        <div class="overlay op-2"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <div class="breadcrumb-menu">
                        <h2><?php echo e(trans('words.pricing')); ?> </h2>
                        <span><a href="<?php echo e(URL::to('/')); ?>"
                                title="<?php echo e(trans('words.home')); ?>"><?php echo e(trans('words.home')); ?></a></span>
                        <span><?php echo e(trans('words.pricing')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Breadcrumb section ends-->

    <!-- Add banner Section -->
    <?php if(get_web_banner('other_page_top') != ''): ?>
        <div class="add_banner_section pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <?php echo stripslashes(get_web_banner('other_page_top')); ?>

                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <!-- Add banner Section -->

    <!--Subscription Plan starts-->
    <div class="about-section pt-30 pb-10">
        <div class="container">
            <div class="row">

                <?php $__currentLoopData = $plan_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="membership-plan-list">
                            <h3><?php echo e($plan_data->plan_name); ?></h3>
                            <h1><span><?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?></span><?php echo e($plan_data->plan_price); ?>

                            </h1>
                            <ul>
                                <li><?php echo e(trans('words.validity')); ?>:
                                    <span>
                                        <?php if(isset($plan_data->plan_duration) && $plan_data->plan_duration > 0): ?>
                                            <?php echo e($plan_data->plan_duration); ?>

                                            <?php if($plan_data->plan_duration_type == '1'): ?>
                                                <?php echo e(trans('words.days')); ?>

                                            <?php elseif($plan_data->plan_duration_type == '30'): ?>
                                                <?php echo e(trans('words.months')); ?>

                                            <?php elseif($plan_data->plan_duration_type == '365'): ?>
                                                <?php echo e(trans('words.years')); ?>

                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </span>
                                </li>
                                <?php if(isset($plan_data->plan_price) && $plan_data->plan_price == 0): ?>
                                    <li><?php echo e(trans('words.property_limit')); ?> :
                                        <span><?php echo e($plan_data->plan_property_limit); ?></span>
                                    </li>
                                    <li><?php echo e(trans('words.unit_limit')); ?> :
                                        <span>Unlimited</span>
                                    </li>
                                <?php else: ?>
                                    <li><?php echo e(trans('words.property_limit')); ?> :
                                        <span><?php echo e($plan_data->plan_property_limit); ?></span>
                                    </li>
                                    <li><?php echo e(trans('words.unit_limit')); ?> :
                                        <span><?php echo e($plan_data->plan_unit_limit); ?></span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                            <?php $user = Auth::user(); ?>
                            <?php if(!$user): ?>
                                
                                <a href="<?php echo e(url('login')); ?>?redirect=<?php echo e(urlencode('payment_method/' . $plan_data->id)); ?>"
                                    class="btn vfx7 mb-15" title="Choose Plan">Choose Plan</a>
                            <?php else: ?>
                                
                                <?php if(empty($user->plan_id)): ?>
                                    
                                    <?php if(isset($plan_data->plan_price) && $plan_data->plan_price == 0): ?>
                                        <a href="<?php echo e(URL::to('payment_method/' . $plan_data->id)); ?>" class="btn vfx7 mb-15"
                                            title="Activate Trial">Activate Trial</a>
                                    <?php else: ?>
                                        <a href="<?php echo e(URL::to('payment_method/' . $plan_data->id)); ?>" class="btn vfx7 mb-15"
                                            title="Choose Plan">Choose Plan</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    
                                    <?php if($user->plan_id == $plan_data->id): ?>
                                        
                                        <?php if(isset($plan_data->plan_price) && $plan_data->plan_price == 0): ?>
                                            <a href="javascript:void(0)" class="btn btn-sm btn-dark mb-15"
                                                title="Trial Active">Trial Active</a>
                                        <?php else: ?>
                                            <a href="javascript:void(0)" class="btn btn-sm btn-dark mb-15"
                                                title="Current Plan">Current Plan</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        
                                        <?php if(isset($plan_data->plan_price) && $plan_data->plan_price == 0): ?>
                                            <a href="javascript:void(0)" class="btn btn-mute mb-15"
                                                title="Trial not available">Trial Unavailable</a>
                                        <?php else: ?>
                                            <a href="<?php echo e(URL::to('payment_method/' . $plan_data->id)); ?>"
                                                class="btn vfx7 mb-15" title="Upgrade">Upgrade</a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <!-- Static card: Request Custom Plan -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="membership-plan-list" style="border: 2px dashed #10c469;">
                        <h3>Request Custom Plan</h3>
                        <h1><span>&nbsp;</span>—</h1>
                        <ul>
                            <li>Tell us your required property postings</li>
                            <li>Tell us your ads postings needs</li>
                            <li>Share any special requirements</li>
                        </ul>
                        <a href="<?php echo e(url('custom-plan/request')); ?>" class="btn vfx7 mb-15"
                            title="Request Custom Plan">Request Custom Plan</a>
                    </div>
                </div>
            </div>

            <!-- Add banner Section -->
            <?php if(get_web_banner('other_page_bottom') != ''): ?>
                <div class="add_banner_section pb-15">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <?php echo stripslashes(get_web_banner('other_page_bottom')); ?>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <!-- Add banner Section -->
        </div>
    </div>
    <!--Subscription Plan ends-->

    <script type="text/javascript">
        <?php if(Session::has('error_flash_message')): ?>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: false,
            })
            Toast.fire({
                icon: 'error',
                title: '<?php echo e(Session::get('error_flash_message')); ?>'
            })
        <?php endif; ?>
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/pages/payment/pricing.blade.php ENDPATH**/ ?>