

<?php $__env->startSection("content"); ?>

 
  <div class="content-page">
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-12">
              <div class="card-box">
                 <div class="row">
                 <div class="col-sm-6">
                      <a href="<?php echo e(URL::to('admin/property')); ?>"><h4 class="header-title m-t-0 m-b-30 text-primary pull-left" style="font-size: 20px;"><i class="fa fa-arrow-left"></i> <?php echo e(trans('words.back')); ?></h4></a>
                 </div>                  
               </div>  
               
               <?php echo e(html()->form('POST', url('/admin/property/add_edit'))
                     ->attributes(['class' => 'form-horizontal', 'id' => 'post_form', 'name' => 'post_form', 'role' => 'form', 'enctype' => 'multipart/form-data'])->open()); ?>

 
                  
                 <input type="hidden" name="id" value="<?php echo e(isset($info->id) ? $info->id : null); ?>">

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.type')); ?>*</label>
                      <div class="col-sm-3">
                            <select class="form-control select2" name="type" id="type">   
                               <option value=""><?php echo e(trans('words.select_type')); ?></option>                            
                              <?php $__currentLoopData = $type_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                                <option value="<?php echo e($type_data->id); ?>" <?php if(isset($info->id) AND $type_data->id==$info->type_id): ?> selected <?php endif; ?>><?php echo e($type_data->type_name); ?></option>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
                            </select>
                      </div>

                      <label class="col-sm-2 col-form-label"><?php echo e(trans('words.purpose')); ?></label>
                      <div class="col-sm-3">
                            <select class="form-control" name="purpose" id="purpose">                               
                                <option value="Sale" <?php if(isset($info->purpose) AND $info->purpose=="Sale"): ?> selected <?php endif; ?>>Sale</option>
                                <option value="Rent" <?php if(isset($info->purpose) AND $info->purpose=="Rent"): ?> selected <?php endif; ?>>Rent</option>
                                                   
                            </select>
                      </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">User*</label>
                    <div class="col-sm-8">
                        <select class="form-control select2" name="user_id" id="user_id">
                            <option value="">Select user</option>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>" <?php if(isset($info->user_id) AND $user->id==$info->user_id): ?> selected <?php endif; ?>><?php echo e($user->name); ?> (<?php echo e($user->email); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                  </div>
 
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.property_title')); ?>*  </label>
                    <div class="col-sm-8">
                      <input type="text" name="title" value="<?php echo e(isset($info->title) ? stripslashes($info->title) : old('title')); ?>" class="form-control">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.description')); ?></label>
                    <div class="col-sm-8">
                    <textarea id="elm1" name="description" class="form-control"><?php echo e(isset($info->description) ? stripslashes($info->description) : null); ?></textarea>
                    </div>
                  </div><br/>
                   

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.phone')); ?></label>
                    <div class="col-sm-3">
                      <input type="text" name="phone" value="<?php echo e(isset($info->phone) ? $info->phone : null); ?>" class="form-control">
                    </div>

                    <label class="col-sm-2 col-form-label"><?php echo e(trans('words.location_text')); ?> *</label>
                      <div class="col-sm-3">
                            <select class="form-control select2" name="location" id="location">   
                               <option value=""><?php echo e(trans('words.select_location')); ?></option>                            
                              <?php $__currentLoopData = $location_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                                <option value="<?php echo e($location_data->id); ?>" <?php if(isset($info->id) AND $location_data->id==$info->location_id): ?> selected <?php endif; ?>><?php echo e($location_data->name); ?></option>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
                            </select>
                      </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">City *</label>
                    <div class="col-sm-3">
                      <select class="form-control select2" name="city_id" id="city_id">
                        <option value="">Select city</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.address')); ?> </label>
                    <div class="col-sm-8 position-relative" style="position:relative;">
                      <input type="text" id="address_input" name="address" value="<?php echo e(isset($info->address) ? stripslashes($info->address) : null); ?>" class="form-control" autocomplete="off">
                      <div id="address_suggestions" class="autocomplete-suggestions" style="display:none;"></div>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.lat_long')); ?>

                    <small class="form-text text-muted">Click on the map to select location or use current location</small> 
                    </label>
                    <div class="col-sm-9">
                      <div class="row">
                        <div class="col-sm-5">
                          <input type="text" name="latitude" id="latitude" value="<?php echo e(isset($info->latitude) ? stripslashes($info->latitude) : null); ?>" class="form-control" placeholder="Latitude" readonly>
                        </div>
                        <div class="col-sm-5">
                          <input type="text" name="longitude" id="longitude" value="<?php echo e(isset($info->longitude) ? stripslashes($info->longitude) : null); ?>" class="form-control" placeholder="Longitude" readonly>    
                        </div>
                        <div class="col-sm-2">
                          <button type="button" id="getCurrentLocation" class="btn btn-info btn-block">
                            <i class="fa fa-location-arrow"></i> Current Location
                          </button>
                        </div>
                      </div>
                      <div id="map" style="height: 400px; width: 100%; margin-top: 10px; border: 1px solid #ddd;"></div>
                    </div>
                  </div>

                    <hr/>
                    <h4 class="m-t-0 m-b-30 header-title" style="font-size: 20px;">Overview</h4>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.bedrooms')); ?></label>
                    <div class="col-sm-3">
                      <input type="text" name="bedrooms" value="<?php echo e(isset($info->bedrooms) ? stripslashes($info->bedrooms) : null); ?>" class="form-control">
                    </div>
                    <label class="col-sm-2 col-form-label"><?php echo e(trans('words.bathrooms')); ?></label>
                    <div class="col-sm-3">
                      <input type="text" name="bathrooms" value="<?php echo e(isset($info->bathrooms) ? stripslashes($info->bathrooms) : null); ?>" class="form-control">
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.area')); ?></label>
                    <div class="col-sm-3">
                      <input type="text" name="area" value="<?php echo e(isset($info->area) ? stripslashes($info->area) : null); ?>" class="form-control">
                    </div>
                    <label class="col-sm-2 col-form-label">Property Expired On</label>
                    <div class="col-sm-3">
                      <input type="date" name="property_expired_on" value="<?php echo e(isset($info->property_expired_on) ? date('Y-m-d', strtotime($info->property_expired_on)) : null); ?>" class="form-control">
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.furnishing')); ?></label>
                    <div class="col-sm-3">
                      <select class="form-control" name="furnishing" id="furnishing">
                      <option value="Unfurnished" <?php if(isset($info->furnishing) AND $info->furnishing=="Unfurnished"): ?> selected <?php endif; ?>>Unfurnished</option>
                      <option value="Semi-Furnished" <?php if(isset($info->furnishing) AND $info->furnishing=="Semi-Furnished"): ?> selected <?php endif; ?>>Semi-Furnished</option>
                      <option value="Furnished" <?php if(isset($info->furnishing) AND $info->furnishing=="Furnished"): ?> selected <?php endif; ?>>Furnished</option>
                      </select>
                    </div>
                    <label class="col-sm-2 col-form-label">Number Of Units</label>
                    <div class="col-sm-3">
                      <input type="number" name="units" value="<?php echo e(isset($info->units) ? $info->units : null); ?>" class="form-control" min="1">
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.price')); ?></label>
                    <div class="col-sm-3">
                      <input type="number" name="price" value="<?php echo e(isset($info->price) ? $info->price : null); ?>" class="form-control" min="1" step="1">
                    </div>
                    <label class="col-sm-2 col-form-label"><?php echo e(trans('words.verified')); ?></label>
                    <div class="col-sm-3">
                      <select class="form-control" name="verified">
                      <option value="NO" <?php if(isset($info->verified) AND $info->verified=="NO"): ?> selected <?php endif; ?>><?php echo e(trans('words.no')); ?></option>
                      <option value="YES" <?php if(isset($info->verified) AND $info->verified=="YES"): ?> selected <?php endif; ?>><?php echo e(trans('words.yes')); ?></option>
                      </select>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.amenities')); ?></label>
                    <div class="col-sm-8">
                      <!-- Hidden input to store selected amenities -->
                      <input type="hidden" name="amenities" id="amenities_input" value="<?php echo e(isset($info->amenities) ? stripslashes($info->amenities) : null); ?>">

                      <!-- Search and filter -->
                      <div class="amenities-search mb-3">
                      <input type="text" id="amenities_search" class="form-control" placeholder="Search amenities..." style="margin-bottom: 10px;">
                      <div class="amenities-filter mb-2">
                        <button type="button" class="btn btn-sm btn-outline-primary filter-btn active" data-category="all">All</button>
                        <button type="button" class="btn btn-sm btn-outline-primary filter-btn" data-category="basic">Basic</button>
                        <button type="button" class="btn btn-sm btn-outline-primary filter-btn" data-category="security">Security</button>
                        <button type="button" class="btn btn-sm btn-outline-primary filter-btn" data-category="entertainment">Entertainment</button>
                        <button type="button" class="btn btn-sm btn-outline-primary filter-btn" data-category="outdoor">Outdoor</button>
                        <button type="button" class="btn btn-sm btn-outline-primary filter-btn" data-category="utilities">Utilities</button>
                      </div>
                      </div>

                      <!-- Selected amenities display -->
                      <div class="selected-amenities mb-3">
                      <label class="form-label">Selected Amenities:</label>
                      <div id="selected_amenities_display" class="selected-amenities-container" style="min-height: 50px; border: 1px solid #ddd; padding: 10px; border-radius: 4px; background-color: #f8f9fa;">
                        <span class="text-muted">No amenities selected</span>
                      </div>
                      </div>

                      <!-- Amenities grid -->
                      <div class="amenities-grid" style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; border-radius: 4px; background-color: #fff;">
                      <div class="row" id="amenities_container">
                        <!-- Amenities will be populated by JavaScript -->
                      </div>
                      </div>

                      <!-- Custom amenity input -->
                      <div class="custom-amenity mt-3">
                      <div class="input-group">
                        <input type="text" id="custom_amenity" class="form-control" placeholder="Add custom amenity...">
                        <div class="input-group-append">
                        <button type="button" class="btn btn-success" id="add_custom_amenity" onclick="return false;">Add</button>
                        </div>
                      </div>
                      </div>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Youtube Video Link</label>
                    <div class="col-sm-8">
                      <input type="text" name="youtube_link" value="<?php echo e(isset($info->youtube_link) ? $info->youtube_link : old('youtube_link')); ?>" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                      <small class="form-text text-muted">Paste the YouTube video URL to embed on the property details page.</small>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.featured_image')); ?>*</label>
                    <div class="col-sm-8">
                      <div class="input-group">
                      <input type="text" name="image" id="image" value="<?php echo e(isset($info->image) ? stripslashes($info->image) : null); ?>" class="form-control" readonly>
                      <div class="input-group-append">
                        <button type="button" class="btn btn-dark waves-effect waves-light popup_selector" data-input="image" data-preview="holder_logo" data-inputid="image">Select</button>
                      </div>
                      </div>
                      <small class="form-text text-muted">(<?php echo e(trans('words.recommended_resolution')); ?> : 800x480, 600x350)</small>
                      <div id="image_holder" style="margin-top:5px;max-height:100px;"></div>
                    </div>
                    </div>

                    <?php if(isset($info->image)): ?>
                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label">&nbsp;</label>
                    <div class="col-sm-8">
                      <img src="<?php echo e(URL::to('/'.$info->image)); ?>" alt="image" class="img-thumbnail" width="140">
                    </div>
                    </div>
                    <?php endif; ?>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.floor_plan_image')); ?></label>
                    <div class="col-sm-8">
                      <div class="input-group">
                      <input type="text" name="floor_plan_image" id="floor_plan_image" value="<?php echo e(isset($info->floor_plan_image) ? stripslashes($info->floor_plan_image) : null); ?>" class="form-control" readonly>
                      <div class="input-group-append">
                        <button type="button" class="btn btn-dark waves-effect waves-light popup_selector" data-input="floor_plan_image" data-preview="holder_logo" data-inputid="floor_plan_image">Select</button>
                      </div>
                      </div>
                      <small class="form-text text-muted">(<?php echo e(trans('words.recommended_resolution')); ?> : 800x480, 600x350)</small>
                      <div id="floor_plan_image_holder" style="margin-top:5px;max-height:100px;"></div>
                    </div>
                    </div>

                    <?php if(isset($info->floor_plan_image)): ?>
                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label">&nbsp;</label>
                    <div class="col-sm-8">
                      <img src="<?php echo e(URL::to('/'.$info->floor_plan_image)); ?>" alt="image" class="img-thumbnail" width="140">
                    </div>
                    </div>
                    <?php endif; ?>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Property Brochure (PDF)</label>
                    <div class="col-sm-8">
                      <input type="file" name="brochure_file" id="brochure_file" class="form-control" accept="application/pdf">
                      <small class="form-text text-muted">Upload property brochure in PDF format (max 20 MB)</small> 
                    </div>
                  </div>

                    <?php if(isset($info->brochure)): ?>
                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label">&nbsp;</label>
                    <div class="col-sm-8">
                      <a href="<?php echo e(URL::to('/'.$info->brochure)); ?>" target="_blank" class="btn btn-info btn-sm">
                      <i class="fa fa-file-pdf-o"></i> View Brochure
                      </a>
                    </div>
                    </div>
                    <?php endif; ?>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.gallery_images')); ?></label>
                    <div class="col-sm-8">
                      <?php if(isset($info->id)): ?>
                      <div class="row">
                      <?php $__currentLoopData = $gallery_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $gallery_img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 col-xl-3 col-lg-4 gallery_block" id="gallery_box<?php echo e($gallery_img->id); ?>">
                        <span title="Delete" class="gall_delete_img">
                          <a href="#" class="image_remove" data-toggle="tooltip" title="<?php echo e(trans('words.remove')); ?>" data-id="<?php echo e($gallery_img->id); ?>"> <i class="fa fa-remove"></i> </a>
                        </span>
                        <img src="<?php echo e(url('/'.$gallery_img->image)); ?>" class="img-thumbnail" alt="gallery" width="140">
                        </div>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </div>
                      <br/>
                      <?php endif; ?>

                      <div class="form-group row">
                      <label class="col-sm-2 col-form-label"><?php echo e(trans('words.image')); ?> 1</label>
                      <div class="col-sm-10">
                        <div class="input-group">
                        <input type="text" name="image_gallery[]" id="image1" value="" class="form-control" readonly>
                        <div class="input-group-append">
                          <button type="button" class="btn btn-dark waves-effect waves-light popup_selector" data-input="image" data-preview="holder_logo" data-inputid="image1">Select</button>
                        </div>
                        </div>
                        <div id="image1_holder" class="gallery_img_item" style="margin-top:5px;max-height:100px;"></div>
                      </div>
                      </div>

                      <div id="dynamicInput"></div>

                      <div class="form-group row">
                      <label class="col-sm-2 col-form-label">&nbsp;</label>
                      <div class="col-sm-10">
                        <button type="button" class="btn btn-success btn-xs" onClick="addInput('dynamicInput');"><?php echo e(trans('words.add_more_image')); ?></button>
                      </div>
                      </div>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo e(trans('words.status')); ?></label>
                    <div class="col-sm-8">
                      <select class="form-control" name="status">
                      <option value="1" <?php if(isset($info->status) AND $info->status==1): ?> selected <?php endif; ?>><?php echo e(trans('words.active')); ?></option>
                      <option value="0" <?php if(isset($info->status) AND $info->status==0): ?> selected <?php endif; ?>><?php echo e(trans('words.inactive')); ?></option>
                      </select>
                    </div>
                    </div>
                    <div class="form-group row">
                    <div class="offset-sm-3 col-sm-9 pl-1">
                      <button type="submit" class="btn btn-primary waves-effect waves-light"> <?php echo e(trans('words.save')); ?></button>
                    </div>
                    </div>
                  <?php echo e(html()->form()->close()); ?>

              </div>
            </div>            
          </div>              
        </div>
      </div>

      <?php echo $__env->make("admin.copyright", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
    
    </div>  

<script type="text/javascript">
    
     
// function to update the file selected by elfinder
function processSelectedFile(filePath, requestingField) {
   
  'use strict';    

    var elfinderUrl = "<?php echo e(URL::to('/')); ?>/";
     
      var target_preview = $('#'+requestingField+'_holder');
      target_preview.html('');
      target_preview.append(
              $('<img>').css('height', '5rem').attr('src', elfinderUrl + filePath.replace(/\\/g,"/"))
            );
      target_preview.trigger('change');
     
    $('#' + requestingField).val(filePath.replace(/\\/g,"/")).trigger('change');
 
}
 
 </script>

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

  <?php
    $errors_html = '';
    if (isset($errors) && is_object($errors) && method_exists($errors, 'all')) {
        $errors_html = '<p>' . implode('<br/>', $errors->all()) . '</p>';
    }
  ?>

  <?php if($errors && is_object($errors) && $errors->any()): ?>
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: '<?php echo $errors_html; ?>',
            showConfirmButton: true,
            confirmButtonColor: '#10c469',
            background:"#1a2234",
            color:"#fff"
           }) 
  <?php endif; ?>
 
  </script>

<script src="<?php echo e(URL::asset('admin_assets/js/jquery.min.js')); ?>"></script>
<script type="text/javascript">
  $(document).ready(function(e) {

    'use strict';    
       
    $("#news_type").change(function(){         
        var type=$("#news_type").val();

        if(type=="Image")
        {   
            $("#gallery_section").show();
            $("#video_section").hide();
        }         
        else
        {
            $("#gallery_section").hide();
            $("#video_section").show();
            $("#url_id_sec").hide();
        }

    });  

    $("#news_video_type").change(function(){         
        var video_type=$("#news_video_type").val();

        if(video_type=="Local")
        {   
            $("#local_id_sec").show();
            $("#url_id_sec").hide();
        }         
        else
        {
            $("#local_id_sec").hide();
            $("#url_id_sec").show();
        }

    }); 

    // Populate cities on load if editing
    var initialLocation = $('#location').val();
    var selectedCity = '<?php echo e(isset($info->city_id) ? $info->city_id : ''); ?>';
    function loadCities(locId, selected){
      var $city = $('#city_id');
      $city.html('<option value="">Select city</option>').trigger('change');
      if(!locId){ return; }
      $.get("<?php echo e(url('admin/cities-by-location')); ?>/"+locId, function(res){
        if(res && res.status==1){
          var opts = '<option value="">Select city</option>';
          (res.cities || []).forEach(function(c){
            var sel = (String(selected)===String(c.id)) ? ' selected' : '';
            opts += '<option value="'+c.id+'"'+sel+'>'+c.name.replace(/&/g,'&amp;').replace(/</g,'&lt;')+'</option>';
          });
          $city.html(opts).trigger('change');
        }
      });
    }
    if(initialLocation){ loadCities(initialLocation, selectedCity); }
    $('#location').on('change', function(){ loadCities($(this).val(), ''); });
    
    // Brochure file size validation (max 20 MB)
    $('#brochure_file').on('change', function(){
      var file = this.files && this.files[0] ? this.files[0] : null;
      if(!file) return;
      var maxBytes = 20 * 1024 * 1024; // 20 MB
      if(file.size > maxBytes){
        // Reset input and alert user
        $(this).val('');
        Swal.fire({
          icon: 'error',
          title: 'File too large',
          text: 'Please upload a PDF up to 20 MB in size.',
          confirmButtonColor: '#10c469',
          background: '#1a2234',
          color: '#fff'
        });
      }
    });
  });
</script>

<script type="text/javascript">
// JavaScript Document
'use strict';    
var counter = 1;
var limit = 50;
function addInput(divName){
     if (counter == limit)  {
          alert("You have reached the limit of adding " + counter + " inputs");
     }
     else {
          var newdiv = document.createElement('div');

          var wall_number=counter+1;

          newdiv.innerHTML ='<div class="form-group row"><label class="col-sm-2 col-form-label"><?php echo e(trans('words.image')); ?> '+wall_number+'</label><div class="col-sm-10"><div class="input-group"><input type="text" name="image_gallery[]" id="image'+wall_number+'" value="" class="form-control" readonly><div class="input-group-append"><button type="button" class="btn btn-dark waves-effect waves-light popup_selector" data-input="image" data-preview="holder_logo'+wall_number+'" data-inputid="image'+wall_number+'">Select</button></div></div><div id="image'+wall_number+'_holder" style="margin-top:5px;max-height:100px;"></div></div></div>';
          document.getElementById(divName).appendChild(newdiv);
          counter++;
     }
}

</script> 

<script type="text/javascript">
  //Single
  $(".image_remove").on('click', function () {      

   'use strict';    
  
  var post_id = $(this).data("id");
  var action_name='gallery_img_delete';

  Swal.fire({
  title: '<?php echo e(trans('words.dlt_warning')); ?>',
  text: "<?php echo e(trans('words.dlt_warning_text')); ?>",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: '<?php echo e(trans('words.dlt_confirm')); ?>',
  cancelButtonText: "<?php echo e(trans('words.btn_cancel')); ?>",
  background:"#1a2234",
  color:"#fff"

}).then((result) => {

  //alert(post_id);

  //alert(JSON.stringify(result));

    if(result.isConfirmed) { 

        $.ajax({
            type: 'post',
            url: "<?php echo e(URL::to('admin/ajax_delete')); ?>",
            dataType: 'json',
            data: {"_token": "<?php echo e(csrf_token()); ?>",id: post_id, action_for: action_name},
            success: function(res) {

              if(res.status=='1')
              {  

                  var selector = "#gallery_box"+post_id;
                    $(selector ).fadeOut(1000);
                    setTimeout(function(){
                            $(selector ).remove()
                        }, 1000);

                  Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: '<?php echo e(trans('words.deleted')); ?>!',
                    showConfirmButton: true,
                    confirmButtonColor: '#10c469',
                    background:"#1a2234",
                    color:"#fff"
                  })
                
              } 
              else
              { 
                Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Something went wrong!',
                        showConfirmButton: true,
                        confirmButtonColor: '#10c469',
                        background:"#1a2234",
                        color:"#fff"
                       })
              }
              
            }
        });
    }
 
})

});  
</script>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map with default location
    var map = L.map('map').setView([0, 0], 2);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Get current coordinates from form or try to get user's location
    var currentLat = parseFloat(document.getElementById('latitude').value) || 0;
    var currentLng = parseFloat(document.getElementById('longitude').value) || 0;
    
    var marker = null;
    
    // If we have existing coordinates, use them
    if (currentLat !== 0 && currentLng !== 0) {
        map.setView([currentLat, currentLng], 13);
        marker = L.marker([currentLat, currentLng]).addTo(map);
    } else {
        // Try to get user's current location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    
                    // Center map on user's location
                    map.setView([lat, lng], 13);
                    
                    // Add marker at user's location
                    marker = L.marker([lat, lng]).addTo(map);
                    
                    // Update form fields with current location
                    document.getElementById('latitude').value = lat.toFixed(6);
                    document.getElementById('longitude').value = lng.toFixed(6);
                },
                function(error) {
                    console.log('Geolocation error:', error);
                    // Fallback to a default location (e.g., center of the country or city)
                    map.setView([40.7128, -74.0060], 10); // New York City as fallback
                }
            );
        } else {
            // Fallback if geolocation is not supported
            map.setView([40.7128, -74.0060], 10); // New York City as fallback
        }
    }
    
    // Add click event to map
    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        
        // Update input fields
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
        
        // Remove existing marker
        if (marker) {
            map.removeLayer(marker);
        }
        
        // Add new marker
        marker = L.marker([lat, lng]).addTo(map);
        // Reverse geocode to fill address
        reverseGeocode(lat, lng);
    });
    
    // Add geocoding functionality
    function geocodeAddress(address) {
        if (!address) return;
        
        // Using Nominatim (OpenStreetMap's geocoding service)
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&limit=1`, { headers: { 'Accept-Language': 'en' }})
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    var lat = parseFloat(data[0].lat);
                    var lng = parseFloat(data[0].lon);
                    
                    map.setView([lat, lng], 13);
                    
                    // Update input fields
                    document.getElementById('latitude').value = lat.toFixed(6);
                    document.getElementById('longitude').value = lng.toFixed(6);
                    
                    // Remove existing marker
                    if (marker) {
                        map.removeLayer(marker);
                    }
                    
                    // Add new marker
                    marker = L.marker([lat, lng]).addTo(map);
                }
            })
            .catch(error => console.error('Geocoding error:', error));
    }
    
    // Debounce helper to respect Nominatim rate limits
    function debounce(fn, delay) {
        let t; return function(...args){ clearTimeout(t); t = setTimeout(() => fn.apply(this, args), delay); };
    }
    
    // Render suggestions list
    function renderSuggestions(results){
        const box = document.getElementById('address_suggestions');
        if(!box) return;
        if(!results || results.length === 0){ box.style.display = 'none'; box.innerHTML=''; return; }
        box.innerHTML = results.map((r, idx) => `
            <div class="autocomplete-suggestion" data-lat="${r.lat}" data-lon="${r.lon}" data-label="${r.display_name.replace(/"/g,'&quot;')}">
                ${r.display_name}
            </div>
        `).join('');
        box.style.display = 'block';
        // attach click handlers
        Array.from(box.querySelectorAll('.autocomplete-suggestion')).forEach(el => {
            el.addEventListener('click', function(){
                const label = this.getAttribute('data-label');
                const lat = parseFloat(this.getAttribute('data-lat'));
                const lon = parseFloat(this.getAttribute('data-lon'));
                const input = document.getElementById('address_input');
                if(input){ input.value = label; }
                document.getElementById('latitude').value = lat.toFixed(6);
                document.getElementById('longitude').value = lon.toFixed(6);
                if(marker){ map.removeLayer(marker); }
                marker = L.marker([lat, lon]).addTo(map);
                map.setView([lat, lon], 15);
                box.style.display = 'none';
                box.innerHTML='';
            });
        });
    }
    
    // Search Nominatim for suggestions
    const searchNominatim = debounce(function(query){
        if(!query || query.trim().length < 3){ renderSuggestions([]); return; }
        const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=8&q=${encodeURIComponent(query)}`;
        fetch(url, { headers: { 'Accept-Language': 'en' }})
            .then(r => r.json())
            .then(data => { renderSuggestions(Array.isArray(data) ? data : []); })
            .catch(() => renderSuggestions([]));
    }, 350);
    
    // Reverse geocode to update address field
    function reverseGeocode(lat, lon){
        const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lon)}&addressdetails=1`;
        fetch(url, { headers: { 'Accept-Language': 'en' }})
            .then(r => r.json())
            .then(data => {
                const label = (data && (data.display_name || '')) || '';
                const input = document.getElementById('address_input');
                if(input && label){ input.value = label; }
            })
            .catch(() => {});
    }
    
    // Address input: autocomplete and geocode on blur
    var addressInput = document.getElementById('address_input');
    if (addressInput) {
        addressInput.addEventListener('input', function(){ searchNominatim(this.value); });
        addressInput.addEventListener('blur', function(){
            setTimeout(function(){
                const box = document.getElementById('address_suggestions');
                if(box){ box.style.display='none'; }
            }, 200);
            if (addressInput.value && addressInput.value.trim()) {
                geocodeAddress(addressInput.value);
            }
        });
        addressInput.addEventListener('focus', function(){
            if(this.value && this.value.trim().length >= 3){ searchNominatim(this.value); }
        });
        // Click outside to close
        document.addEventListener('click', function(e){
            const box = document.getElementById('address_suggestions');
            if(!box) return;
            if(e.target.id !== 'address_input' && !box.contains(e.target)){
                box.style.display='none';
            }
        });
    }
    
    // Add current location button functionality
    var getCurrentLocationBtn = document.getElementById('getCurrentLocation');
    if (getCurrentLocationBtn) {
        getCurrentLocationBtn.addEventListener('click', function() {
            if (navigator.geolocation) {
                getCurrentLocationBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Getting Location...';
                getCurrentLocationBtn.disabled = true;
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;
                        
                        // Center map on user's location
                        map.setView([lat, lng], 13);
                        
                        // Remove existing marker
                        if (marker) {
                            map.removeLayer(marker);
                        }
                        
                        // Add marker at user's location
                        marker = L.marker([lat, lng]).addTo(map);
                        
                        // Update form fields with current location
                        document.getElementById('latitude').value = lat.toFixed(6);
                        document.getElementById('longitude').value = lng.toFixed(6);
                        
                        // Reset button
                        getCurrentLocationBtn.innerHTML = '<i class="fa fa-location-arrow"></i> Current Location';
                        getCurrentLocationBtn.disabled = false;
                    },
                    function(error) {
                        console.log('Geolocation error:', error);
                        alert('Unable to get your current location. Please select manually on the map.');
                        
                        // Reset button
                        getCurrentLocationBtn.innerHTML = '<i class="fa fa-location-arrow"></i> Current Location';
                        getCurrentLocationBtn.disabled = false;
                    }
                );
            } else {
                alert('Geolocation is not supported by this browser.');
            }
        });
    }
});
</script>

<!-- Advanced Amenities Selection JavaScript -->
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
  // Predefined amenities with categories and icons (updated per user's list)
  const amenitiesData = {
    common: [
      { name: 'COMMON AMENITIES (5th floor)', icon: 'fa-building', value: 'COMMON AMENITIES - 5th floor' },
      { name: 'Multipurpose Hall', icon: 'fa-home', value: 'Multipurpose Hall' },
      { name: 'Dining Area', icon: 'fa-utensils', value: 'Dining Area' },
      { name: 'Clinic Area', icon: 'fa-clinic-medical', value: 'Clinic Area' },
      { name: 'Association Room', icon: 'fa-users', value: 'Association Room' },
      { name: 'Basket Ball Hoop', icon: 'fa-basketball-ball', value: 'Basket Ball Hoop' },
      { name: 'CCTV', icon: 'fa-video', value: 'CCTV' }
    ],
    indoor: [
      { name: 'Multi purpose hall with dining', icon: 'fa-tools', value: 'Multi purpose hall with dining' },
      { name: 'Mini Theater', icon: 'fa-film', value: 'Mini Theater' },
      { name: 'Work From Home Area', icon: 'fa-laptop', value: 'Work from home area' },
      { name: 'Learning Center', icon: 'fa-book', value: 'Learning Center' },
      { name: 'Kids Play Area (Indoor)', icon: 'fa-child', value: 'Kids play area (indoor)' },
      { name: 'Yoga Space (Aerobics)', icon: 'fa-child', value: 'Yoga space (aerobics)' },
      { name: 'Indoor Games (Table Tennis, Snooker, Air Hockey, Chess, Carrom)', icon: 'fa-gamepad', value: 'Indoor games' },
      { name: 'Board Game Area', icon: 'fa-chess', value: 'Board game area' },
      { name: 'Guest Room', icon: 'fa-bed', value: 'Guest room' },
      { name: 'Kids Gym', icon: 'fa-child', value: 'Kids gym' },
      { name: 'Toddler Zone', icon: 'fa-baby', value: 'Toddler zone' }
    ],
    outdoor: [
      { name: 'Tennis Court', icon: 'fa-table-tennis', value: 'Tennis Court' },
      { name: 'Volley Ball', icon: 'fa-volleyball-ball', value: 'Volley Ball' },
      { name: 'Pickle Ball', icon: 'fa-volleyball-ball', value: 'Pickle Ball' },
      { name: 'Terrace (Casino)', icon: 'fa-umbrella-beach', value: 'Terrace (Casino)' },
      { name: 'Swing', icon: 'fa-swing', value: 'Swing' },
      { name: 'Pet Park', icon: 'fa-paw', value: 'Pet park' },
      { name: 'Open Amphitheater', icon: 'fa-theater-masks', value: 'Open amphitheater' },
      { name: 'Terrace Barbeque', icon: 'fa-fire', value: 'Terrace barbeque' },
      { name: 'Senior Citizen Area', icon: 'fa-blind', value: 'Senior citizen area' },
      { name: 'Traditional Play Area', icon: 'fa-child', value: 'Traditional play area' },
      { name: 'Cricket Nets in Car Parking', icon: 'fa-cricket', value: 'Cricket nets in car parking' },
      { name: 'Car Parking', icon: 'fa-car', value: 'Car parking' },
      { name: 'EV Charging Point', icon: 'fa-charging-station', value: 'EV Charging Point' },
      { name: 'Outdoor Gym Area', icon: 'fa-dumbbell', value: 'Outdoor gym area' },
      { name: 'Walking Track', icon: 'fa-walking', value: 'Walking track' },
      { name: 'Trampoline', icon: 'fa-bounce', value: 'Trampoline' },
      { name: 'Rock Climbing Wall', icon: 'fa-mountain', value: 'Rock climbing wall' },
      { name: 'Reflexology Pathway', icon: 'fa-walking', value: 'Reflexology pathway' },
      { name: 'Tree Planting', icon: 'fa-tree', value: 'Tree planting' },
      { name: 'Taxi Pickup Point', icon: 'fa-taxi', value: 'Taxi pickup point' },
      { name: 'Tic Tac Toe Court', icon: 'fa-square', value: 'Tic tac toe court' },
      { name: 'Jumbo Chess', icon: 'fa-chess', value: 'Jumbo chess' },
      { name: 'Sandpit with Sand Castle', icon: 'fa-sandwich', value: 'Sandpit with sand castle' },
      { name: 'Maze Garden', icon: 'fa-tree', value: 'Maze garden' }
    ],
    floor_specific: [
      { name: '4th Floor - Swimming Pool (Outdoor - Tent with Pavilion) with Lounge', icon: 'fa-swimmer', value: '4th Floor - Swimming Pool (outdoor)' },
      { name: '4th Floor - Nearby Kids Splash Area', icon: 'fa-water', value: '4th Floor - Kids splash area' },
      { name: '4th Floor - Poolside Lounge Seating', icon: 'fa-chair', value: '4th Floor - Poolside lounge seating' },
      { name: '4th Floor - Association Room 2 (Indoor Gym)', icon: 'fa-dumbbell', value: '4th Floor - Association Room 2 (Indoor Gym)' },
      { name: '4th Floor - Association Room (Half Mini Gym)', icon: 'fa-dumbbell', value: '4th Floor - Association Room (Half Mini Gym)' },
      { name: '4th Floor - Open Terrace', icon: 'fa-umbrella', value: '4th Floor - Open terrace' }
    ],
    services: [
      { name: 'Laundry Services', icon: 'fa-tshirt', value: 'Laundry services' },
      { name: 'Power Backup', icon: 'fa-battery-full', value: 'Power backup' },
      { name: 'Lift', icon: 'fa-elevator', value: 'Lift' },
      { name: 'Covered Car Parking', icon: 'fa-warehouse', value: 'Covered car parking' },
      { name: 'Security Room', icon: 'fa-shield-alt', value: 'Security room' },
      { name: '24/7 Security', icon: 'fa-shield', value: '24/7 Security' },
      { name: 'Fire Fighting Equipment', icon: 'fa-fire-extinguisher', value: 'Fire fighting equipment' },
      { name: 'Rainwater Harvesting', icon: 'fa-water', value: 'Rainwater harvesting' },
      { name: 'Drivers Restroom', icon: 'fa-restroom', value: 'Drivers restroom' },
      { name: 'Vehicle Air Filling Point', icon: 'fa-gas-pump', value: 'Vehicle air filling point' },
      { name: 'Common Area Sensor Light', icon: 'fa-lightbulb', value: 'Common area sensor light' }
    ],
    fun_children: [
      { name: 'Hopscotch', icon: 'fa-child', value: 'Hopscotch' },
      { name: 'Tree House', icon: 'fa-tree', value: 'Tree house' },
      { name: 'Song Bond Wall', icon: 'fa-music', value: 'Song bond wall' },
      { name: 'Shower Area', icon: 'fa-shower', value: 'Shower area' },
      { name: 'Changing Room', icon: 'fa-person-booth', value: 'Changing room' }
    ]
  };
    
    let selectedAmenities = [];
    let currentFilter = 'all';
    let searchTerm = '';
    
    // Initialize amenities
    function initializeAmenities() {
        const existingAmenities = document.getElementById('amenities_input').value;
        if (existingAmenities) {
            selectedAmenities = existingAmenities.split(',').map(a => a.trim()).filter(a => a);
        }
        renderAmenities();
        updateSelectedDisplay();
    }
    
    // Render amenities grid
    function renderAmenities() {
        const container = document.getElementById('amenities_container');
        container.innerHTML = '';
        
        let amenitiesToShow = [];
        
        // Get amenities based on filter
        if (currentFilter === 'all') {
            Object.values(amenitiesData).forEach(category => {
                amenitiesToShow = amenitiesToShow.concat(category);
            });
        } else {
            amenitiesToShow = amenitiesData[currentFilter] || [];
        }
        
        // Filter by search term
        if (searchTerm) {
            amenitiesToShow = amenitiesToShow.filter(amenity => 
                amenity.name.toLowerCase().includes(searchTerm.toLowerCase())
            );
        }
        
        // Render amenities
        amenitiesToShow.forEach(amenity => {
            const isSelected = selectedAmenities.includes(amenity.value);
            const amenityElement = createAmenityElement(amenity, isSelected);
            container.appendChild(amenityElement);
        });
    }
    
    // Create amenity element
    function createAmenityElement(amenity, isSelected) {
        const col = document.createElement('div');
        col.className = 'col-md-4 col-sm-6 mb-2';
        
        const amenityClass = isSelected ? 'amenity-item selected' : 'amenity-item';
        
        col.innerHTML = `
            <div class="${amenityClass}" data-value="${amenity.value}" style="
                padding: 10px;
                border: 1px solid ${isSelected ? '#ef4444' : '#4a5568'};
                border-radius: 5px;
                cursor: pointer;
                transition: all 0.3s;
                background-color: ${isSelected ? '#dc2626' : '#2d3748'};
                color: ${isSelected ? '#ffffff' : '#e2e8f0'};
            " onmouseover="this.style.backgroundColor='${isSelected ? '#dc2626' : '#4a5568'}'" onmouseout="this.style.backgroundColor='${isSelected ? '#dc2626' : '#2d3748'}'">
                <div class="d-flex align-items-center">
                    <i class="fa ${amenity.icon} mr-2" style="color: ${isSelected ? '#ffffff' : '#a0aec0'};"></i>
                    <span style="font-size: 14px; color: ${isSelected ? '#ffffff' : '#e2e8f0'};">
                        ${amenity.name}
                    </span>
                    ${isSelected ? '<i class="fa fa-check ml-auto" style="color: #10b981;"></i>' : ''}
                </div>
            </div>
        `;
        
        // Add click event
        col.querySelector('.amenity-item').addEventListener('click', function() {
            toggleAmenity(amenity.value);
        });
        
        return col;
    }
    
    // Toggle amenity selection
    function toggleAmenity(value) {
        const index = selectedAmenities.indexOf(value);
        if (index > -1) {
            selectedAmenities.splice(index, 1);
        } else {
            selectedAmenities.push(value);
        }
        
        // Update hidden input
        document.getElementById('amenities_input').value = selectedAmenities.join(',');
        
        // Re-render amenities and selected display
        renderAmenities();
        updateSelectedDisplay();
    }
    
    // Update selected amenities display
    function updateSelectedDisplay() {
        const display = document.getElementById('selected_amenities_display');
        
        if (selectedAmenities.length === 0) {
            display.innerHTML = '<span class="text-muted" style="color: #a0aec0;">No amenities selected</span>';
            return;
        }
        
        display.innerHTML = selectedAmenities.map(amenity => `
            <span class="badge badge-primary mr-2 mb-2" style="font-size: 12px; padding: 5px 10px; background-color: #dc2626; color: #ffffff; border: 1px solid #ef4444;">
                ${amenity}
                <i class="fa fa-times ml-1" style="cursor: pointer; color: #ffffff;" onclick="removeAmenity('${amenity}')"></i>
            </span>
        `).join('');
    }
    
    // Remove amenity from selected
    window.removeAmenity = function(value) {
        const index = selectedAmenities.indexOf(value);
        if (index > -1) {
            selectedAmenities.splice(index, 1);
            document.getElementById('amenities_input').value = selectedAmenities.join(',');
            renderAmenities();
            updateSelectedDisplay();
        }
    };
    
    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            currentFilter = this.dataset.category;
            renderAmenities();
        });
    });
    
    // Search functionality
    document.getElementById('amenities_search').addEventListener('input', function() {
        searchTerm = this.value;
        renderAmenities();
    });
    
    // Custom amenity addition
    document.getElementById('add_custom_amenity').addEventListener('click', function(e) {
        e.preventDefault(); // Prevent form submission
        e.stopPropagation(); // Stop event bubbling
        
        const customInput = document.getElementById('custom_amenity');
        const value = customInput.value.trim();
        
        if (value && !selectedAmenities.includes(value)) {
            selectedAmenities.push(value);
            document.getElementById('amenities_input').value = selectedAmenities.join(',');
            customInput.value = '';
            updateSelectedDisplay();
        }
    });
    
    // Allow Enter key for custom amenity
    document.getElementById('custom_amenity').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault(); // Prevent form submission
            e.stopPropagation(); // Stop event bubbling
            document.getElementById('add_custom_amenity').click();
        }
    });
    
    // Initialize on page load
    initializeAmenities();
});
</script>

<style>
/* Dark Theme with Red Buttons for Amenities */
.amenity-item {
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
    color: #e2e8f0 !important;
    transition: all 0.3s ease;
}

.amenity-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    background-color: #4a5568 !important;
    border-color: #dc2626 !important;
}

.amenity-item.selected {
    background-color: #dc2626 !important;
    border-color: #ef4444 !important;
    color: #ffffff !important;
}

.amenity-item.selected:hover {
    background-color: #dc2626 !important;
    border-color: #f87171 !important;
}

.amenity-item i {
    color: #a0aec0 !important;
}

.amenity-item.selected i {
    color: #ffffff !important;
}

.amenity-item.selected .fa-check {
    color: #10b981 !important;
}

.selected-amenities-container {
    min-height: 50px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
    color: #e2e8f0 !important;
}

.amenities-grid {
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
}

.amenities-search input {
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
    color: #e2e8f0 !important;
}

.amenities-search input:focus {
    background-color: #2d3748 !important;
    border-color: #dc2626 !important;
    color: #e2e8f0 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.25);
}

.amenities-search input::placeholder {
    color: #a0aec0 !important;
}

.amenities-filter .btn {
    margin-right: 5px;
    margin-bottom: 5px;
    background-color: #4a5568 !important;
    border-color: #4a5568 !important;
    color: #e2e8f0 !important;
}

.amenities-filter .btn:hover {
    background-color: #2d3748 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
}

.amenities-filter .btn.active {
    background-color: #dc2626 !important;
    color: #ffffff !important;
    border-color: #ef4444 !important;
}

.custom-amenity input {
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
    color: #e2e8f0 !important;
}

.custom-amenity input:focus {
    background-color: #2d3748 !important;
    border-color: #dc2626 !important;
    color: #e2e8f0 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.25);
}

.custom-amenity input::placeholder {
    color: #a0aec0 !important;
}

.custom-amenity .btn-success {
    background-color: #dc2626 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
}

.custom-amenity .btn-success:hover {
    background-color: #b91c1c !important;
    border-color: #b91c1c !important;
}

.badge-primary {
    background-color: #dc2626 !important;
    color: #ffffff !important;
    border: 1px solid #ef4444 !important;
}

.badge-primary .fa-times {
    color: #ffffff !important;
}

.text-muted {
    color: #a0aec0 !important;
}

/* Dark theme for form labels */
.form-label {
    color: #e2e8f0 !important;
}

/* Dark theme for the amenities section background */
.amenities-section {
    background-color: #1a202c !important;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

/* Scrollbar styling for dark theme */
.amenities-grid::-webkit-scrollbar {
    width: 8px;
}

.amenities-grid::-webkit-scrollbar-track {
    background: #2d3748;
    border-radius: 4px;
}

.amenities-grid::-webkit-scrollbar-thumb {
    background: #4a5568;
    border-radius: 4px;
}

.amenities-grid::-webkit-scrollbar-thumb:hover {
    background: #dc2626;
}

/* Red theme enhancements for buttons and selected items */
.amenity-item:hover {
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
}

.amenity-item.selected {
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
}

/* Red glow effect for selected items */
.amenity-item.selected::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #dc2626, #ef4444, #f87171, #ef4444, #dc2626);
    border-radius: 7px;
    z-index: -1;
    opacity: 0.3;
}
 
  /* Address Autocomplete Dropdown */
  #address_suggestions.autocomplete-suggestions {
      position: absolute;
      top: calc(100% + 4px);
      left: 0;
      right: 0;
      width: 100%;
      max-height: 260px;
      overflow-y: auto;
      background: #ffffff;
      border: 1px solid #ced4da;
      border-radius: 0.25rem;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      z-index: 1055; /* above map and form elements */
  }
 
  .autocomplete-suggestion {
      padding: 8px 12px;
      cursor: pointer;
      font-size: 14px;
      color: #1f2937;
      line-height: 1.3;
      border-bottom: 1px solid #f1f5f9;
      background: #ffffff;
  }
 
  .autocomplete-suggestion:last-child {
      border-bottom: none;
  }
 
  .autocomplete-suggestion:hover {
      background: #f8fafc;
  }
</style>

<?php $__env->stopSection(); ?>


<?php echo $__env->make("admin.admin_app", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/admin/pages/property/addedit.blade.php ENDPATH**/ ?>