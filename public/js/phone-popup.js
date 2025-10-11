/**
 * Phone Verification Popup
 * Handles phone number verification flow with OTP
 * 
 * Features:
 * - Login/Signup tabs
 * - Phone number validation
 * - OTP verification
 * - Resend OTP with cooldown
 * - Error handling and user feedback
 */
(function(window, $){
    'use strict';
    
    window.PhonePopup = window.PhonePopup || (function(){
        const instances = {};
        const API_ENDPOINT = '/leads';
        /**
         * Register a phone popup modal with the given UID
         * @param {string} uid - Unique identifier for the modal instance
         */
        function registerModal(uid) {
            if (!uid || instances[uid]) return;
            
            // Elements for login flow
            const loginPhoneInput = document.getElementById('login_phone_' + uid);
            const loginOtpInput = document.getElementById('login_otp_' + uid);
            const loginSendOtpBtn = document.getElementById('login_send_otp_' + uid);
            const loginVerifyOtpBtn = document.getElementById('login_verify_otp_' + uid);
            const loginResendOtpBtn = document.getElementById('login_resend_otp_' + uid);
            const loginOtpSection = document.getElementById('login_otp_section_' + uid);
            const loginResendSection = document.getElementById('login_resend_section_' + uid);
            const loginResendCountdown = document.getElementById('login_resend_countdown_' + uid);
            
            // Elements for signup flow
            const signupNameInput = document.getElementById('signup_name_' + uid);
            const signupPhoneInput = document.getElementById('signup_phone_' + uid);
            const signupOtpInput = document.getElementById('signup_otp_' + uid);
            const signupSendOtpBtn = document.getElementById('signup_send_otp_' + uid);
            const signupVerifyOtpBtn = document.getElementById('signup_verify_otp_' + uid);
            const signupResendOtpBtn = document.getElementById('signup_resend_otp_' + uid);
            const signupOtpSection = document.getElementById('signup_otp_section_' + uid);
            const signupResendSection = document.getElementById('signup_resend_section_' + uid);
            const signupResendCountdown = document.getElementById('signup_resend_countdown_' + uid);
            const signupTermsCheckbox = document.getElementById('terms_agree_' + uid);
            
            // Common elements
            const responseEl = document.getElementById('auth_response_' + uid);
            const modalEl = document.getElementById('phonePopupModal_' + uid);
            
            let currentPhone = '';
            let currentName = '';
            let currentEmail = '';
            let currentPropertyId = '';
            let currentContext = '';
            let currentOwnerId = '';

            let resendCooldown = 30; // seconds
            let resendTimer = null;

            /**
             * Toggle spinner state on a button
             * @param {HTMLElement} btn - Button element
             * @param {boolean} show - Whether to show the spinner
             */
            function setSpinner(btn, show) {
                if (!btn) return;
                const spinner = btn.querySelector('.btn-spinner');
                const text = btn.querySelector('.btn-text');
                if (spinner) spinner.style.display = show ? 'inline-block' : 'none';
                if (text) text.style.opacity = show ? '0.7' : '1';
            }

            /**
             * Close modal after a specified delay
             * @param {HTMLElement} modalEl - The modal element to close
             * @param {string} type - 'login' or 'signup'
             * @param {number} delay - Delay in milliseconds
             */
            function closeModalAfterDelay(modalEl, type, delay) {
                if (!modalEl) return;
                
                setTimeout(() => {
                    // Use Bootstrap's modal hide method if available
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) {
                            modal.hide();
                        }
                    } else if (typeof $ !== 'undefined' && $.fn.modal) {
                        // Fallback to jQuery if available
                        $(modalEl).modal('hide');
                    } else {
                        // Fallback to direct style manipulation
                        modalEl.style.display = 'none';
                        modalEl.setAttribute('aria-hidden', 'true');
                        document.body.classList.remove('modal-open');
                        const backdrop = document.querySelector('.modal-backdrop');
                        if (backdrop) {
                            backdrop.remove();
                        }
                    }
                    
                    // Reset the form after hiding the modal
                    resetForm(type);
                }, delay);
            }

            /**
             * Handle reveal actions (phone number or brochure)
             * @param {Object} data - Response data from server
             * @param {string} type - 'login' or 'signup'
             */
            function handleRevealAction(data, type) {
                const modalEl = document.getElementById('phonePopupModal_' + uid);
                if (!modalEl) return;
                
                if (data.reveal && data.reveal.phone) {
                    showPhoneReveal(data.reveal.phone);
                    closeModalAfterDelay(modalEl, type, 5000);
                } else if (data.brochure_url) {
                    showBrochureDownload(data.brochure_url, data.brochure_name || 'brochure.pdf');
                    closeModalAfterDelay(modalEl, type, 2000);
                }
            }
            
            /**
             * Show phone number reveal popup
             * @param {string} phoneNumber - The phone number to display
             * @param {string} type - 'login' or 'signup'
             */
            function showPhoneReveal(phoneNumber, type) {
                // Create or get reveal container
                let revealContainer = document.getElementById('phoneRevealContainer_' + uid);
                if (!revealContainer) {
                    revealContainer = document.createElement('div');
                    revealContainer.id = 'phoneRevealContainer_' + uid;
                    revealContainer.className = 'phone-reveal-container text-center p-4';
                    responseEl.appendChild(revealContainer);
                }
                
                // Set the content
                revealContainer.innerHTML = `
                    <div class="reveal-content">
                        <div class="success-icon mb-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="mb-3">Contact Number Verified</h5>
                        <div class="phone-number-display mb-4">
                            <a href="tel:${phoneNumber}" class="btn btn-lg btn-success">
                                <i class="fas fa-phone-alt mr-2"></i> ${phoneNumber}
                            </a>
                        </div>
                        <p class="text-muted small">
                            <i class="fas fa-info-circle"></i> Click the button to call now
                        </p>
                    </div>
                `;
                
                // Show the response area
                responseEl.style.display = 'block';
                responseEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            /**
             * Show brochure download popup
             * @param {string} url - The brochure download URL
             * @param {string} filename - The name of the brochure file
             * @param {string} type - 'login' or 'signup'
             */
            function showBrochureDownload(url, filename, type) {
                // Create or get download container
                let downloadContainer = document.getElementById('brochureDownloadContainer_' + uid);
                if (!downloadContainer) {
                    downloadContainer = document.createElement('div');
                    downloadContainer.id = 'brochureDownloadContainer_' + uid;
                    downloadContainer.className = 'brochure-download-container text-center p-4';
                    responseEl.appendChild(downloadContainer);
                }
                
                // Set the content
                downloadContainer.innerHTML = `
                    <div class="download-content">
                        <div class="download-icon mb-3">
                            <i class="fas fa-file-download text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="mb-3">Download Brochure</h5>
                        <p class="mb-4">Your download will start automatically. If it doesn't, click the button below.</p>
                        <a href="${url}" download="${filename}" class="btn btn-primary btn-lg">
                            <i class="fas fa-download mr-2"></i> Download ${filename}
                        </a>
                        <p class="text-muted small mt-3">
                            <i class="fas fa-info-circle"></i> File: ${filename}
                        </p>
                    </div>
                `;
                
                // Show the response area
                responseEl.style.display = 'block';
                responseEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                // Auto-trigger the download
                setTimeout(() => {
                    try {
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = filename;
                        link.style.display = 'none';
                        document.body.appendChild(link);
                        link.click();
                        setTimeout(() => document.body.removeChild(link), 100);
                    } catch (e) {
                        console.error('Error triggering download:', e);
                    }
                }, 1000);
            }
            
            /**
             * Show response message to user
             * @param {string} text - Message to display
             * @param {boolean} isSuccess - Whether it's a success message
             */
            function showResponse(text, isSuccess) {
                if (!responseEl) return;
                
                responseEl.innerHTML = ''; // Clear previous content
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert ${isSuccess ? 'alert-success' : 'alert-danger'} mb-0`;
                alertDiv.role = 'alert';
                alertDiv.textContent = text;
                responseEl.appendChild(alertDiv);
                responseEl.style.display = 'block';
                
                try { 
                    responseEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    responseEl.focus(); 
                } catch(e) { 
                    console.error('Error focusing response:', e);
                }
            }

            function clearResponse(){ if (responseEl) { responseEl.style.display='none'; responseEl.textContent=''; } }

            /**
             * Close modal after a delay
             * @param {HTMLElement} modalEl - The modal element
             * @param {string} type - 'login' or 'signup'
             * @param {number} delay - Delay in milliseconds
             */
            function closeModalAfterDelay(modalEl, type, delay) {
                if (!modalEl) return;
                
                setTimeout(() => {
                    try {
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        if (modal && typeof modal.hide === 'function') {
                            modal.hide();
                        }
                        resetForm(type);
                    } catch (e) {
                        console.error('Error closing modal:', e);
                        modalEl.style.display = 'none';
                        document.body.classList.remove('modal-open');
                        const backdrop = document.querySelector('.modal-backdrop');
                        if (backdrop) backdrop.remove();
                        resetForm(type);
                    }
                }, delay);
            }

            /**
             * Format phone number for display
             * @param {string} phone - The phone number to format
             * @returns {string} Formatted phone number
             */
            function formatPhoneNumber(phone) {
                if (!phone) return '';
                // Remove all non-digit characters
                const cleaned = ('' + phone).replace(/\D/g, '');
                // Format as (XXX) XXX-XXXX for 10-digit numbers
                const match = cleaned.match(/^(\d{3})(\d{3})(\d{4})$/);
                if (match) {
                    return '(' + match[1] + ') ' + match[2] + '-' + match[3];
                }
                // Return original if not a 10-digit number
                return phone;
            }

            /**
             * Show contact-seller modal with the provided phone number
             * @param {string} phoneNumber - The phone number to display
             */
            function showPhoneReveal(phoneNumber) {
                try {
                    console.log('showPhoneReveal called with number:', phoneNumber);
                    
                    // Clear any existing content
                    clearResponse();
                    
                    if (!phoneNumber) {
                        throw new Error('No phone number provided');
                    }
                    
                    // Format the phone number for display and links
                    const cleanPhone = phoneNumber.replace(/\D/g, '');
                    const formattedPhone = formatPhoneNumber(cleanPhone);
                    console.log('Formatted phone:', formattedPhone);
                    
                    // Close the verification modal first
                    const modalEl = document.getElementById('phonePopupModal_' + uid);
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        if (modal && typeof modal.hide === 'function') {
                            modal.hide();
                            console.log('Verification modal hidden');
                        }
                    }
                    
                    // Small delay to ensure modal is hidden before showing the next one
                    setTimeout(() => {
                        try {
                            // Get or create the contact seller modal
                            let contactSellerModalEl = document.getElementById('contactSellerModal');
                            if (!contactSellerModalEl) {
                                console.error('Contact seller modal element not found');
                                // Fallback to showing the number in an alert
                                alert('Seller contact number: ' + formattedPhone);
                                return;
                            }
                            
                            // Update the phone number display
                            const sellerPhoneNumber = document.getElementById('sellerPhoneNumber');
                            const callNowBtn = document.getElementById('callNowBtn');
                            const whatsappBtn = document.getElementById('whatsappBtn');
                            const copyNumberBtn = document.getElementById('copyNumberBtn');
                            
                            if (sellerPhoneNumber) {
                                sellerPhoneNumber.textContent = formattedPhone;
                                console.log('Updated seller phone number display');
                            }
                            
                            if (callNowBtn) {
                                callNowBtn.href = 'tel:' + cleanPhone;
                                console.log('Updated call now link');
                            }
                            
                            if (whatsappBtn) {
                                whatsappBtn.href = 'https://wa.me/' + cleanPhone;
                                console.log('Updated WhatsApp link');
                            }
                            
                            // Add click handler for copy button
                            if (copyNumberBtn) {
                                copyNumberBtn.onclick = function() {
                                    navigator.clipboard.writeText(cleanPhone).then(() => {
                                        const copySuccess = document.getElementById('copySuccess');
                                        if (copySuccess) {
                                            copySuccess.classList.add('active');
                                            setTimeout(() => copySuccess.classList.remove('active'), 2000);
                                        }
                                    });
                                };
                            }
                            
                            // Initialize and show the modal
                            const contactSellerModal = new bootstrap.Modal(contactSellerModalEl, {
                                backdrop: 'static',
                                keyboard: false
                            });
                            
                            contactSellerModal.show();
                            console.log('Contact seller modal shown');
                            
                        } catch (innerError) {
                            console.error('Error in showPhoneReveal inner:', innerError);
                            // Fallback to showing the number in an alert
                            alert('Seller contact number: ' + formattedPhone);
                        }
                    }, 300); // Small delay to ensure smooth transition
                    
                } catch (error) {
                    console.error('Error in showPhoneReveal:', error);
                    // Fallback to showing the number in an alert
                    alert('Seller contact number: ' + (phoneNumber || 'N/A'));
                }
            }

            /**
             * Show brochure download popup
             * @param {string} url - The URL of the brochure to download
             * @param {string} filename - The name of the brochure file
             */
            function showBrochureDownload(url, filename) {
                // Ensure user is logged in
                if (!window.authUser) {
                    showResponse('Please log in to download the brochure.', false);
                    return;
                }
                // Clear any existing content
                clearResponse();
                
                // Create the brochure download popup
                const popupContent = `
                    <div class="brochure-download-popup text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-file-download fa-3x text-primary"></i>
                        </div>
                        <h5 class="mb-3">Download Brochure</h5>
                        <p class="mb-4">Your download will start automatically. If it doesn't, click the button below.</p>
                        <a href="${url}" download="${filename}" class="btn btn-primary btn-lg mb-3">
                            <i class="fas fa-download mr-2"></i> Download ${filename}
                        </a>
                        <p class="text-muted small">
                            <i class="fas fa-info-circle"></i> File: ${filename}
                        </p>
                    </div>
                `;
                
                // Show the popup
                responseEl.innerHTML = popupContent;
                responseEl.style.display = 'block';
                
                // Auto-trigger the download after a short delay
                setTimeout(() => {
                    try {
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = filename;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } catch (e) {
                        console.error('Error triggering download:', e);
                    }
                }, 500);
            }

            /**
             * Start the resend OTP countdown timer
             * @param {string} type - 'login' or 'signup'
             */
            function startResendCountdown(type) {
                const isLogin = type === 'login';
                const countdownEl = isLogin ? loginResendCountdown : signupResendCountdown;
                const resendBtn = isLogin ? loginResendOtpBtn : signupResendOtpBtn;
                const resendSection = isLogin ? loginResendSection : signupResendSection;
                
                if (!countdownEl || !resendSection) return;
                
                let time = 30; // 30 seconds cooldown
                const countdownSpan = countdownEl.querySelector('.countdown');
                
                // Show the resend section and hide the countdown initially
                resendSection.style.display = 'block';
                countdownEl.style.display = 'block';
                if (resendBtn) resendBtn.style.display = 'none';
                
                // Update countdown display
                const updateCountdown = () => {
                    if (countdownSpan) countdownSpan.textContent = String(time);
                    time--;
                    
                    if (time < 0) {
                        // Countdown finished
                        countdownEl.style.display = 'none';
                        if (resendBtn) {
                            resendBtn.style.display = 'block';
                            resendBtn.disabled = false;
                        }
                        clearInterval(timer);
                    }
                };
                
                // Initial update
                updateCountdown();
                
                // Start the countdown
                const timer = setInterval(updateCountdown, 1000);
                
                // Store timer reference for cleanup
                if (isLogin) {
                    clearInterval(instances[uid].loginResendTimer);
                    instances[uid].loginResendTimer = timer;
                } else {
                    clearInterval(instances[uid].signupResendTimer);
                    instances[uid].signupResendTimer = timer;
                }
            }

            /**
             * Send OTP to the provided phone number
             * @param {string} type - 'login' or 'signup'
             */
            function sendOtp(type) {
                clearResponse();
                const isLogin = type === 'login';
                const phoneInput = isLogin ? loginPhoneInput : signupPhoneInput;
                const nameInput = isLogin ? null : signupNameInput;
                const sendBtn = isLogin ? loginSendOtpBtn : signupSendOtpBtn;
                const verifyBtn = isLogin ? loginVerifyOtpBtn : signupVerifyOtpBtn;
                const otpInput = isLogin ? loginOtpInput : signupOtpInput;
                const otpSection = isLogin ? loginOtpSection : signupOtpSection;
                
                // Validate inputs
                const phone = (phoneInput && phoneInput.value || '').trim();
                const name = nameInput ? (nameInput.value || '').trim() : '';
                
                // Common validations
                if (!phone || phone.length < 10) {
                    showResponse('Please enter a valid 10-digit phone number', false);
                    phoneInput && phoneInput.focus();
                    return;
                }
                
                // Signup specific validations
                if (!isLogin) {
                    if (!name || name.length < 2) {
                        showResponse('Please enter your full name (minimum 2 characters)', false);
                        nameInput && nameInput.focus();
                        return;
                    }
                    
                    if (!signupTermsCheckbox || !signupTermsCheckbox.checked) {
                        showResponse('Please accept the terms and conditions to continue', false);
                        return;
                    }
                }
                
                // Disable send button and show spinner
                if (sendBtn) {
                    sendBtn.disabled = true;
                    setSpinner(sendBtn, true);
                }
                
                // Get modal data attributes
                const modal = document.getElementById('phonePopupModal_' + uid);
                let propertyId = '';
                let ownerId = '';
                let context = '';
                
                if (modal) {
                    // Get property ID from data attributes, ensuring it's a valid number or empty string
                    const propId = modal.getAttribute('data-property-id');
                    propertyId = propId && !isNaN(propId) ? propId : '';
                    
                    // Get other attributes
                    ownerId = modal.getAttribute('data-owner-id') || '';
                    context = modal.getAttribute('data-context') || '';
                }
                
                // Get modal action if not already defined
                const modalAction = (modal && modal.getAttribute('data-action')) ? modal.getAttribute('data-action') : '';
                
                // Debug log before sending OTP
                console.log('[DEBUG][PhonePopup] Preparing to send OTP', {
                    phone: phone,
                    name: name || 'not provided',
                    isLogin: isLogin,
                    propertyId: propertyId || 'not provided',
                    ownerId: ownerId || 'not provided',
                    context: context || 'not provided',
                    modalAction: modalAction || 'not provided'
                });

                // Prepare form data
                const fd = new FormData();
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                console.log('[DEBUG][PhonePopup] CSRF Token:', csrfToken ? 'Found' : 'Missing!');
                
                fd.append('_token', csrfToken);
                fd.append('action', 'verify_phone');
                fd.append('phone', phone);
                if (modalAction) {
                    fd.append('requested_action', modalAction);
                }
                
                // Add additional data
                if (!isLogin && name) fd.append('name', name);
                if (propertyId && propertyId !== '0') {
                    fd.append('property_id', propertyId);
                } else {
                    fd.append('property_id', '');
                }
                if (ownerId) fd.append('owner_id', ownerId);
                if (context) fd.append('context', context);
                
                // Add user type for signup if available
                const userTypeInput = document.querySelector(`input[name="user_type"]:checked`);
                if (userTypeInput) {
                    fd.append('user_type', userTypeInput.value);
                }
                
                // Log the complete form data being sent
                const formDataObj = {};
                for (let [key, value] of fd.entries()) {
                    formDataObj[key] = value;
                }
                console.log('[DEBUG][PhonePopup] Sending request to:', API_ENDPOINT);
                console.log('[DEBUG][PhonePopup] Request payload:', formDataObj);

                // Send OTP via AJAX
                const startTime = performance.now();
                const verifyStartTime = performance.now();
                fetch(API_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: fd
                })
                .then(async response => {
                    const verifyEndTime = performance.now();
                    const endTime = performance.now();
                    console.log(`[DEBUG][PhonePopup] Verification response in ${(verifyEndTime - verifyStartTime).toFixed(2)}ms`);
                    console.log(`[DEBUG][PhonePopup] Total response time: ${(endTime - startTime).toFixed(2)}ms`);
                    console.log('[DEBUG][PhonePopup] Response status:', response.status);
                    
                    try {
                        const data = await response.json();
                        console.log('[DEBUG][PhonePopup] Response data:', data);
                        
                        if (!response.ok) {
                            console.error('[DEBUG][PhonePopup] API Error:', data);
                            throw new Error(data.message || 'Failed to send OTP');
                        }
                        
                        return { response, data };
                    } catch (error) {
                        console.error('[DEBUG][PhonePopup] Error processing response:', error);
                        throw error instanceof Error ? error : new Error('Invalid response from server');
                    }
                })
                .then(({ response, data }) => {
                    // Re-enable send button and hide spinner
                    if (sendBtn) {
                        sendBtn.disabled = false;
                        setSpinner(sendBtn, false);
                    }

                    if (data.status === 'ok') {
                        // Show OTP input and verification button
                        if (otpSection) otpSection.style.display = 'block';
                        if (sendBtn) sendBtn.style.display = 'none';
                        if (verifyBtn) {
                            verifyBtn.style.display = 'block';
                            verifyBtn.disabled = false;
                        }
                        if (otpInput) otpInput.focus();
                        
                        // Show resend section with countdown
                        if (isLogin && loginResendSection) {
                            loginResendSection.style.display = 'block';
                            startResendCountdown('login');
                        } else if (!isLogin && signupResendSection) {
                            signupResendSection.style.display = 'block';
                            startResendCountdown('signup');
                        }
                        
                        showResponse(data.message || 'OTP sent successfully', true);
                        
                        // Make phone and name fields read-only after successful OTP request
                        if (phoneInput) phoneInput.readOnly = true;
                        if (nameInput) nameInput.readOnly = true;
                    } else {
                        showResponse(data.message || 'Failed to send OTP', false);
                    }
                })
                .catch(error => {
                    console.error('[DEBUG][PhonePopup] Error in OTP flow:', {
                        error: error.message,
                        stack: error.stack,
                        time: new Date().toISOString()
                    });
                    if (sendBtn) {
                        sendBtn.disabled = false;
                        setSpinner(sendBtn, false);
                    }
                    showResponse(error.message || 'An error occurred. Please try again.', false);
                    
                    // Re-enable send button on error
                    if (sendBtn) {
                        sendBtn.disabled = false;
                        setSpinner(sendBtn, false);
                    }
                })
                .catch(function(error) {
                    console.error('Error sending OTP:', error);
                    showResponse('Network error. Please check your connection and try again.', false);
                    
                    // Re-enable send button on error
                    if (sendBtn) {
                        sendBtn.disabled = false;
                        setSpinner(sendBtn, false);
                    }
                });
            }

            /**
             * Verify the entered OTP
             * @param {string} type - 'login' or 'signup'
             */
            function verifyOtp(type) {
                console.log('Starting OTP verification...');
                clearResponse();
                
                const isLogin = type === 'login';
                const otpInput = isLogin ? loginOtpInput : signupOtpInput;
                const verifyBtn = isLogin ? loginVerifyOtpBtn : signupVerifyOtpBtn;
                const phone = currentPhone || (isLogin ? loginPhoneInput?.value : signupPhoneInput?.value) || '';
                
                console.log('Verification attempt:', { type, phone, otp: otpInput?.value });
                
                // Validate OTP
                const code = (otpInput && otpInput.value || '').trim();
                if (!code || code.length !== 4) {
                    const errorMsg = 'Please enter a valid 4-digit verification code';
                    console.error('OTP validation failed:', errorMsg);
                    showResponse(errorMsg, false);
                    otpInput && otpInput.focus();
                    return;
                }
                
                // Disable verify button and show spinner
                if (verifyBtn) {
                    verifyBtn.disabled = true;
                    setSpinner(verifyBtn, true);
                }
                
                // Prepare form data with additional debug info
                const fd = new FormData();
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                
                console.log('Preparing verification request:', { 
                    phone, 
                    code,
                    hasCsrfToken: !!csrfToken,
                    isLogin
                });
                
                fd.append('_token', csrfToken);
                fd.append('action', 'verify_otp');
                fd.append('otp', code);
                fd.append('phone', phone);
                
                // Add debug info
                fd.append('debug_time', new Date().toISOString());
                
                // Add name for signup
                if (!isLogin && currentName) {
                    fd.append('name', currentName);
                    
                    // Add user type for signup
                    const userTypeInput = document.querySelector(`input[name="user_type"]:checked`);
                    if (userTypeInput) {
                        fd.append('user_type', userTypeInput.value);
                    }
                }
                
                // Get context info from modal data attributes
                const modal = document.getElementById('phonePopupModal_' + uid);
                const propertyId = modal ? modal.dataset.propertyId || '' : '';
                const ownerId = modal ? modal.dataset.ownerId || '' : '';
                const context = modal ? modal.dataset.context || '' : '';
                
                if (propertyId) fd.append('property_id', propertyId);
                if (ownerId) fd.append('owner_id', ownerId);
                if (context) fd.append('context', context);
                
                // Make the API call
                console.log('Sending verification request to:', API_ENDPOINT);
                
                // Add loading state
                showResponse('Verifying OTP, please wait...', true);
                
                // Add error handler for network issues
                const handleNetworkError = (error) => {
                    console.error('Network error during verification:', error);
                    showResponse('Network error. Please check your connection and try again.', false);
                    if (verifyBtn) {
                        verifyBtn.disabled = false;
                        setSpinner(verifyBtn, false);
                    }
                    throw error;
                };

                // Add timeout for the fetch request
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout

                fetch(API_ENDPOINT, {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    signal: controller.signal
                })
                .then(response => {
                    clearTimeout(timeoutId);
                    console.log('Received response status:', response.status);
                    
                    // Check if the response is JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        return response.text().then(text => {
                            throw new Error(`Invalid response format: ${text}`);
                        });
                    }
                    
                    return response.json().catch(error => {
                        console.error('JSON parse error:', error);
                        throw new Error('Invalid response from server');
                    });
                })
                .catch(error => {
                    clearTimeout(timeoutId);
                    if (error.name === 'AbortError') {
                        throw new Error('Request timed out. Please try again.');
                    }
                    throw error;
                })
                .then(data => {
                    if (!data) {
                        throw new Error('No data received from server');
                    }
                    
                    console.log('Verification response:', data);
                    
                    // Check for error in response
                    if (data.error) {
                        throw new Error(data.message || 'Verification failed');
                    }
                    
                    if (data.status === 'ok') {
                        // Get the OTP section and other elements based on login type
                        const currentOtpSection = isLogin ? loginOtpSection : signupOtpSection;
                        const currentSendBtn = isLogin ? loginSendOtpBtn : signupSendOtpBtn;
                        const currentVerifyBtn = isLogin ? loginVerifyOtpBtn : signupVerifyOtpBtn;
                        
                        // Store current phone and name for verification
                        currentPhone = phone;
                        
                        // Store name for signup flow
                        if (!isLogin) currentName = currentName || (signupNameInput?.value || '');
                        
                        // Handle the response based on the action
                        const modal = document.getElementById('phonePopupModal_' + uid);
                        const action = modal ? modal.getAttribute('data-action') || 'view_number' : 'view_number';
                        
                        // Show success message
                        showResponse('Verification successful!', true);
                        
                        // Hide OTP section
                        if (currentOtpSection) currentOtpSection.style.display = 'none';
                        
                        // Reset buttons
                        if (currentSendBtn) {
                            currentSendBtn.disabled = false;
                            currentSendBtn.style.display = 'block';
                            setSpinner(currentSendBtn, false);
                        }
                        
                        if (currentVerifyBtn) {
                            currentVerifyBtn.style.display = 'none';
                            currentVerifyBtn.disabled = false;
                        }
                        
                        // Handle the reveal action (phone number or brochure download)
                        if (data.reveal && data.reveal.phone) {
                            try {
                                showPhoneReveal(data.reveal.phone);
                                // Close the verification modal after a short delay
                                setTimeout(() => {
                                    const modalEl = document.getElementById('phonePopupModal_' + uid);
                                    if (modalEl) {
                                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                                        if (modalInstance) modalInstance.hide();
                                    }
                                }, 500);
                            } catch (error) {
                                console.error('Error showing contact seller modal:', error);
                                showResponse('Failed to show contact information. Please try again.', false);
                            }
                        } else if (data.brochure_url) {
                            showBrochureDownload(data.brochure_url, data.brochure_name || 'brochure.pdf');
                            closeModalAfterDelay(modal, type, 2000); // Close after download starts
                        }
                        
                        // Redirect if specified in response
                        if (data.redirect) {
                            setTimeout(function() {
                                window.location.href = data.redirect;
                            }, 1500);
                        }
                        
                        // Close the modal after successful verification
                        const modalEl = document.getElementById('phonePopupModal_' + uid);
                        if (modalEl) {
                            // Use the modal instance if it exists, otherwise create a new one
                            let modal;
                            try {
                                modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                                
                                if (modal && typeof modal.hide === 'function') {
                                    setTimeout(() => {
                                        modal.hide();
                                        resetForm(type);
                                    }, 1500);
                                } else {
                                    // Fallback in case modal.hide doesn't work
                                    resetForm(type);
                                }
                            } catch (e) {
                                // Fallback to direct DOM manipulation if Bootstrap modal fails
                                console.error('Error handling modal:', e);
                                modalEl.style.display = 'none';
                                document.body.classList.remove('modal-open');
                                const backdrop = document.querySelector('.modal-backdrop');
                                if (backdrop) backdrop.remove();
                                resetForm(type);
                            }
                        }
                        
                        // Show success message
                        showResponse(data.message || 'Verification successful!', true);
                        
                        // Dispatch event for other components to handle
                        try {
                            const event = new CustomEvent('phoneVerified', {
                                detail: {
                                    uid: uid,
                                    type: isLogin ? 'login' : 'signup',
                                    action: action,
                                    phone: data.phone || phone,
                                    name: data.name || currentName || '',
                                    property_id: data.property_id || '',
                                    reveal: data.reveal || {},
                                    action: action
                                }
                            });
                            window.dispatchEvent(event);
                            
                            // Handle the reveal action (phone number or brochure download)
                            handleRevealAction(data, type);
                        } catch (e) {
                            console.error('Error dispatching verification event:', e);
                        }
                        
                        // Close modal after delay
                        setTimeout(() => {
                            try {
                                let modal;
                                try {
                                    modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                                    if (modal && typeof modal.hide === 'function') {
                                        modal.hide();
                                    }
                                } catch (e) {
                                    // Fallback to direct DOM manipulation
                                    if (modalEl) {
                                        modalEl.style.display = 'none';
                                        document.body.classList.remove('modal-open');
                                        const backdrop = document.querySelector('.modal-backdrop');
                                        if (backdrop) backdrop.remove();
                                    }
                                }
                                
                                // Reset form after modal is hidden
                                resetForm(type);
                                
                                // Redirect if specified
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                }
                            } catch (e) {
                                console.error('Error closing modal:', e);
                            }
                        }, 1500);
                        
                    } else {
                        // Handle verification failure
                        const errorMsg = data?.message || 'Invalid verification code. Please try again.';
                        showResponse(errorMsg, false);
                        
                        // Re-enable verify button
                        if (verifyBtn) {
                            verifyBtn.disabled = false;
                            setSpinner(verifyBtn, false);
                        }
                        
                        // Focus back on OTP input
                        if (otpInput) {
                            otpInput.focus();
                            otpInput.select();
                        }
                    }
                })
                .catch(function(error) {
                    console.error('Verification error:', error);
                    
                    // More specific error messages based on error type
                    let errorMessage = 'An error occurred during verification. Please try again.';
                    
                    if (error.message) {
                        errorMessage = error.message;
                    } else if (error.responseJSON && error.responseJSON.message) {
                        errorMessage = error.responseJSON.message;
                    } else if (error.statusText) {
                        errorMessage = `Server error: ${error.statusText}`;
                    }
                    
                    // Show more specific error messages for common issues
                    if (error.message && error.message.includes('network')) {
                        errorMessage = 'Network error. Please check your internet connection and try again.';
                    } else if (error.message && error.message.includes('timeout')) {
                        errorMessage = 'Request timed out. Please try again.';
                    }
                    
                    // Show error message and re-enable verify button
                    showResponse(errorMessage, false);
                    
                    // Re-enable verify button and focus on OTP input
                    if (verifyBtn) {
                        verifyBtn.disabled = false;
                        setSpinner(verifyBtn, false);
                    }
                    
                    if (otpInput) {
                        otpInput.focus();
                    }
                    
                    // Log the full error for debugging
                    console.error('Full error object:', {
                        name: error.name,
                        message: error.message,
                        stack: error.stack,
                        response: error.response
                    });
                });
            }

            /**
             * Reset the form to its initial state
             * @param {string} type - 'login' or 'signup'
             */
            function resetForm(type) {
                const isLogin = type === 'login';
                
                // Reset login form
                if (isLogin) {
                    if (loginOtpSection) loginOtpSection.style.display = 'none';
                    if (loginResendSection) loginResendSection.style.display = 'none';
                    if (loginPhoneInput) loginPhoneInput.readOnly = false;
                    if (loginSendOtpBtn) {
                        loginSendOtpBtn.disabled = false;
                        loginSendOtpBtn.style.display = 'block';
                        setSpinner(loginSendOtpBtn, false);
                    }
                    if (loginVerifyOtpBtn) loginVerifyOtpBtn.style.display = 'none';
                    if (loginOtpInput) loginOtpInput.value = '';
                    
                    // Clear timers
                    clearInterval(instances[uid]?.loginResendTimer);
                } 
                // Reset signup form
                else {
                    if (signupOtpSection) signupOtpSection.style.display = 'none';
                    if (signupResendSection) signupResendSection.style.display = 'none';
                    if (signupPhoneInput) signupPhoneInput.readOnly = false;
                    if (signupNameInput) signupNameInput.readOnly = false;
                    if (signupSendOtpBtn) {
                        signupSendOtpBtn.disabled = false;
                        signupSendOtpBtn.style.display = 'block';
                        setSpinner(signupSendOtpBtn, false);
                    }
                    if (signupVerifyOtpBtn) signupVerifyOtpBtn.style.display = 'none';
                    if (signupOtpInput) signupOtpInput.value = '';
                    
                    // Clear timers
                    clearInterval(instances[uid]?.signupResendTimer);
                }
                
                // Clear response message
                clearResponse();
            }
            
            /**
             * Handle API response consistently
             */
            function handleResponse(response) {
                const contentType = response.headers.get('content-type') || '';
                
                if (contentType.includes('application/json')) {
                    return response.json();
                }
                
                // Handle non-JSON responses
                return response.text().then(text => {
                    try {
                        // Try to parse as JSON in case content-type was wrong
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Non-JSON response:', text);
                        return {
                            status: 'error',
                            message: 'Invalid server response',
                            raw: text
                        };
                    }
                });
            }
            
            // Initialize the modal instance
            instances[uid] = {
                uid: uid,
                currentPhone: '',
                loginResendTimer: null,
                signupResendTimer: null,
                resetForm: resetForm
            };
            
            // Login form event listeners
            if (loginSendOtpBtn) {
                loginSendOtpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    sendOtp('login');
                });
            }
            
            if (loginVerifyOtpBtn) {
                loginVerifyOtpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    verifyOtp('login');
                });
            }
            
            if (loginResendOtpBtn) {
                loginResendOtpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    sendOtp('login');
                });
            }
            
            // Signup form event listeners
            if (signupSendOtpBtn) {
                signupSendOtpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    sendOtp('signup');
                });
            }
            
            if (signupVerifyOtpBtn) {
                signupVerifyOtpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    verifyOtp('signup');
                });
            }
            
            if (signupResendOtpBtn) {
                signupResendOtpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    sendOtp('signup');
                });
            }
            
            // Handle Enter key for form submission
            if (loginPhoneInput) {
                loginPhoneInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        sendOtp('login');
                    }
                });
            }
            
            if (loginOtpInput) {
                loginOtpInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        verifyOtp('login');
                    }
                });
            }
            
            if (signupPhoneInput) {
                signupPhoneInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        sendOtp('signup');
                    }
                });
            }
            
            if (signupOtpInput) {
                signupOtpInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        verifyOtp('signup');
                    }
                });
            }
            
            // Handle modal events
            if (modalEl) {
                // When modal is shown
                modalEl.addEventListener('shown.bs.modal', () => {
                    // Focus on the first input field in the active tab
                    setTimeout(() => {
                        const activeTab = modalEl.querySelector('.tab-pane.active');
                        if (activeTab) {
                            const firstInput = activeTab.querySelector('input:not([type="hidden"]):not([disabled])');
                            if (firstInput) firstInput.focus();
                        }
                    }, 50);
                    
                    // Clear any previous responses
                    clearResponse();
                });
                
                // When modal is hidden
                modalEl.addEventListener('hidden.bs.modal', () => {
                    // Reset both forms
                    resetForm('login');
                    resetForm('signup');
                    
                    // Clear any timers
                    clearInterval(instances[uid]?.loginResendTimer);
                    clearInterval(instances[uid]?.signupResendTimer);
                });
                
                // Handle tab changes
                const tabLinks = modalEl.querySelectorAll('[data-bs-toggle="tab"], [data-toggle="tab"]');
                tabLinks.forEach(tabLink => {
                    tabLink.addEventListener('shown.bs.tab', () => {
                        // Focus on the first input in the newly shown tab
                        const targetId = tabLink.getAttribute('href');
                        const targetPane = document.querySelector(targetId);
                        if (targetPane) {
                            const firstInput = targetPane.querySelector('input:not([type="hidden"]):not([disabled])');
                            if (firstInput) firstInput.focus();
                        }
                        
                        // Clear any previous responses
                        clearResponse();
                    });
                });
            }
        }

        // Public API
        return {
            /**
             * Register a new phone popup modal
             * @param {string} uid - Unique identifier for the modal
             */
            registerModal: function(uid) {
                if (!uid) return;
                registerModal(uid);
                
                // Initialize the modal if it's not already initialized
                const modalEl = document.getElementById('phonePopupModal_' + uid);
                if (modalEl && !modalEl._modal) {
                    modalEl._modal = new bootstrap.Modal(modalEl, {
                        backdrop: 'static',
                        keyboard: false
                    });
                }
                
                // Store the instance
                instances[uid] = {
                    resetForm: function(type) {
                        resetForm(type);
                    },
                    show: function() {
                        if (modalEl && modalEl._modal) {
                            modalEl._modal.show();
                        }
                    },
                    hide: function() {
                        if (modalEl && modalEl._modal) {
                            modalEl._modal.hide();
                        }
                    }
                };
                
                return instances[uid];
            },
            
            /**
             * Get all modal instances (for debugging)
             * @private
             */
            _instances: instances,
            
            /**
             * Reset a specific modal instance
             * @param {string} uid - The UID of the modal to reset
             * @param {string} type - 'login' or 'signup' (optional, resets both if not specified)
             */
            resetModal: function(uid, type) {
                const instance = instances[uid];
                if (instance && instance.resetForm) {
                    if (type === 'login' || type === 'signup') {
                        instance.resetForm(type);
                    } else {
                        instance.resetForm('login');
                        instance.resetForm('signup');
                    }
                }
            }
        };
    })();
})(window, window.jQuery || null);
