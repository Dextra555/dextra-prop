<?php
    // expects: uid (string), context ('property'|'owner'|'profile'), property_id, owner_id, default_tab ('login'|'signup')
    $uid = $uid ?? uniqid('pp_');
    $context = $context ?? 'generic';
    $property_id = $property_id ?? '';
    $owner_id = $owner_id ?? '';
    $default_tab = $default_tab ?? 'login';
    $action = $action ?? 'view_number'; // used to instruct backend what to reveal post verification
?>

<!-- Modern Auth Popup (reusable) -->
<div class="modal fade phone-popup-modal" id="phonePopupModal_<?php echo e($uid); ?>" tabindex="-1" role="dialog" aria-labelledby="phonePopupLabel_<?php echo e($uid); ?>" aria-hidden="true" data-backdrop="static" data-keyboard="false" data-property-id="<?php echo e($property_id ?? ''); ?>" data-owner-id="<?php echo e($owner_id ?? ''); ?>" data-context="<?php echo e($context ?? ''); ?>" data-action="<?php echo e($action); ?>" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius:16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header align-items-center bg-gradient-red py-4 px-5" style="border-top-left-radius: 16px; border-top-right-radius: 16px; background: linear-gradient(135deg, #e63946 0%, #c1121f 100%);">
                <div class="d-flex align-items-center mr-3">
                    <div class="phone-icon bg-white text-danger d-inline-flex align-items-center justify-content-center shadow-sm" style="width:48px;height:48px;border-radius:12px;">
                        <i class="fas fa-phone-alt" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div class="flex-grow-1 pl-3">
                    <h5 class="modal-title mb-1 h5 font-weight-bold text-white" id="phonePopupLabel_<?php echo e($uid); ?>">Welcome to Floor Locator</h5>
                    <small class="text-white-80">Sign in or create an account to continue</small>
                </div>
                <button type="button" class="close ml-3 text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 bg-white">
                <!-- Tab Navigation -->
                <div class="auth-tabs mb-4">
                    <ul class="nav nav-pills nav-fill rounded-pill bg-light p-1" id="authTabs_<?php echo e($uid); ?>" role="tablist" style="border: 1px solid rgba(0,0,0,0.05);">
                        <li class="nav-item">
                            <a class="nav-link rounded-pill <?php echo e($default_tab === 'login' ? 'active' : ''); ?>" id="login-tab-<?php echo e($uid); ?>" data-toggle="tab" href="#login-tab-pane-<?php echo e($uid); ?>" role="tab" aria-controls="login-tab-pane-<?php echo e($uid); ?>" aria-selected="<?php echo e($default_tab === 'login' ? 'true' : 'false'); ?>" style="font-weight: 500; color: #6c757d; transition: all 0.3s ease; padding: 0.5rem 1rem;">
                                Sign In
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill <?php echo e($default_tab === 'signup' ? 'active' : ''); ?>" id="signup-tab-<?php echo e($uid); ?>" data-toggle="tab" href="#signup-tab-pane-<?php echo e($uid); ?>" role="tab" aria-controls="signup-tab-pane-<?php echo e($uid); ?>" aria-selected="<?php echo e($default_tab === 'signup' ? 'true' : 'false'); ?>" style="font-weight: 500; color: #6c757d; transition: all 0.3s ease; padding: 0.5rem 1rem;">
                                Sign Up
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Tab Content -->
                <div class="tab-content" id="authTabsContent_<?php echo e($uid); ?>">
                    <!-- Login Tab -->
                    <div class="tab-pane fade <?php echo e($default_tab === 'login' ? 'show active' : ''); ?>" id="login-tab-pane-<?php echo e($uid); ?>" role="tabpanel" aria-labelledby="login-tab-<?php echo e($uid); ?>">
                        <form id="loginForm_<?php echo e($uid); ?>" class="auth-form" novalidate>
                            <div class="form-group mb-4">
                                <label for="login_phone_<?php echo e($uid); ?>" class="font-weight-600 mb-2 d-block" style="color: #495057; font-size: 0.875rem;">Mobile Number</label>
                                <div class="input-group input-group-lg">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-top-left-radius: 10px; border-bottom-left-radius: 10px; color: #6c757d; font-weight: 500;">+91</span>
                                    </div>
                                    <input type="tel" 
                                           name="phone" 
                                           class="form-control border-left-0" 
                                           id="login_phone_<?php echo e($uid); ?>" 
                                           placeholder="e.g. 9876543210" 
                                           required 
                                           style="border-radius: 0 10px 10px 0; height: 52px; box-shadow: none;"
                                           autocomplete="tel"
                                           inputmode="numeric"
                                           pattern="[0-9]*">
                                </div>
                            </div>

                            <div id="login_otp_section_<?php echo e($uid); ?>" style="display: none;">
                                <div class="form-group mb-3">
                                    <label for="login_otp_<?php echo e($uid); ?>" class="font-weight-600">Verification Code</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control form-control-lg text-center" 
                                               id="login_otp_<?php echo e($uid); ?>" 
                                               placeholder="4-digit code" 
                                               maxlength="4"
                                               style="border-radius:8px;letter-spacing:6px;font-size:1.25rem;">
                                    </div>
                                    <small class="form-text text-muted">We've sent a verification code to your number</small>
                                </div>
                            </div>

                            <div class="form-group mb-3" id="login_actions_<?php echo e($uid); ?>">
                                <button type="button" class="btn btn-danger btn-block" id="login_send_otp_<?php echo e($uid); ?>">
                                    <span class="btn-text">Send Verification Code</span>
                                    <span class="btn-spinner" style="display:none;margin-left:8px">
                                        <i class="fa fa-spinner fa-spin" style="font-size: 0.9rem;"></i>
                                    </span>
                                </button>
                                <button type="button" class="btn btn-danger btn-block btn-lg" id="login_verify_otp_<?php echo e($uid); ?>" style="display: none;">
                                    <span class="btn-text">Sign In</span>
                                    <span class="btn-spinner" style="display:none;margin-left:10px">
                                        <i class="fa fa-spinner fa-spin"></i>
                                    </span>
                                </button>
                            </div>

                            <div class="text-center mb-2" id="login_resend_section_<?php echo e($uid); ?>" style="display: none;">
                                <button type="button" class="btn btn-link text-danger p-0" id="login_resend_otp_<?php echo e($uid); ?>">
                                    Resend Code
                                </button>
                                <div id="login_resend_countdown_<?php echo e($uid); ?>" class="text-muted small mt-1" style="display: none;">
                                    Resend available in <span class="countdown">30</span>s
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Signup Tab -->
                    <div class="tab-pane fade <?php echo e($default_tab === 'signup' ? 'show active' : ''); ?>" id="signup-tab-pane-<?php echo e($uid); ?>" role="tabpanel" aria-labelledby="signup-tab-<?php echo e($uid); ?>">
                        <form id="signupForm_<?php echo e($uid); ?>" class="auth-form" novalidate>
                            <div class="form-group mb-3">
                                <label for="signup_name_<?php echo e($uid); ?>" class="font-weight-600">Full Name</label>
                                <input type="text" 
                                       name="name" 
                                       class="form-control" 
                                       id="signup_name_<?php echo e($uid); ?>" 
                                       placeholder="Your full name" 
                                       required 
                                       style="border-radius:10px; font-size: 0.9rem; padding: 0.6rem 1rem; height: auto;">
                            </div>

                            <div class="form-group mb-4">
                                <label class="d-block mb-2 font-weight-600">I am a</label>
                                <div class="btn-group btn-group-toggle w-100" data-toggle="buttons" style="box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; border: 1px solid #e0e0e0;">
                                    <label class="btn btn-outline-secondary flex-fill text-center py-2 m-0 <?php echo e($default_tab === 'login' || $default_tab === 'signup' ? 'active' : ''); ?>" style="border: none; border-radius: 0;">
                                        <input type="radio" name="user_type" id="user_type_buyer_<?php echo e($uid); ?>" value="buyer" autocomplete="off" checked>
                                        <i class="fa fa-home mr-1"></i> Buyer / Owner
                                    </label>
                                    <div class="divider-vertical" style="width: 1px; background-color: #e0e0e0;"></div>
                                    <label class="btn btn-outline-secondary flex-fill text-center py-2 m-0" style="border: none; border-radius: 0;">
                                        <input type="radio" name="user_type" id="user_type_agent_<?php echo e($uid); ?>" value="agent" autocomplete="off">
                                        <i class="fa fa-briefcase mr-1"></i> Agent / Builder
                                    </label>
                                </div>
                            </div>
                            <style>
                                /* Custom radio button styles */
                                .btn-group-toggle .btn {
                                    transition: all 0.3s ease;
                                    color: #6c757d;
                                    font-weight: 500;
                                    position: relative;
                                    overflow: hidden;
                                }
                                .btn-group-toggle .btn:not(:disabled):not(.disabled) {
                                    cursor: pointer;
                                }
                                .btn-group-toggle .btn.active {
                                    background-color: #e60000;
                                    color: white;
                                    border-color: #e60000;
                                    box-shadow: 0 2px 6px rgba(230, 0, 0, 0.2);
                                }
                                .btn-group-toggle .btn:first-child {
                                    border-top-left-radius: 7px;
                                    border-bottom-left-radius: 7px;
                                }
                                .btn-group-toggle .btn:last-child {
                                    border-top-right-radius: 7px;
                                    border-bottom-right-radius: 7px;
                                }
                                .btn-group-toggle .btn:not(.active):hover {
                                    background-color: #f8f9fa;
                                    color: #e60000;
                                }
                                .btn-group-toggle input[type="radio"] {
                                    position: absolute;
                                    clip: rect(0,0,0,0);
                                    pointer-events: none;
                                }
                            </style>

                            <div class="form-group mb-4">
                                <label for="signup_phone_<?php echo e($uid); ?>" class="font-weight-600 mb-2 d-block" style="color: #495057; font-size: 0.875rem;">Mobile Number</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-top-left-radius: 10px; border-bottom-left-radius: 10px; color: #6c757d; font-weight: 500;">+91</span>
                                    </div>
                                    <input type="tel" 
                                           name="phone" 
                                           class="form-control border-left-0" 
                                           id="signup_phone_<?php echo e($uid); ?>" 
                                           placeholder="e.g. 9876543210" 
                                           required 
                                           style="border-radius: 0 10px 10px 0; height: auto; box-shadow: none; font-size: 0.9rem; padding: 0.6rem 1rem;"
                                           autocomplete="tel"
                                           inputmode="numeric"
                                           pattern="[0-9]*">
                                </div>
                            </div>

                            <div id="signup_otp_section_<?php echo e($uid); ?>" style="display: none;">
                                <div class="form-group mb-3">
                                    <label for="signup_otp_<?php echo e($uid); ?>" class="font-weight-600">Verification Code</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control form-control-lg text-center" 
                                               id="signup_otp_<?php echo e($uid); ?>" 
                                               placeholder="4-digit code" 
                                               maxlength="4"
                                               style="border-radius:8px;letter-spacing:6px;font-size:1.25rem;">
                                    </div>
                                    <small class="form-text text-muted">We've sent a verification code to your number</small>
                                </div>
                            </div>

                            <div class="form-group mb-3" id="signup_actions_<?php echo e($uid); ?>">
                                <button type="button" class="btn btn-danger btn-block" id="signup_send_otp_<?php echo e($uid); ?>" style="font-size: 0.9rem; padding: 0.6rem 1rem;">
                                    <span class="btn-text">Send Verification Code</span>
                                    <span class="btn-spinner" style="display:none;margin-left:8px">
                                        <i class="fa fa-spinner fa-spin" style="font-size: 0.9rem;"></i>
                                    </span>
                                </button>
                                <button type="button" class="btn btn-danger btn-block" id="signup_verify_otp_<?php echo e($uid); ?>" style="display: none; font-size: 0.9rem; padding: 0.6rem 1rem;">
                                    <span class="btn-text">Create Account</span>
                                    <span class="btn-spinner" style="display:none;margin-left:8px">
                                        <i class="fa fa-spinner fa-spin" style="font-size: 0.9rem;"></i>
                                    </span>
                                </button>
                            </div>

                            <div class="text-center mb-2" id="signup_resend_section_<?php echo e($uid); ?>" style="display: none;">
                                <button type="button" class="btn btn-link text-danger p-0" id="signup_resend_otp_<?php echo e($uid); ?>">
                                    Resend Code
                                </button>
                                <div id="signup_resend_countdown_<?php echo e($uid); ?>" class="text-muted small mt-1" style="display: none;">
                                    Resend available in <span class="countdown">30</span>s
                                </div>
                            </div>

                            <div class="form-group form-check mt-3">
                                <input type="checkbox" class="form-check-input" id="terms_agree_<?php echo e($uid); ?>" required>
                                <label class="form-check-label small" for="terms_agree_<?php echo e($uid); ?>">
                                    I agree to the <a href="<?php echo e(URL::to('page/terms')); ?>" target="_blank">Terms of Service</a> and 
                                    <a href="<?php echo e(URL::to('page/privacy')); ?>" target="_blank">Privacy Policy</a>
                                </label>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="auth_response_<?php echo e($uid); ?>" class="auth-response mt-3" role="status" aria-live="polite" style="display:none"></div>
            </div>
            <div class="modal-footer border-0 pt-0 bg-white pb-4 px-5">
                <small class="text-muted">Need help? <a href="<?php echo e(URL::to('page/contact')); ?>" class="text-danger font-weight-500">Contact support</a></small>
            </div>
        </div>
    </div>
</div>

<!-- Phone Reveal Modal -->
<div class="modal fade" id="phoneRevealModal_<?php echo e($uid); ?>" tabindex="-1" aria-labelledby="phoneRevealModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <!-- Header -->
            <div class="modal-header border-0 py-3 px-4" style="background-color:#e63946;">
                <h5 class="modal-title text-white font-weight-bold d-flex align-items-center mb-0">
                    <i class="fas fa-phone-alt mr-2"></i> Contact Seller
                </h5>
                <button type="button" class="close text-white opacity-75" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size:1.5rem;">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body p-4">
                <!-- Phone Display -->
                <div class="text-center mb-4 p-4 rounded-3" style="background:#fff5f5; border:1px solid #f5c2c2;">
                    <div class="text-danger font-weight-semibold mb-1">SELLER CONTACT</div>
                    <i class="fas fa-phone-alt text-danger mb-2" style="font-size:1.2rem;"></i>
                    <h4 id="sellerPhoneNumber_<?php echo e($uid); ?>" class="mt-2 font-monospace text-dark font-weight-bold"></h4>
                </div>

                <!-- 3-in-1 Button Row -->
                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <!-- Call Now -->
                    <a id="callNowBtn_<?php echo e($uid); ?>" href="#"
                       class="btn flex-fill py-2 text-white font-weight-semibold shadow-sm d-flex align-items-center justify-content-center"
                       style="background-color:#e63946; border-radius:50px; min-width:100px; transition:all .25s;">
                        <i class="fas fa-phone-alt mr-2"></i> Call
                    </a>

                    <!-- WhatsApp -->
                    <a id="whatsappBtn_<?php echo e($uid); ?>" href="#"
                       class="btn flex-fill py-2 text-white font-weight-semibold shadow-sm d-flex align-items-center justify-content-center"
                       style="background-color:#25D366; border-radius:50px; min-width:100px; transition:all .25s;">
                        <i class="fab fa-whatsapp mr-2"></i> WhatsApp
                    </a>

                    <!-- Copy -->
                    <button id="copyNumberBtn_<?php echo e($uid); ?>"
                            class="btn flex-fill py-2 font-weight-semibold border d-flex align-items-center justify-content-center text-dark"
                            style="border-color:#e63946; background-color:white; border-radius:50px; min-width:100px; transition:all .25s;">
                        <i class="far fa-copy mr-2 text-danger"></i> Copy
                        <span id="copySuccess_<?php echo e($uid); ?>" class="ml-2 text-success opacity-0 transition-opacity duration-300">
                            <i class="fas fa-check"></i>
                        </span>
                    </button>
                </div>

                <!-- Info -->
                <p class="mt-4 text-center small text-muted">
                    <i class="fas fa-shield-alt text-danger mr-1"></i> Your number remains private and secure
                </p>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/phone-popup.css')); ?>">
    <style>
        /* Modern Red Theme Styles */
        .bg-gradient-red {
            background: linear-gradient(135deg, #e63946 0%, #c1121f 100%) !important;
        }
        
        .text-white-80 {
            color: rgba(255, 255, 255, 0.8) !important;
        }
        
        .nav-pills .nav-link {
            color: #6c757d;
            transition: all 0.3s ease;
        }
        
        .nav-pills .nav-link.active {
            background: #e63946;
            color: white !important;
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.25);
        }
        
        .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #e63946;
            box-shadow: 0 0 0 0.2rem rgba(230, 57, 70, 0.25);
        }
        
        .btn-danger {
            background-color: #e63946;
            border-color: #e63946;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover, .btn-danger:focus {
            background-color: #c1121f;
            border-color: #a50e19;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
        }
        
        .btn-danger:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(230, 57, 70, 0.2);
        }
        
        .btn-link {
            color: #e63946;
            text-decoration: none;
            font-weight: 500;
        }
        
        .btn-link:hover {
            color: #c1121f;
            text-decoration: none;
        }
        /* Header hiding styles */
        header {
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        
        header.header-hidden {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        
        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden;
            padding-right: 0 !important;
        }
        
        /* Ensure modal appears above header */
        .modal {
            z-index: 1060 !important;
        }
        /* Modern red/white theme tweaks (safe inline overrides) */
        .phone-popup-modal .modal-content { background: #fff; }
        .phone-popup-modal .modal-header { border-bottom: 0; }
        .phone-popup-response { min-height: 1.5rem; }
        .font-weight-600 { font-weight: 600; }
        .phone-popup-modal .modal-title { color: #2b2b2b; }
        .phone-popup-modal .phone-icon { box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .phone-popup-modal .form-control:focus { box-shadow: 0 0 0 0.12rem rgba(220,53,69,0.12); border-color: #dc3545; }
        .phone-popup-modal .btn-danger { background-color: #dc3545; border-color: #dc3545; }
        .phone-popup-modal .btn-outline-danger { color: #dc3545; border-color: #dc3545; }
        .phone-popup-modal a { color: #dc3545; }
        .phone-popup-modal .close { color: #6c757d; opacity: 1; }
        .phone-popup-modal .close:hover { color: #dc3545; opacity: 1; }

        /* Ensure modal backdrop works properly */
        .phone-popup-modal .modal-backdrop { 
            background-color: rgba(0,0,0,0.5);
            z-index: 1059 !important;
        }
        .phone-popup-modal.show .modal-dialog { 
            transform: translate(0, 0);
            z-index: 1060 !important;
        }
        
        /* Ensure proper stacking of modals */
        .modal { z-index: 1050 !important; }
        .modal-backdrop { z-index: 1040 !important; }
        .modal.show { display: block !important; }
        
        /* Fix for multiple backdrops */
        .modal-backdrop + .modal-backdrop {
            z-index: 1041 !important;
        }
        
        /* Ensure modal is visible when shown */
        .modal {
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Responsive tweaks */
        @media (max-width: 576px) {
            .phone-popup-modal .modal-dialog { max-width: 95%; margin: 0.5rem; }
            .phone-popup-modal .form-control-lg { font-size: 1rem; }
            .phone-popup-modal .phone-icon { width:40px;height:40px;font-size:0.9rem }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('js/phone-popup.js')); ?>"></script>
    <script>
        // Ensure initialization for this popup instance (phone-popup.js will pick this up)
        document.addEventListener('DOMContentLoaded', function(){
            if (typeof window.PhonePopup !== 'undefined') {
                window.PhonePopup.registerModal('<?php echo e($uid); ?>');
                
                // When the popup is shown
                $('#phonePopupModal_<?php echo e($uid); ?>').on('show.bs.modal', function () {
                    // Hide the header and add class to body
                    $('header').addClass('header-hidden');
                    $('body').addClass('modal-open');
                });
                
                // When the popup is hidden
                $('#phonePopupModal_<?php echo e($uid); ?>').on('hidden.bs.modal', function () {
                    // Show the header and clean up
                    $('header').removeClass('header-hidden');
                    $('body').removeClass('modal-open');
                    $('.modal-backdrop').not('.contact-seller-modal').remove();
                });
                
                // Handle close button
                $('#phonePopupModal_<?php echo e($uid); ?> .close, #phonePopupModal_<?php echo e($uid); ?> [data-dismiss="modal"]').on('click', function(e) {
                    e.preventDefault();
                    $('#phonePopupModal_<?php echo e($uid); ?>').modal('hide');
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/partials/phone-popup.blade.php ENDPATH**/ ?>