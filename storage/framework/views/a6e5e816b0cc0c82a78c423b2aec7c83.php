<?php if(Auth::check() and getcong('recaptcha_on_contact_us')): ?>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script>
        function submitForm() {
            var response = grecaptcha.getResponse();
            if (response.length == 0) {
                document.getElementById('g-recaptcha-error').innerHTML =
                    '<span style="color:red;">This field is required.</span>';
                return false;
            }

            return true;
        }

        function verifyCaptcha() {
            document.getElementById('g-recaptcha-error').innerHTML = '';
        }
    </script>
<?php endif; ?>

<div class="col-xl-4 order-xl-12 order-xl-1 order-1">
    <div id="list-sidebar" class="sidebar-right mt-30">
        <?php if(isset($owner_id) || isset($user_id)): ?>
            <?php $ownerToUse = isset($owner_id) ? $owner_id : (isset($user_id) ? $user_id : null); ?>
            <?php if($ownerToUse): ?>
                <?php
                    $ownerName = get_user_info($ownerToUse, 'name');
                    $ownerEmail = get_user_info($ownerToUse, 'email');
                    $ownerPhone = get_user_info($ownerToUse, 'phone');
                    $ownerImage = get_user_info($ownerToUse, 'user_image');
                    $memberSince = get_user_info($ownerToUse, 'created_at');
                    $listingsCount = \App\Property::where('user_id', $ownerToUse)->count();
                ?>
                
                <!-- Phone Verification Modal -->
                <div class="modal fade" id="phoneVerificationModal" tabindex="-1" role="dialog" aria-labelledby="phoneVerificationModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="phoneVerificationModalLabel">Verify Your Phone Number</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="phoneInputSection">
                                    <p>Please enter your phone number to view the agent's contact information.</p>
                                    <div class="form-group">
                                        <label for="phoneNumber">Phone Number (with country code)</label>
                                        <input type="tel" class="form-control" id="phoneNumber" placeholder="e.g., +1234567890" required>
                                        <small class="form-text text-muted">We'll send you a verification code via SMS</small>
                                    </div>
                                    <div id="phoneError" class="text-danger mb-3"></div>
                                </div>
                                
                                <div id="otpSection" style="display: none;">
                                    <p>We've sent a verification code to <span id="phoneNumberDisplay"></span></p>
                                    <div class="form-group">
                                        <label for="verificationCode">Enter Verification Code</label>
                                        <input type="text" class="form-control" id="verificationCode" maxlength="6" placeholder="Enter 6-digit code">
                                        <small class="form-text text-muted">Didn't receive a code? <a href="#" id="resendOtp">Resend</a></small>
                                    </div>
                                    <div id="otpError" class="text-danger mb-3"></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" id="sendOtpBtn">Send Verification Code</button>
                                <button type="button" class="btn btn-success" id="verifyOtpBtn" style="display: none;">Verify</button>
                            </div>
                        </div>
                    </div>
                </div>
                
               
                <div class="widget">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <?php if(!empty($ownerImage) && file_exists(public_path('upload/' . $ownerImage))): ?>
                                        <img src="<?php echo e(URL::to('upload/' . $ownerImage)); ?>" alt="user" class="rounded-circle" style="width:64px;height:64px;object-fit:cover;">
                                    <?php else: ?>
                                        <img src="<?php echo e(URL::to('site_assets/images/user-default.jpg')); ?>" alt="user" class="rounded-circle" style="width:64px;height:64px;object-fit:cover;">
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h5 class="mb-1"><?php echo e($ownerName); ?></h5>
                                    <div class="text-muted small">Member since <?php echo e($memberSince ? \Carbon\Carbon::parse($memberSince)->format('M Y') : 'N/A'); ?></div>
                                    <div class="text-muted small">Listings: <?php echo e($listingsCount); ?></div>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex flex-column">
                                <!--<?php if(!empty($ownerEmail)): ?>-->
                                <!--    <a href="mailto:<?php echo e($ownerEmail); ?>" class="btn btn-light mb-2"><i class="fa fa-envelope"></i> Email</a>-->
                                <!--<?php endif; ?>-->
                                <?php if(!empty($ownerPhone)): ?>
                                    <!-- Phone Verification Section -->
                                    <div class="mb-3">
                                        <!-- View Phone Button -->
                                        <button type="button" class="btn btn-light w-100 mb-2" id="viewPhoneBtn" data-owner-id="<?php echo e($ownerToUse); ?>">
                                            <i class="fa fa-phone mr-2"></i> View Phone Number
                                        </button>
                                        
                                        <!-- Phone Number Display (Initially Hidden) -->
                                        <div id="phoneNumberContainer" class="border rounded p-3 bg-light" style="display: none;">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="text-muted small d-block">Agent's Contact</span>
                                                    <div class="d-flex align-items-center">
                                                        <i class="fa fa-phone text-success mr-2"></i>
                                                        <span id="displayPhoneNumber" class="font-weight-bold"></span>
                                                    </div>
                                                </div>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-success" id="copyPhoneBtn" data-toggle="tooltip" title="Copy to clipboard">
                                                        <i class="fa fa-copy"></i>
                                                    </button>
                                                    <a href="#" class="btn btn-sm btn-outline-primary" id="whatsappBtn" target="_blank" style="display: none;" data-toggle="tooltip" title="Chat on WhatsApp">
                                                        <i class="fa fa-whatsapp"></i>
                                                    </a>
                                                    <a href="#" class="btn btn-sm btn-outline-info" id="callPhoneBtn" data-toggle="tooltip" title="Call">
                                                        <i class="fa fa-phone"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="text-muted small mt-2">
                                                <i class="fa fa-info-circle"></i> This number is verified and secure
                                            </div>
                                            <a href="#" id="hiddenCallLink" style="display:none;"></a>
                                        </div>
                                        <script>
                                            $(document).on('click', '#callPhoneBtn', function(e) {
                                                e.preventDefault();
                                                var phone = $('#displayPhoneNumber').text().trim();
                                                if (phone) {
                                                    var telLink = 'tel:' + phone.replace(/[^+\d]/g, '');
                                                    window.location.href = telLink;
                                                }
                                            });
                                        </script>
                                    </div>
                                <?php endif; ?>
                                <!--<a href="<?php echo e(URL::to('properties/owner/' . $ownerToUse)); ?>" class="btn vfx7"><i class="fa fa-user"></i> View Profile & Listings</a>-->
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="widget">
            <h3 class="widget-title"><?php echo e(trans('words.latest_property')); ?></h3>

            <?php $__currentLoopData = $latest_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $latest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row recent-list">
                    <div class="col-lg-5 col-4">
                        <div class="entry-img">
                            <a href="<?php echo e(URL::to('properties/' . $latest->slug . '/' . $latest->id)); ?>"
                                title="stripslashes($latest->title)">
                                <img src="<?php echo e(\URL::to('/' . $latest->image)); ?>" alt="latest"
                                    title="<?php echo e(stripslashes($latest->title)); ?>">
                            </a>

                            <?php if($latest->purpose == 'Rent'): ?>
                                <span><?php echo e(trans('words.rent')); ?></span>
                            <?php else: ?>
                                <span><?php echo e(trans('words.sale')); ?></span>
                            <?php endif; ?>

                        </div>
                    </div>
                    <div class="col-lg-7 col-8 no-pad-left">
                        <div class="entry-text">
                            <p class="text-tlt"><?php echo e($latest->types->type_name); ?></p>
                            <h4 class="entry-title"><a
                                    href="<?php echo e(URL::to('properties/' . $latest->slug . '/' . $latest->id)); ?>"
                                    title="<?php echo e(stripslashes($latest->title)); ?>"><?php echo e(Str::limit(stripslashes($latest->title), 20)); ?></a>
                            </h4>
                            <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                <p>
                                    <?php if(isset($latest->locations->name) and $latest->locations->name != ''): ?>
                                        <?php echo e($latest->locations->name); ?>

                                    <?php else: ?>
                                        <?php echo e(Str::limit(stripslashes($latest->address), 20)); ?>

                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="vfx-trend-open-price">
                                <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($latest->price)); ?>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if(get_web_banner('sidebar') != ''): ?>
            <div class="sidebar">
                <div class="add_banner_section">
                    <div class="col-md-12">

                        <?php echo stripslashes(get_web_banner('sidebar')); ?>


                    </div>
                </div>
            </div>
        <?php endif; ?>


    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    let phoneNumber = '';
    const ownerId = $('#viewPhoneBtn').data('owner-id');
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Show phone verification modal
    $('#viewPhoneBtn').on('click', function() {
        // Check if already verified in session storage
        if (sessionStorage.getItem('phoneVerified_' + ownerId) === 'true') {
            const savedPhone = sessionStorage.getItem('verifiedPhone_' + ownerId);
            if (savedPhone) {
                showPhoneNumber(savedPhone);
                return;
            }
        }
        // Show verification modal if not verified
        $('#phoneVerificationModal').modal('show');
    });
    
    // Send OTP
    $('#sendOtpBtn').on('click', function() {
        phoneNumber = $('#phoneNumber').val().trim();
        
        if (!phoneNumber) {
            showAlert('Please enter a valid phone number', 'danger', '#phoneError');
            return;
        }
        
        // Show loading
        const $btn = $(this);
        const btnText = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');
        
        // Send OTP request
        $.ajax({
            url: '<?php echo e(url("otp/send")); ?>',
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                to: phoneNumber
            },
            success: function(response) {
                if (response.success) {
                    // Show OTP input
                    $('#phoneInputSection').hide();
                    $('#otpSection').show();
                    $('#phoneNumberDisplay').text(formatPhoneNumber(phoneNumber));
                    $('#sendOtpBtn').hide();
                    $('#verifyOtpBtn').show();
                    showAlert('Verification code sent successfully!', 'success', '#phoneError');
                } else {
                    showAlert(response.message || 'Failed to send OTP', 'danger', '#phoneError');
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON || {};
                showAlert(error.message || 'An error occurred. Please try again.', 'danger', '#phoneError');
            },
            complete: function() {
                $btn.prop('disabled', false).html(btnText);
            }
        });
    });
    
    // Verify OTP
    $('#verifyOtpBtn').on('click', function() {
        const code = $('#verificationCode').val().trim();
        
        if (!code || code.length !== 6) {
            showAlert('Please enter a valid 6-digit code', 'danger', '#otpError');
            return;
        }
        
        // Show loading
        const $btn = $(this);
        const btnText = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Verifying...');
        
        // Verify OTP
        $.ajax({
            url: '<?php echo e(url("otp/verify")); ?>',
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                to: phoneNumber,
                code: code
            },
            success: function(response) {
                if (response.success) {
                    // Get the owner's phone number after verification
                    $.ajax({
                        url: '<?php echo e(url("properties/reveal-phone")); ?>',
                        type: 'POST',
                        data: {
                            _token: '<?php echo e(csrf_token()); ?>',
                            owner_id: ownerId
                        },
                        success: function(phoneResponse) {
                            if (phoneResponse.success) {
                                // Close modal and show phone number
                                $('#phoneVerificationModal').modal('hide');
                                showPhoneNumber(phoneResponse.phone);
                                
                                // Store in session storage to remember verification
                                sessionStorage.setItem('phoneVerified_' + ownerId, 'true');
                                sessionStorage.setItem('verifiedPhone_' + ownerId, phoneResponse.phone);
                                
                                // Show success message
                                showAlert('Phone number verified successfully!', 'success', '#otpError');
                            } else {
                                showAlert(phoneResponse.message || 'Failed to get phone number', 'danger', '#otpError');
                            }
                        },
                        error: function() {
                            showAlert('Failed to get owner\'s phone number', 'danger', '#otpError');
                        }
                    });
                } else {
                    showAlert(response.message || 'Invalid verification code', 'danger', '#otpError');
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON || {};
                showAlert(error.message || 'An error occurred. Please try again.', 'danger', '#otpError');
            },
            complete: function() {
                $btn.prop('disabled', false).html(btnText);
            }
        });
    });
    
    // Resend OTP
    $('#resendOtp').on('click', function(e) {
        e.preventDefault();
        $('#sendOtpBtn').click();
    });
    
    // Hide phone number
    $('#hidePhoneNumber').on('click', function() {
        $('#phoneNumberContainer').slideUp();
        $('#viewPhoneBtn').show();
    });
    
    // Copy phone number to clipboard
    $('#copyPhoneBtn').on('click', function() {
        const phone = $('#displayPhoneNumber').text().trim();
        navigator.clipboard.writeText(phone).then(function() {
            const $btn = $(this);
            const originalTitle = $btn.attr('data-original-title');
            $btn.attr('data-original-title', 'Copied!').tooltip('show');
            $btn.attr('data-original-title', originalTitle);
            
            // Change icon to checkmark temporarily
            const $icon = $btn.find('i');
            const originalIcon = $icon.attr('class');
            $icon.removeClass().addClass('fa fa-check');
            
            setTimeout(function() {
                $btn.tooltip('hide');
                $icon.removeClass().addClass(originalIcon);
            }, 2000);
        }.bind(this)).catch(function() {
            showAlert('Failed to copy phone number', 'danger', '#phoneNumberContainer');
        });
    });
    
    // Format phone number for display
    function formatPhoneNumber(phone) {
        // Simple formatting - you can enhance this based on your needs
        return phone.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
    }
    
    // Show alert message
    function showAlert(message, type, container) {
        const $alert = $('<div>', {
            class: `alert alert-${type} alert-dismissible fade show`,
            role: 'alert',
            html: `${message}<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>`
        });
        
        $(container).html($alert);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $alert.alert('close');
        }, 5000);
    }
    
    // Show phone number function
    function showPhoneNumber(phone) {
        const formattedPhone = formatPhoneNumber(phone);
        
        // Update phone number display
        $('#displayPhoneNumber').text(formattedPhone);
        
        // Show verification badge
        $('#verificationBadge').show();
        
        // Update WhatsApp button
        const whatsappUrl = `https://wa.me/${phone.replace(/[^0-9]/g, '')}`;
        $('#whatsappBtn').attr('href', whatsappUrl).show();
        
        // Show the container with animation
        $('#phoneNumberContainer').slideDown();
        $('#viewPhoneBtn').hide();
        
        // Update call link
        $('#phoneNumberContainer').find('a[href^="tel:"]').attr('href', 'tel:' + phone);
    }
    
    // Check if already verified in session storage
    if (sessionStorage.getItem('phoneVerified_' + ownerId) === 'true') {
        const savedPhone = sessionStorage.getItem('verifiedPhone_' + ownerId);
        if (savedPhone) {
            showPhoneNumber(savedPhone);
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/dextragr/public_html/floorlocator/resources/views/pages/sidebar_right.blade.php ENDPATH**/ ?>