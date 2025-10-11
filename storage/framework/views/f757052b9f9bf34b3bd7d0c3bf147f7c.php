

<?php $__env->startSection('head_title', isset($info->id) ? trans('words.edit_property') : trans('words.add_property').' | '.getcong('site_name') ); ?>

<?php $__env->startSection('head_url', Request::url()); ?>

<?php $__env->startSection('content'); ?>

<link href="<?php echo e(URL::asset('site_assets/js/bootstrap-tagsinput/dist/bootstrap-tagsinput.css')); ?>" rel="stylesheet" />

<script src="<?php echo e(URL::asset('site_assets/js/tinymce/tinymce.min.js')); ?>"></script>
<style>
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
    z-index: 1055;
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

  .autocomplete-suggestion:last-child { border-bottom: none; }
  .autocomplete-suggestion:hover { background: #f8fafc; }
</style>

  <!--Breadcrumb section starts-->
  <div class="breadcrumb-section bg-xs" style="background-image: url(<?php echo e(URL::asset('site_assets/images/breadcrumb-1.jpg')); ?>)">
    <div class="overlay op-2"></div>
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <div class="breadcrumb-menu">
            <h2><?php echo e(isset($info->id) ? trans('words.edit_property') : trans('words.add_property')); ?> </h2>
            <span><a href="<?php echo e(URL::to('/')); ?>"><?php echo e(trans('words.home')); ?></a></span> <span><?php echo e(isset($info->id) ? trans('words.edit_property') : trans('words.add_property')); ?></span></div>
        </div>
      </div>
    </div>
  </div>
  <!--Breadcrumb section ends--> 

 <!--Add Property section starts-->
 <div class="about-section pt-30 pb-20">
    <div class="container">
      <div class="row">
         <div class="col-lg-10 col-md-10 m-auto">
	     <?php echo e(html()->form('POST', url('/user/property/add_edit'))
                     ->attributes(['class' => '', 'id' => 'property_form', 'name' => 'property_form', 'role' => 'form', 'enctype' => 'multipart/form-data'])->open()); ?>

 

            <input type="hidden" name="id" value="<?php echo e(isset($info->id) ? $info->id : null); ?>">

                
                <div class="mb-4">
                    <div class="d-flex align-items-center p-3" style="background: linear-gradient(90deg,#fff7ed,#fff1f0); border-radius:12px; border:1px solid #ffe5d4;">
                        <div style="flex:0 0 auto; width:56px; height:56px; display:grid; place-items:center; background:#fff; border-radius:10px; box-shadow: 0 4px 12px rgba(216,35,42,0.08);">
                            <i class="fa fa-gift" style="color:#dc3545; font-size:22px;"></i>
                        </div>
                        <div style="flex:1 1 auto; padding-left:14px;">
                            <div style="font-weight:700; color:#2c2c2c; font-size:16px;">Post free for 10 days</div>
                            <div style="color:#6b6b6b; font-size:13px;">Your listing is free for the first 10 days. After that you can keep it live by purchasing a listing plan.</div>
                        </div>
                        <div style="flex:0 0 auto; padding-left:12px;">
                            <a href="<?php echo e(url('pricing')); ?>" class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:8px;padding:8px 12px;font-weight:600;">View Plans</a>
                        </div>
                    </div>
                </div>

                <div class="vfx-dashboard-add-list-wrap">
					<div class="vfx-act-title">
						<h5><?php echo e(trans('words.general_information')); ?> :</h5>
					</div>
					<div class="vfx-dashboard-add-listing">
						<div class="row">
						    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<label><?php echo e(trans('words.type')); ?> *</label>
								<select class="listing-input vfx_hero_form_area_input vfx-custom-select-area" name="type" id="type_id">   
									<option value=""><?php echo e(trans('words.select_type')); ?></option>                            
									<?php $__currentLoopData = $type_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
										<option value="<?php echo e($type_data->id); ?>" <?php if(isset($info->id) AND $type_data->id==$info->type_id): ?> selected <?php endif; ?>><?php echo e($type_data->type_name); ?></option>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
								</select>
							</div>
							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<label><?php echo e(trans('words.purpose')); ?></label>
								 <select class="listing-input vfx_hero_form_area_input vfx-custom-select-area" name="purpose" id="purpose">                               
									<option value="Sale" <?php if(isset($info->purpose) AND $info->purpose=="Sale"): ?> selected <?php endif; ?>>Sale</option>
									<option value="Rent" <?php if(isset($info->purpose) AND $info->purpose=="Rent"): ?> selected <?php endif; ?>>Rent</option>
								 </select>
 							</div>
							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label>Number of Units</label>
									<?php
										$userBusinessType = Auth::check() ? Auth::user()->business_type : 1;
										$isIndividual = $userBusinessType == 1;
									?>
									<input type="number"
										   class="form-control filter-input"
										   name="units"
										   value="<?php echo e($isIndividual ? 1 : (isset($info->units) ? $info->units : null)); ?>"
										   min="1"
										   <?php echo e($isIndividual ? 'readonly' : ''); ?>

										   placeholder="<?php echo e($isIndividual ? 'Fixed to 1 for individual users' : 'Enter number of units'); ?>">
									<?php if($isIndividual): ?>
										<small class="form-text text-muted">Individual users can only list 1 unit at a time</small>
									<?php endif; ?>
								</div>
							</div>
						
							<div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.property_title')); ?> *</label>
									<input type="text" name="title" class="form-control filter-input" value="<?php echo e(isset($info->title) ? stripslashes($info->title) : null); ?>">
								</div>
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.description')); ?> </label>
									<textarea id="description" name="description" class="elm1_editor form-control filter-input"><?php echo e(isset($info->description) ? stripslashes($info->description) : null); ?></textarea>
								</div>
							</div>
							<div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.phone')); ?></label>
                                    <input type="text" name="phone" class="form-control filter-input" value="<?php echo e(isset($info->phone) ? $info->phone : null); ?>">
                                </div>
                                <div class="form-group">
                                    <label><?php echo e(trans('words.select_city')); ?></label>
                                    <select id="city_select" name="city" class="listing-input vfx_hero_form_area_input vfx-custom-select-area">
                                        <option value=""><?php echo e(trans('words.select_city')); ?></option>
                                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $__currentLoopData = $loc->cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($city->id); ?>" data-location-id="<?php echo e($loc->id); ?>" <?php if(isset($info->city_id) AND $info->city_id==$city->id): ?> selected <?php endif; ?>><?php echo e($city->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>YouTube Video Link</label>
                                    <input type="text" name="youtube_link" class="form-control filter-input" value="<?php echo e(isset($info->youtube_link) ? $info->youtube_link : null); ?>" placeholder="Paste YouTube video URL here">
                                </div>
							</div>
							<div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.location_text')); ?> *</label>
                                    <select class="listing-input vfx_hero_form_area_input vfx-custom-select-area" name="location" id="location">   
                                        <option value=""><?php echo e(trans('words.select_location')); ?></option>                            
                                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                                            <option value="<?php echo e($location_data->id); ?>" data-city-ids="<?php echo e(implode(',', $location_data->cities->pluck('id')->toArray())); ?>" <?php if(isset($info->id) AND $location_data->id==$info->location_id): ?> selected <?php endif; ?>><?php echo e($location_data->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
                                    </select>
								</div>
							</div>
							<div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
                                <label><?php echo e(trans('words.address')); ?></label>
                                    <div class="position-relative" style="position:relative;">
                                    <input type="text" id="address_input" name="address" value="<?php echo e(isset($info->address) ? stripslashes($info->address) : null); ?>" class="form-control filter-input" autocomplete="off">
                                    <div id="address_suggestions" class="autocomplete-suggestions" style="display:none;"></div>
                                    </div>
								</div>
							</div>
							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.latitude')); ?> <span><a href="http://www.latlong.net" target="_blank">Find Here!</a></span></label>
									<input type="text" name="latitude" id="latitude" value="<?php echo e(isset($info->latitude) ? stripslashes($info->latitude) : null); ?>" class="form-control filter-input" placeholder="Latitude" readonly>
								</div>
							</div>
							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.longitude')); ?></label>
									<input type="text" name="longitude" id="longitude" value="<?php echo e(isset($info->longitude) ? stripslashes($info->longitude) : null); ?>" class="form-control filter-input" placeholder="Longitude" readonly>
								</div>
							</div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" id="getCurrentLocation" class="btn btn-info btn-block" style="display:block; width:100%;">
                                    <i class="fa fa-location-arrow"></i> Current Location
                                    </button>
                                </div>
                            </div>
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
								<div class="form-group">
									<label>Map Location</label>
									<small class="form-text text-muted">Click on the map to select location or use current location</small>
									<div id="map" style="height: 400px; width: 100%; margin-top: 10px; border: 1px solid #ddd; border-radius: 5px;"></div>
								</div>
							</div>
							
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
								<div class="vfx-act-title mt-15">
									<h5>Overview</h5>
								</div>
							</div>
							
						    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
                                <div class="form-group">
                                    <label><?php echo e(trans('words.bedrooms')); ?></label>
                                    <select class="form-control filter-input" name="bedrooms">
                                        <option value=""><?php echo e(trans('words.select')); ?></option>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?php echo e($i); ?>" <?php if(isset($info->bedrooms) && $info->bedrooms == $i): ?> selected <?php endif; ?>><?php echo e($i); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
                                <div class="form-group">
                                    <label><?php echo e(trans('words.bathrooms')); ?></label>
                                    <select class="form-control filter-input" name="bathrooms">
                                        <option value=""><?php echo e(trans('words.select')); ?></option>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?php echo e($i); ?>" <?php if(isset($info->bathrooms) && $info->bathrooms == $i): ?> selected <?php endif; ?>><?php echo e($i); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

							<!--<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">-->
							<!--	<div class="form-group">-->
							<!--		<label><?php echo e(trans('words.area')); ?></label>-->
							<!--		<input type="number" class="form-control filter-input" name="area" value="<?php echo e(isset($info->area) ? stripslashes($info->area) : null); ?>">-->
							<!--	</div>-->
							<!--</div>-->
							
							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
                                    <div class="form-group">
                                        <label><?php echo e(trans('words.area')); ?></label>
                                        <div class="input-group">
                                            <!-- Visible, readonly display of the chosen range -->
                                            <input type="text" class="form-control filter-input" id="area_display"
                                                name="area"
                                                value="<?php echo e(isset($info->area) ? stripslashes($info->area) : null); ?>"
                                                placeholder="Select area range">
                                            <div class="input-group-append" hidden>
                                                <button type="button" class="btn btn-outline-secondary"
                                                    id="openAreaModalUser">Select</button>
                                            </div>
                                        </div>
                                        <!-- Hidden numeric fields to submit precise values -->
                                        <input type="hidden" name="area_from" id="area_from"
                                            value="<?php echo e(isset($info->area_from) ? $info->area_from : ''); ?>">
                                        <input type="hidden" name="area_to" id="area_to"
                                            value="<?php echo e(isset($info->area_to) ? $info->area_to : ''); ?>">
                                    </div>
                                </div>

							

							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.furnishing')); ?></label>
									<select class="listing-input vfx_hero_form_area_input vfx-custom-select-area" name="furnishing" id="furnishing">                               
										<option value="Unfurnished" <?php if(isset($info->furnishing) AND $info->furnishing=="Unfurnished"): ?> selected <?php endif; ?>>Unfurnished</option>
										<option value="Semi-Furnished" <?php if(isset($info->furnishing) AND $info->furnishing=="Semi-Furnished"): ?> selected <?php endif; ?>>Semi-Furnished</option>
										<option value="Furnished" <?php if(isset($info->furnishing) AND $info->furnishing=="Furnished"): ?> selected <?php endif; ?>>Furnished</option>
									</select> 
								</div>
							</div>

							<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 col-12">
								<label><?php echo e(trans('words.price')); ?></label>
								<input type="number" class="form-control filter-input" name="price" value="<?php echo e(isset($info->price) ? $info->price : null); ?>">
							</div>
							<div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 col-12">
								<div class="form-group">
									<label><?php echo e(trans('words.amenities')); ?></label>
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
												<button type="button" class="btn btn-success btn-sm" id="add_custom_amenity">Add</button>
											</div>
										</div>
									</div>
								</div>
							</div>
							  
							<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 col-12">
								<label><?php echo e(trans('words.featured_image')); ?> * <span>(<?php echo e(trans('words.recommended_resolution')); ?> : 800x480, 600x350)</span></label>
								<div class="fileupload_block">
									<input type="file" name="image" onchange="readURL(this);" id="fileupload" value="<?php echo e(isset($info->image) ? stripslashes($info->image) : null); ?>">
									<div class="fileupload_img">
									
									<?php if(isset($info->image)): ?> 
									<img src="<?php echo e(URL::to('/'.$info->image)); ?>" style="width:150px;height:100px" id="pro_featured_image" alt="landscape">	
									<?php else: ?>
									<img src="<?php echo e(URL::to('/site_assets/images/landscape.jpg')); ?>" style="width:150px;height:100px" id="pro_featured_image" alt="landscape">
									<?php endif; ?>
 
									</div>
								</div>									 
							</div>
							<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 col-12">
								<label><?php echo e(trans('words.floor_plan_image')); ?> <span>(<?php echo e(trans('words.recommended_resolution')); ?> : 800x480, 600x350)</span></label>
								<div class="fileupload_block">
									<input type="file" name="floor_plan_image" onchange="readURLFloor(this);" value="<?php echo e(isset($info->floor_plan_image) ? stripslashes($info->floor_plan_image) : null); ?>">
									<div class="fileupload_img">
									<?php if(isset($info->floor_plan_image)): ?> 
									<img src="<?php echo e(URL::to('/'.$info->floor_plan_image)); ?>" style="width:150px;height:100px" id="pro_floor_plan" alt="landscape">	
									<?php else: ?>
									<img src="<?php echo e(URL::to('/site_assets/images/landscape.jpg')); ?>" style="width:150px;height:100px" id="pro_floor_plan" alt="landscape">
									<?php endif; ?> 
										
									</div> 
								</div>									 
							</div> 
							<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 col-12">
								<label>Upload Brochure <span>(PDF format)</span></label>
								<div class="fileupload_block">
									<input type="file" name="brochure" accept=".pdf" value="<?php echo e(isset($info->brochure) ? stripslashes($info->brochure) : null); ?>">
									<div class="fileupload_img">
									<?php if(isset($info->brochure)): ?> 
									<a href="<?php echo e(URL::to('/'.$info->brochure)); ?>" target="_blank" class="btn btn-info btn-sm">
										<i class="fa fa-file-pdf-o"></i> <?php echo e(trans('words.view_brochure')); ?>

									</a>
									<?php else: ?>
									<img src="<?php echo e(URL::to('/site_assets/images/pdf-icon.png')); ?>" style="width:150px;height:100px" alt="PDF">
									<?php endif; ?> 
									</div> 
								</div>									 
							</div> 
							
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
							<div class="vfx-act-title mt-15">
								<h5><?php echo e(trans('words.gallery_images')); ?></h5>
							</div>
						</div>

						<?php if(isset($info->id)): ?>
						<div class="gallery_item col-md-12 mb-15">	
							<div class="row">
								<?php $__currentLoopData = $gallery_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $gallery_img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<div class="col-lg-2 col-md-3 col-sm-3 col-xs-4 col-6 gallery_block" id="gallery_box<?php echo e($gallery_img->id); ?>">
									<span title="Delete" class="gall_delete_img">
									<a href="#" class="image_remove" data-toggle="tooltip" title="<?php echo e(trans('words.remove')); ?>" data-id="<?php echo e($gallery_img->id); ?>"> <i class="fa fa-remove"></i> </a>
									</span>
									<img src="<?php echo e(url('/'.$gallery_img->image)); ?>" class="img-thumbnail" alt="gallery" width="140">
								</div> 
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>        
										
							</div>
						</div>	
							
						<br/>
						<?php endif; ?> 
						 
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
								<label><?php echo e(trans('words.image')); ?> 1</label>
								<div class="fileupload_block">
									<input type="file" name="image_gallery[]">								 
								</div>									 
							</div>
							
							<div id="dynamicInput"></div>
							
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
								<button type="button" class="btn btn-success btn-xs" onClick="addInput('dynamicInput');"><?php echo e(trans('words.add_more_image')); ?></button>
							</div>
							 
                            
                            <div class="col-md-12 text-right sm-left">
                                <button class="btn vfx3" type="submit"><?php echo e(trans('words.submit')); ?></button>
                            </div>
						</div>
					</div>
				</div>
				 
				  
				<?php echo e(html()->form()->close()); ?>

         </div>
      </div>
    </div>
  </div>
  <!--Add Property section ends--> 

 
  
<!-- Scroll to top starts--> 
<span class="vfx-scroll-top-btn"><i class="lnr lnr-arrow-up"></i></span> 
<!-- Scroll to top ends--> 
</div>
<!--Page Wrapper ends--> 
 
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="<?php echo e(URL::asset('site_assets/js/jquery.min.js')); ?>"></script>

<script src="<?php echo e(URL::asset('site_assets/js/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js')); ?>" type="text/javascript"></script>


<script type="text/javascript">
    $(document).ready(function () {	
    'use strict';	
        if ($(".elm1_editor").length > 0) {
            tinymce.init({
            selector: "textarea.elm1_editor",           
            height: 300,
            plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor",
            style_formats: [
                { title: 'Bold text', inline: 'b' },
                { title: 'Red text', inline: 'span', styles: { color: '#ff0000' } },
                { title: 'Red header', block: 'h1', styles: { color: '#ff0000' } },
                { title: 'Example 1', inline: 'span', classes: 'example1' },
                { title: 'Example 2', inline: 'span', classes: 'example2' },
                { title: 'Table styles' },
                { title: 'Table row 1', selector: 'tr', classes: 'tablerow1' }
            ]
            });
        }
    });
</script>

<script type="text/javascript">
    'use strict';
    <?php if(Session::has('flash_message')): ?>     

    document.addEventListener('DOMContentLoaded', function() {
        // Filter locations based on selected city
        const citySelect = document.getElementById('city_select');
        const locationSelect = document.getElementById('location');

        if(citySelect && locationSelect){
            citySelect.addEventListener('change', function(){
                const selectedCity = this.value;

                // If a city is selected, find its parent location via data-location-id
                const selectedOption = this.options[this.selectedIndex];
                const locationId = selectedOption ? selectedOption.getAttribute('data-location-id') : null;

                // If locationId found, set location select to that; otherwise clear selection
                if(locationId){
                    locationSelect.value = locationId;
                }
            });

            // When location changes, try to set the city if possible
            locationSelect.addEventListener('change', function(){
                const opt = this.options[this.selectedIndex];
                if(!opt) return;

                const cityIds = opt.getAttribute('data-city-ids');
                if(cityIds){
                    // If editing and city already set, keep it; otherwise pick first city of this location
                    const currentCity = citySelect.value;
                    if(!currentCity){
                        const firstCity = cityIds.split(',')[0];
                        if(firstCity) citySelect.value = firstCity;
                    }
                }
            });

        }
    });
 
    const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: false,         
    })
</script>
<?php endif; ?>
<script>
    
    function readURL(input) {
        'use strict';
        if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $("#pro_featured_image").attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
        }
    }
    function readURLFloor(input) {
        'use strict';
        if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $("#pro_floor_plan").attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<!-- Area Range Modal for User Add/Edit -->
    <div class="modal fade" id="areaRangeModalUser" tabindex="-1" role="dialog"
        aria-labelledby="areaRangeModalUserLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="areaRangeModalUserLabel">Select Area Range (sqft)</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">From (sqft)</label>
                        <div class="col-sm-8">
                            <input type="number" id="modal_area_from_user" class="form-control" min="0"
                                step="1" placeholder="e.g. 500">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">To (sqft)</label>
                        <div class="col-sm-8">
                            <input type="number" id="modal_area_to_user" class="form-control" min="0"
                                step="1" placeholder="e.g. 1200">
                        </div>
                    </div>
                    <div id="area_modal_alert_user" class="alert alert-danger d-none" role="alert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveAreaRangeUser">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function showAreaModalUser() {
                var from = document.getElementById('area_from').value || '';
                var to = document.getElementById('area_to').value || '';
                document.getElementById('modal_area_from_user').value = from;
                document.getElementById('modal_area_to_user').value = to;
                document.getElementById('area_modal_alert_user').classList.add('d-none');
                document.getElementById('area_modal_alert_user').innerText = '';
                $('#areaRangeModalUser').modal('show');
            }

            function formatAreaDisplay(from, to) {
                if (!from && !to) return '';
                if (from && !to) return from;
                if (!from && to) return 'Up to ' + to;
                return from + ' - ' + to;
            }

            document.getElementById('openAreaModalUser').addEventListener('click', function() {
                showAreaModalUser();
            });

            document.getElementById('area_display').addEventListener('click', function() {
                showAreaModalUser();
            });

            document.getElementById('saveAreaRangeUser').addEventListener('click', function() {
                var from = document.getElementById('modal_area_from_user').value;
                var to = document.getElementById('modal_area_to_user').value;

                var fromNum = from !== '' ? parseInt(from, 10) : null;
                var toNum = to !== '' ? parseInt(to, 10) : null;

                if (fromNum !== null && toNum !== null && fromNum > toNum) {
                    var alertEl = document.getElementById('area_modal_alert_user');
                    alertEl.classList.remove('d-none');
                    alertEl.innerText = '"From" value must be less than or equal to "To" value.';
                    return;
                }

                document.getElementById('area_from').value = fromNum !== null ? fromNum : '';
                document.getElementById('area_to').value = toNum !== null ? toNum : '';

                var display = formatAreaDisplay(fromNum, toNum);
                document.getElementById('area_display').value = display;

                $('#areaRangeModalUser').modal('hide');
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

            newdiv.className = "col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12";

            var wall_number=counter+1;

            newdiv.innerHTML ='<label><?php echo e(trans('words.image')); ?> '+wall_number+'</label><div class="fileupload_block"><input type="file" name="image_gallery[]"></div>';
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

    if(result.isConfirmed) { 

        $.ajax({
            type: 'post',
            url: "<?php echo e(URL::to('ajax_actions')); ?>",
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
                    border: 1px solid ${isSelected ? '#dc3545' : '#e3e6f0'};
                    border-radius: 5px;
                    cursor: pointer;
                    transition: all 0.3s;
                    background-color: ${isSelected ? '#dc3545' : '#fff'};
                    color: ${isSelected ? '#ffffff' : '#374151'};
                " onmouseover="this.style.backgroundColor='${isSelected ? '#c82333' : '#f8f9fa'}'" onmouseout="this.style.backgroundColor='${isSelected ? '#dc3545' : '#fff'}'">
                    <div class="d-flex align-items-center">
                        <i class="fa ${amenity.icon} mr-2" style="color: ${isSelected ? '#ffffff' : '#9ca3af'};"></i>
                        <span style="font-size: 14px; color: ${isSelected ? '#ffffff' : '#374151'};">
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
                display.innerHTML = '<span class="text-muted">No amenities selected</span>';
                return;
            }

            display.innerHTML = selectedAmenities.map(amenity => `
                <span class="badge badge-primary mr-2 mb-2" style="font-size: 12px; padding: 5px 10px; background-color: #dc3545; color: #ffffff; border: 1px solid #bd2130;">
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
            e.preventDefault();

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
                e.preventDefault();
                document.getElementById('add_custom_amenity').click();
            }
        });

        // Initialize the amenities system
        initializeAmenities();
    });
</script>

<!-- Map Integration JavaScript -->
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

                        // Reverse geocode to fill address
                        reverseGeocode(lat, lng);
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

        // Add click event to map
        map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;

        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);

        if (marker) { map.removeLayer(marker); }
        marker = L.marker([lat, lng]).addTo(map);

        // Update address via reverse geocoding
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
        function debounce(fn, delay) { let t; return function(...args){ clearTimeout(t); t = setTimeout(() => fn.apply(this, args), delay); }; }

        // Render suggestions list
        function renderSuggestions(results){
        const box = document.getElementById('address_suggestions');
        if(!box) return;
        if(!results || results.length === 0){ box.style.display = 'none'; box.innerHTML=''; return; }
        box.innerHTML = results.map(r => `
            <div class="autocomplete-suggestion" data-lat="${r.lat}" data-lon="${r.lon}" data-label="${(r.display_name || '').replace(/"/g,'&quot;')}">
            ${r.display_name || ''}
            </div>
        `).join('');
        box.style.display = 'block';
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

                            // Also fill the address by reverse geocoding
                            reverseGeocode(lat, lng);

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

<!-- Business Type Units Logic -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const unitsInput = document.querySelector('input[name="units"]');
        const unitsLabel = unitsInput.closest('.form-group').querySelector('label');
        const unitsHelpText = unitsInput.closest('.form-group').querySelector('small');

        // Get user's business type (this should be passed from the backend)
        <?php if(auth()->guard()->check()): ?>
            const userBusinessType = <?php echo e(Auth::user()->business_type ?? 1); ?>;
        <?php else: ?>
            const userBusinessType = 1;
        <?php endif; ?>

        const isIndividual = userBusinessType === 1;

        // Apply business type logic
        if (isIndividual) {
            unitsInput.value = '1';
            unitsInput.setAttribute('readonly', 'readonly');
            unitsInput.style.backgroundColor = '#f8f9fa';
            unitsInput.style.cursor = 'not-allowed';

            if (unitsHelpText) {
                unitsHelpText.textContent = 'Individual users can only list 1 unit at a time';
                unitsHelpText.style.color = '#6c757d';
            }
        } else {
            // For agents/builders, make it editable
            unitsInput.removeAttribute('readonly');
            unitsInput.style.backgroundColor = '';
            unitsInput.style.cursor = 'text';

            if (unitsHelpText) {
                unitsHelpText.textContent = 'Enter the total number of units in this property';
                unitsHelpText.style.color = '#6c757d';
            }
        }

        // Add visual feedback
        unitsInput.addEventListener('focus', function() {
            if (isIndividual) {
                this.style.borderColor = '#dc3545';
            }
        });

        unitsInput.addEventListener('blur', function() {
            if (isIndividual) {
                this.style.borderColor = '#e3e6f0';
            }
        });

        // Prevent manual input for individual users
        unitsInput.addEventListener('input', function() {
            if (isIndividual) {
                this.value = '1';
            }
        });

        // Add change listener for dynamic updates (if business type changes)
        unitsInput.addEventListener('change', function() {
            if (isIndividual && this.value !== '1') {
                this.value = '1';
            }
        });
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/pages/user/property_addedit.blade.php ENDPATH**/ ?>