

<?php $__env->startSection("content"); ?>


  <div class="content-page">
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card-box table-responsive">

              <div class="row">
                <div class="col-md-3">

                  <?php echo e(html()->form('GET', route('admin.herobanner.index'))
    ->attributes(['class' => 'app-search', 'id' => 'search'])->open()); ?>

                  <input type="text" name="s" placeholder="<?php echo e(trans('words.search_by_Banner_name')); ?>" class="form-control">
                  <button type="submit"><i class="fa fa-search"></i></button>
                  <?php echo e(html()->form()->close()); ?>

                </div>
                <div class="col-md-3">
                  <a href="<?php echo e(route('admin.herobanner.create')); ?>"
                    class="btn btn-success btn-md waves-effect waves-light m-b-20 mt-2" data-toggle="tooltip"
                    title="<?php echo e(trans('words.add_banner')); ?>"><i class="fa fa-plus"></i> <?php echo e(trans('words.add_banner')); ?></a>
                </div>
                <div class="col-sm-3">

                </div>
                <!-- <div class="col-md-3">
                  <a href="<?php echo e(URL::to('admin/users/export')); ?>"
                    class="btn btn-info btn-md waves-effect waves-light m-b-20 mt-2 pull-right" data-toggle="tooltip"
                    title="<?php echo e(trans('words.export_user')); ?>"><i class="fa fa-file-excel-o"></i>
                    <?php echo e(trans('words.export_user')); ?></a>
                </div> -->
              </div>

              <?php if(Session::has('flash_message')): ?>
                <div class="alert alert-success">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                  <?php echo e(Session::get('flash_message')); ?>

                </div>
              <?php endif; ?>
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th><?php echo e(trans('words.banner_for')); ?></th>
                      <th><?php echo e(trans('words.banner_name')); ?></th>
                      <th><?php echo e(trans('words.slug')); ?></th>
                      <th><?php echo e(trans('words.small_title')); ?></th>
                      <th><?php echo e(trans('words.main_content')); ?></th>
                      <th><?php echo e(trans('words.bottom_content')); ?></th>
                      <th><?php echo e(trans('words.cost')); ?></th>
                      <th><?php echo e(trans('words.status')); ?></th>
                      <th><?php echo e(trans('words.start_at')); ?></th>
                      <th><?php echo e(trans('words.end_at')); ?></th>
                      <th><?php echo e(trans('words.action')); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr id="post_id_<?php echo e($banner->id); ?>">
                        <td><?php echo e($banner->user ? $banner->user->name : 'N/A'); ?></td>
                        <td><?php echo e($banner->name); ?></td>
                        <td><?php echo e($banner->slug); ?></td>
                        <td><?php echo e($banner->description['small_title'] ?? 'N/A'); ?></td>
                        <td><?php echo e($banner->description['main_content'] ?? 'N/A'); ?></td>
                        <td><?php echo e($banner->description['bottom_content'] ?? 'N/A'); ?></td>
                        <td><?php echo e($banner->cost); ?></td>
                        <td>
                          <?php if($banner->status == 1): ?>
                            <span class="badge badge-success">Active</span>
                          <?php else: ?>
                            <span class="badge badge-danger">Inactive</span>
                          <?php endif; ?>
                        </td>
                        <td><?php echo e($banner->starts_at); ?></td>
                        <td><?php echo e($banner->ends_at); ?></td>
                        <td>

                          <a href="<?php echo e(route('admin.herobanner.edit', $banner->id)); ?>"
                            class="btn btn-icon waves-effect waves-light btn-success m-b-5 m-r-5" data-toggle="tooltip"
                            title="<?php echo e(trans('words.edit')); ?>"> <i class="fa fa-edit"></i> </a>

                          <a href="#" class="btn btn-icon waves-effect waves-light btn-danger m-b-5 data_remove"
                            data-toggle="tooltip" title="<?php echo e(trans('words.remove')); ?>" data-id="<?php echo e($banner->id); ?>"> <i
                              class="fa fa-remove"></i> </a>

                        </td>


                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <nav class="paging_simple_numbers">
                <?php echo $__env->make('admin.pagination', ['paginator' => $banners], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </nav>

            </div>
          </div>
        </div>
      </div>
    </div>
    <?php echo $__env->make("admin.copyright", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>

  <script src="<?php echo e(URL::asset('admin_assets/js/jquery.min.js')); ?>"></script>

  <!-- SweetAlert2 -->
  <script src="<?php echo e(URL::asset('admin_assets/js/sweetalert2@11.js')); ?>"></script>

  <script type="text/javascript">

    $(".data_remove").on('click', function () {

      'use strict';

      var post_id = $(this).data("id");
      var action_name = 'banner_delete';

      Swal.fire({
        title: '<?php echo e(trans('words.dlt_warning')); ?>',
        text: "<?php echo e(trans('words.dlt_warning_text')); ?>",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: '<?php echo e(trans('words.dlt_confirm')); ?>',
        cancelButtonText: "<?php echo e(trans('words.btn_cancel')); ?>",
        background: "#1a2234",
        color: "#fff"

      }).then((result) => {

        if (result.isConfirmed) {

          $.ajax({
            type: 'post',
            url: "<?php echo e(route('admin.herobanner.destroy', '__ID__')); ?>".replace('__ID__', post_id),
            dataType: 'json',
            data: { "_token": "<?php echo e(csrf_token()); ?>", "_method": "DELETE" },
            success: function (res) {

              if (res.status == '1') {
                // Reload the page to reflect the updated data
                location.reload();
                
                Swal.fire({
                  position: 'center',
                  icon: 'success',
                  title: '<?php echo e(trans('words.deleted')); ?>!',
                  showConfirmButton: true,
                  confirmButtonColor: '#10c469',
                  background: "#1a2234",
                  color: "#fff"
                })
              } else if (res.status == '0') {
                Swal.fire({
                  position: 'center',
                  icon: 'error',
                  title: res.message ? res.message : 'Something went wrong!',
                  showConfirmButton: true,
                  confirmButtonColor: '#10c469',
                  background: "#1a2234",
                  color: "#fff"
                })
              }

            }
          });
        }

      })

    });

  </script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.admin_app", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\USER\Documents\Dextra Properties\realestate.dextragroups.com 30-08-2025@3\realestate.dextragroups.com\resources\views/admin/pages/herobanner/hero_banner.blade.php ENDPATH**/ ?>