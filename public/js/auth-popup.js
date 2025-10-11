/**
 * Authentication Popup Handler
 * Handles both login and signup flows in a tabbed modal interface
 */
class AuthPopup {
    constructor(uid) {
        this.uid = uid;
        this.modal = $(`#phonePopupModal_${uid}`);
        this.authTabs = $(`#authTabs_${uid}`);
        this.authResponse = $(`#auth_response_${uid}`);
        
        // Login elements
        this.loginForm = $(`#loginForm_${uid}`);
        this.loginPhone = $(`#login_phone_${uid}`);
        this.loginOtpSection = $(`#login_otp_section_${uid}`);
        this.loginOtpInput = $(`#login_otp_${uid}`);
        this.loginSendOtpBtn = $(`#login_send_otp_${uid}`);
        this.loginVerifyOtpBtn = $(`#login_verify_otp_${uid}`);
        this.loginResendOtpBtn = $(`#login_resend_otp_${uid}`);
        this.loginResendSection = $(`#login_resend_section_${uid}`);
        this.loginResendCountdown = $(`#login_resend_countdown_${uid}`);
        
        // Signup elements
        this.signupForm = $(`#signupForm_${uid}`);
        this.signupName = $(`#signup_name_${uid}`);
        this.signupPhone = $(`#signup_phone_${uid}`);
        this.signupOtpSection = $(`#signup_otp_section_${uid}`);
        this.signupOtpInput = $(`#signup_otp_${uid}`);
        this.signupSendOtpBtn = $(`#signup_send_otp_${uid}`);
        this.signupVerifyOtpBtn = $(`#signup_verify_otp_${uid}`);
        this.signupResendOtpBtn = $(`#signup_resend_otp_${uid}`);
        this.signupResendSection = $(`#signup_resend_section_${uid}`);
        this.signupResendCountdown = $(`#signup_resend_countdown_${uid}`);
        this.termsAgree = $(`#terms_agree_${uid}`);
        
        // State
        this.currentPhone = '';
        this.currentName = '';
        this.currentUserType = 'buyer';
        this.isLoading = false;
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.initializePhoneInputs();
    }

    bindEvents() {
        // Login events
        this.loginSendOtpBtn.on('click', () => this.handleSendLoginOtp());
        this.loginVerifyOtpBtn.on('click', () => this.handleVerifyLoginOtp());
        this.loginResendOtpBtn.on('click', () => this.handleResendLoginOtp());
        this.loginPhone.on('keypress', (e) => e.which === 13 && this.handleSendLoginOtp());
        this.loginOtpInput.on('keypress', (e) => e.which === 13 && this.handleVerifyLoginOtp());
        
        // Signup events
        this.signupSendOtpBtn.on('click', () => this.handleSendSignupOtp());
        this.signupVerifyOtpBtn.on('click', () => this.handleVerifySignupOtp());
        this.signupResendOtpBtn.on('click', () => this.handleResendSignupOtp());
        this.signupPhone.on('keypress', (e) => e.which === 13 && this.handleSendSignupOtp());
        this.signupOtpInput.on('keypress', (e) => e.which === 13 && this.handleVerifySignupOtp());
        
        // User type selection
        $(`input[name="user_type"]`).on('change', (e) => {
            this.currentUserType = e.target.value;
        });
        
        // Tab change - reset forms when switching between tabs
        this.authTabs.find('a[data-toggle="tab"]').on('shown.bs.tab', (e) => {
            this.resetForms();
        });
    }

    initializePhoneInputs() {
        // Initialize intl-tel-input if available
        if (typeof intlTelInput !== 'undefined') {
            const initPhoneInput = (input) => {
                return intlTelInput(input[0], {
                    initialCountry: 'in',
                    preferredCountries: ['in'],
                    separateDialCode: true,
                    utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js'
                });
            };
            
            // Initialize for both login and signup phone inputs
            this.loginIti = initPhoneInput(this.loginPhone);
            this.signupIti = initPhoneInput(this.signupPhone);
        }
    }

    // ====== LOGIN FLOW ======
    async handleSendLoginOtp() {
        const phone = this.getPhoneNumber(this.loginPhone, this.loginIti);
        
        if (!this.validatePhone(phone)) {
            this.showError('Please enter a valid 10-digit mobile number');
            return;
        }

        this.currentPhone = phone;
        this.setLoading(true, 'login', 'send');

        try {
            const response = await this.sendOtpRequest(phone, 'login');
            
            if (response.success) {
                this.showOtpSection('login');
                this.showSuccess('Verification code sent to your number');
            } else {
                this.showError(response.message || 'Failed to send verification code');
            }
        } catch (error) {
            console.error('Login OTP Error:', error);
            this.showError('An error occurred. Please try again.');
        } finally {
            this.setLoading(false, 'login', 'send');
        }
    }

    async handleVerifyLoginOtp() {
        const otp = this.loginOtpInput.val().trim();
        
        if (!this.validateOtp(otp)) {
            this.showError('Please enter a valid 4-digit code');
            return;
        }

        this.setLoading(true, 'login', 'verify');

        try {
            const response = await this.verifyOtpRequest(this.currentPhone, otp, 'login');
            
            if (response.success) {
                this.showSuccess('Logged in successfully!');
                this.handleAuthSuccess(response);
            } else {
                this.showError(response.message || 'Invalid verification code');
            }
        } catch (error) {
            console.error('Login Verify Error:', error);
            this.showError('An error occurred. Please try again.');
        } finally {
            this.setLoading(false, 'login', 'verify');
        }
    }

    async handleResendLoginOtp() {
        if (!this.currentPhone) {
            this.showError('Phone number is required');
            return;
        }

        this.setLoading(true, 'login', 'resend');

        try {
            const response = await this.resendOtpRequest(this.currentPhone, 'login');
            
            if (response.success) {
                this.showSuccess('New verification code sent');
                this.startResendCountdown('login');
            } else {
                this.showError(response.message || 'Failed to resend verification code');
            }
        } catch (error) {
            console.error('Resend OTP Error:', error);
            this.showError('An error occurred. Please try again.');
        } finally {
            this.setLoading(false, 'login', 'resend');
        }
    }

    // ====== SIGNUP FLOW ======
    async handleSendSignupOtp() {
        const name = this.signupName.val().trim();
        const phone = this.getPhoneNumber(this.signupPhone, this.signupIti);
        
        if (!name) {
            this.showError('Please enter your full name');
            return;
        }
        
        if (!this.validatePhone(phone)) {
            this.showError('Please enter a valid 10-digit mobile number');
            return;
        }
        
        if (!this.termsAgree.is(':checked')) {
            this.showError('Please agree to the Terms of Service and Privacy Policy');
            return;
        }

        this.currentName = name;
        this.currentPhone = phone;
        this.currentUserType = $(`input[name="user_type"]:checked`).val();
        
        this.setLoading(true, 'signup', 'send');

        try {
            const response = await this.sendOtpRequest(phone, 'signup');
            
            if (response.success) {
                this.showOtpSection('signup');
                this.showSuccess('Verification code sent to your number');
            } else {
                this.showError(response.message || 'Failed to send verification code');
            }
        } catch (error) {
            console.error('Signup OTP Error:', error);
            this.showError('An error occurred. Please try again.');
        } finally {
            this.setLoading(false, 'signup', 'send');
        }
    }

    async handleVerifySignupOtp() {
        const otp = this.signupOtpInput.val().trim();
        
        if (!this.validateOtp(otp)) {
            this.showError('Please enter a valid 4-digit code');
            return;
        }

        this.setLoading(true, 'signup', 'verify');

        try {
            const response = await this.verifyOtpRequest(
                this.currentPhone, 
                otp, 
                'signup',
                {
                    name: this.currentName,
                    user_type: this.currentUserType
                }
            );
            
            if (response.success) {
                this.showSuccess('Account created successfully!');
                this.handleAuthSuccess(response);
            } else {
                this.showError(response.message || 'Invalid verification code');
            }
        } catch (error) {
            console.error('Signup Verify Error:', error);
            this.showError('An error occurred. Please try again.');
        } finally {
            this.setLoading(false, 'signup', 'verify');
        }
    }

    async handleResendSignupOtp() {
        if (!this.currentPhone) {
            this.showError('Phone number is required');
            return;
        }

        this.setLoading(true, 'signup', 'resend');

        try {
            const response = await this.resendOtpRequest(this.currentPhone, 'signup');
            
            if (response.success) {
                this.showSuccess('New verification code sent');
                this.startResendCountdown('signup');
            } else {
                this.showError(response.message || 'Failed to resend verification code');
            }
        } catch (error) {
            console.error('Resend OTP Error:', error);
            this.showError('An error occurred. Please try again.');
        } finally {
            this.setLoading(false, 'signup', 'resend');
        }
    }

    // ====== API REQUEST METHODS ======
    async sendOtpRequest(phone, type) {
        const response = await fetch(`/${type}/send-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: JSON.stringify({
                phone: phone,
                _token: $('meta[name="csrf-token"]').attr('content')
            })
        });
        
        return await response.json();
    }

    async verifyOtpRequest(phone, otp, type, additionalData = {}) {
        const response = await fetch(`/${type}/verify-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: JSON.stringify({
                phone: phone,
                otp: otp,
                ...additionalData,
                _token: $('meta[name="csrf-token"]').attr('content')
            })
        });
        
        return await response.json();
    }

    async resendOtpRequest(phone, type) {
        const response = await fetch(`/${type}/resend-otp`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: JSON.stringify({
                phone: phone,
                _token: $('meta[name="csrf-token"]').attr('content')
            })
        });
        
        return await response.json();
    }

    // ====== HELPER METHODS ======
    validatePhone(phone) {
        // Basic validation for Indian mobile numbers
        return /^[6-9]\d{9}$/.test(phone);
    }

    validateOtp(otp) {
        return /^\d{4}$/.test(otp);
    }

    getPhoneNumber(input, iti) {
        if (iti && iti.isValidNumber()) {
            return iti.getNumber().replace(/\D/g, '').slice(-10); // Get last 10 digits
        }
        return input.val().trim().replace(/\D/g, '').slice(-10);
    }

    showOtpSection(type) {
        if (type === 'login') {
            this.loginForm.find('.form-group').hide();
            this.loginOtpSection.show();
            this.loginSendOtpBtn.hide();
            this.loginVerifyOtpBtn.show();
            this.loginResendSection.show();
            this.startResendCountdown('login');
            this.loginOtpInput.focus();
        } else {
            this.signupForm.find('.form-group').hide();
            this.signupOtpSection.show();
            this.signupSendOtpBtn.hide();
            this.signupVerifyOtpBtn.show();
            this.signupResendSection.show();
            this.startResendCountdown('signup');
            this.signupOtpInput.focus();
        }
    }

    setLoading(isLoading, formType, actionType) {
        this.isLoading = isLoading;
        
        if (formType === 'login') {
            if (actionType === 'send') {
                this.loginSendOtpBtn.prop('disabled', isLoading);
                this.loginSendOtpBtn.find('.btn-text').text(isLoading ? 'Sending...' : 'Send Verification Code');
                this.loginSendOtpBtn.find('.btn-spinner').toggle(isLoading);
            } else if (actionType === 'verify') {
                this.loginVerifyOtpBtn.prop('disabled', isLoading);
                this.loginVerifyOtpBtn.find('.btn-text').text(isLoading ? 'Verifying...' : 'Sign In');
                this.loginVerifyOtpBtn.find('.btn-spinner').toggle(isLoading);
            } else if (actionType === 'resend') {
                this.loginResendOtpBtn.prop('disabled', isLoading);
                this.loginResendOtpBtn.find('i').toggleClass('fa-spin', isLoading);
            }
        } else {
            if (actionType === 'send') {
                this.signupSendOtpBtn.prop('disabled', isLoading);
                this.signupSendOtpBtn.find('.btn-text').text(isLoading ? 'Sending...' : 'Send Verification Code');
                this.signupSendOtpBtn.find('.btn-spinner').toggle(isLoading);
            } else if (actionType === 'verify') {
                this.signupVerifyOtpBtn.prop('disabled', isLoading);
                this.signupVerifyOtpBtn.find('.btn-text').text(isLoading ? 'Creating...' : 'Create Account');
                this.signupVerifyOtpBtn.find('.btn-spinner').toggle(isLoading);
            } else if (actionType === 'resend') {
                this.signupResendOtpBtn.prop('disabled', isLoading);
                this.signupResendOtpBtn.find('i').toggleClass('fa-spin', isLoading);
            }
        }
    }

    showError(message) {
        this.authResponse.removeClass('alert-success').addClass('alert-danger')
            .html(`<i class="fa fa-exclamation-circle me-2"></i> ${message}`)
            .fadeIn();
        
        // Hide after 5 seconds
        setTimeout(() => this.authResponse.fadeOut(), 5000);
    }

    showSuccess(message) {
        this.authResponse.removeClass('alert-danger').addClass('alert-success')
            .html(`<i class="fa fa-check-circle me-2"></i> ${message}`)
            .fadeIn();
        
        // Hide after 3 seconds
        setTimeout(() => this.authResponse.fadeOut(), 3000);
    }

    startResendCountdown(type, seconds = 30) {
        const countdownEl = type === 'login' ? this.loginResendCountdown : this.signupResendCountdown;
        const resendBtn = type === 'login' ? this.loginResendOtpBtn : this.signupResendOtpBtn;
        
        resendBtn.hide();
        countdownEl.show();
        
        let countdown = seconds;
        countdownEl.find('.countdown').text(countdown);
        
        const timer = setInterval(() => {
            countdown--;
            countdownEl.find('.countdown').text(countdown);
            
            if (countdown <= 0) {
                clearInterval(timer);
                countdownEl.hide();
                resendBtn.show();
            }
        }, 1000);
    }

    resetForms() {
        // Reset login form
        this.loginForm[0].reset();
        this.loginForm.find('.form-group').show();
        this.loginOtpSection.hide();
        this.loginSendOtpBtn.show();
        this.loginVerifyOtpBtn.hide();
        this.loginResendSection.hide();
        
        // Reset signup form
        this.signupForm[0].reset();
        this.signupForm.find('.form-group').show();
        this.signupOtpSection.hide();
        this.signupSendOtpBtn.show();
        this.signupVerifyOtpBtn.hide();
        this.signupResendSection.hide();
        
        // Reset state
        this.currentPhone = '';
        this.currentName = '';
        this.currentUserType = 'buyer';
        
        // Hide any messages
        this.authResponse.hide();
    }

    handleAuthSuccess(response) {
        // Close modal after a short delay
        setTimeout(() => {
            this.modal.modal('hide');
            
            // Trigger custom event for success
            $(document).trigger('authSuccess', {
                uid: this.uid,
                phone: this.currentPhone,
                name: this.currentName,
                userType: this.currentUserType,
                ...response.data
            });
            
            // Reset forms
            this.resetForms();
            
            // Reload the page or redirect if needed
            if (response.redirect) {
                window.location.href = response.redirect;
            } else if (window.location.pathname.includes('login') || window.location.pathname.includes('signup')) {
                window.location.href = '/dashboard';
            } else {
                window.location.reload();
            }
        }, 1500);
    }
}

// Auto-initialize all auth popups on the page
$(document).ready(function() {
    $('.phone-popup-modal').each(function() {
        const uid = $(this).attr('id').replace('phonePopupModal_', '');
        window[`authPopup_${uid}`] = new AuthPopup(uid);
    });
});

// Helper function to show the auth popup programmatically
function showAuthPopup(uid, options = {}) {
    const popup = $(`#phonePopupModal_${uid}`);
    
    // Set default tab if specified
    if (options.tab === 'signup') {
        $(`#signup-tab-${uid}`).tab('show');
    } else {
        $(`#login-tab-${uid}`).tab('show');
    }
    
    // Pre-fill phone if provided
    if (options.phone) {
        const phoneInput = options.tab === 'signup' ? 
            $(`#signup_phone_${uid}`) : 
            $(`#login_phone_${uid}`);
        
        phoneInput.val(options.phone);
        
        // Update intl-tel-input if it exists
        if (window[`authPopup_${uid}`]) {
            const iti = options.tab === 'signup' ? 
                window[`authPopup_${uid}`].signupIti : 
                window[`authPopup_${uid}`].loginIti;
            
            if (iti) {
                iti.setNumber('+' + (options.countryCode || '91') + options.phone);
            }
        }
    }
    
    // Show the modal
    popup.modal('show');
}

// Make the function available globally
window.showAuthPopup = showAuthPopup;
