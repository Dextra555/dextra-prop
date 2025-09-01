

<?php $__env->startSection("content"); ?>


<div class="content-page">
  <div class="content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-sm-8">
          <div class="bg-picture card-box">

            <div class="p-t-10 pull-right"><?php if($user->status == 1): ?><span
      class="badge badge-success"><?php echo e(trans('words.active')); ?></span> <?php else: ?><span cl
  a               ss="badge badge-danger"><?php echo e(trans('words.inactive')); ?></span><?php endif; ?></div>

            <div class="profile-info-name">

              <?php if($user->user_image): ?>
          <img src="<?php echo e(URL::asset('upload/' . $user->user_image)); ?>" class="img-thumbnail" alt="profile_img"
          style="width: 155px">
        <?php else: ?>          <img src="<?php echo e(URL::asset('admin_assets/images/user-default.png')); ?>" class="img-thumbnail" alt="profile_img"
        style="width: 155px">
      <?php endif; ?>


              <div class="profile-info-detail">
                <h4 class="m-0"><?php echo e($user->name); ?></h4>
                <p class="text-muted m-b-20"><b><?php echo e(trans('words.email')); ?>:</b> <?php echo e($user->email); ?>

                  <br /><b><?php echo e(trans('words.phone')); ?>:</b> <?php echo e($user->phone); ?></p>

              </div>

              <div class="clearfix"></div>
            </div>
          </div>
          <!--/ meta -->


        </div>

        <div class="col-sm-4">
          <div class="card-box">


            <h4 class="header-title m-t-0 m-b-30"><?php echo e(trans('words.subscription_plan')); ?></h4>

            <ul class="list-group m-b-0 user-list">
              <li class="list-group-item">
                <a href="#" class="user-list-item">
                  <div class="avatar">
                    <i class="mdi mdi-circle text-primary"></i>
                  </div>
                  <div class="user-desc">
                    <span
                      class="name"><?php echo e(\App\SubscriptionPlan::getSubscriptionPlanInfo($user->plan_id, 'plan_name')); ?></span>
                    <span class="desc"><?php echo e(trans('words.current_plan')); ?></span>
                  </div>
                </a>
              </li>

              <li class="list-group-item">
                <a href="#" class="user-list-item">
                  <div class="avatar">
                    <i class="mdi mdi-circle text-success"></i>
                  </div>
                  <div class="user-desc">
                    <span class="name"><?php if($user->exp_date): ?><?php echo e(date('F,  d, Y', $user->exp_date)); ?><?php endif; ?></span>
                    <span class="desc"><?php echo e(trans('words.subscription_expires_on')); ?></span>
                  </div>
                </a>
              </li>

            </ul>
          </div>




        </div>


      </div>
      <div class="row">
        <div class="col-sm-12">

          <div class="card-box">

            <div class="row mb-3">
              <div class="col-md-6">
                <h4 class="header-title m-t-0 m-b-30"><?php echo e(trans('words.user_transactions')); ?></h4>
              </div>
              <div class="col-md-6 text-right">
                <a href="<?php echo e(url('admin/payments/user/'.$user->id)); ?>" class="btn btn-info btn-sm">
                  <i class="fa fa-credit-card"></i> Enhanced Payment History
                </a>
                <?php if(Auth::User()->usertype == "Admin"): ?>
                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#addManualPayment">
                  <i class="fa fa-plus"></i> Add Manual Payment
                </button>
                <?php endif; ?>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th><?php echo e(trans('words.email')); ?></th>
                    <th><?php echo e(trans('words.plan')); ?></th>
                    <th><?php echo e(trans('words.amount')); ?></th>
                    <th><?php echo e(trans('words.payment_gateway')); ?></th>
                    <th><?php echo e(trans('words.payment_id')); ?></th>
                    <th><?php echo e(trans('words.payment_date')); ?></th>

                  </tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $transactions_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $transaction_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
            <td><?php echo e($transaction_data->email); ?></td>
            <td>
              <?php echo e(\App\SubscriptionPlan::getSubscriptionPlanInfo($transaction_data->plan_id, 'plan_name')); ?>

            </td>
            <td><?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?>

              <?php echo e($transaction_data->payment_amount); ?></td>
            <td><?php echo e($transaction_data->gateway); ?></td>
            <td><?php echo e($transaction_data->payment_id); ?></td>
            <td><?php echo e(date('M d Y h:i A', $transaction_data->date)); ?></td>

            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



                </tbody>
              </table>
            </div>
            <nav class="paging_simple_numbers">
              <?php echo $__env->make('admin.pagination', ['paginator' => $transactions_list], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
            </nav>
          </div>
        </div>
      </div>

    </div> <!-- container -->

  </div> <!-- content -->
  <?php echo $__env->make("admin.copyright", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
</div>


<!-- Add Manual Payment Modal -->
<?php if(Auth::User()->usertype == "Admin"): ?>
<div class="modal fade" id="addManualPayment" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Manual Payment for <?php echo e($user->name); ?></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <?php echo e(html()->form('POST', url('/admin/payments/manual'))
               ->attributes(['class' => 'form-horizontal'])->open()); ?>

            <input type="hidden" name="user_id" value="<?php echo e($user->id); ?>">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Subscription Plan *</label>
                            <select name="plan_id" class="form-control" required>
                                <option value="">Select Plan</option>
                                <?php $__currentLoopData = \App\SubscriptionPlan::where('status', '1')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($plan->id); ?>"><?php echo e($plan->plan_name); ?> - <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e($plan->plan_price); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Payment Amount *</label>
                            <input type="number" name="payment_amount" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Payment Gateway *</label>
                            <select name="gateway" class="form-control" required>
                                <option value="">Select Gateway</option>
                                <option value="Manual">Manual</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash</option>
                                <option value="Check">Check</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Payment ID/Reference *</label>
                            <input type="text" name="payment_id" class="form-control" placeholder="Enter payment reference" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="description" class="form-control" placeholder="Payment description">
                </div>
                <div class="form-group">
                    <label>Admin Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Add any notes about this payment..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add Payment</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
            <?php echo e(html()->form()->close()); ?>

        </div>
    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.admin_app", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/admin/pages/users/history.blade.php ENDPATH**/ ?>