<!-- Contact Seller Modal -->
<div class="modal fade" id="contactSellerModal" tabindex="-1" aria-labelledby="contactSellerModalLabel" aria-hidden="true" data-backdrop="static">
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
          <h4 id="sellerPhoneNumber" class="mt-2 font-monospace text-dark font-weight-bold"></h4>
        </div>

        <!-- 3-in-1 Button Row -->
        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">

          <!-- Call Now -->
          <a id="callNowBtn" href="#"
             class="btn flex-fill py-2 text-white font-weight-semibold shadow-sm d-flex align-items-center justify-content-center"
             style="background-color:#e63946; border-radius:50px; min-width:100px; transition:all .25s;">
            <i class="fas fa-phone-alt mr-2"></i> Call
          </a>

          <!-- WhatsApp -->
          <a id="whatsappBtn" href="#"
             class="btn flex-fill py-2 text-white font-weight-semibold shadow-sm d-flex align-items-center justify-content-center"
             style="background-color:#25D366; border-radius:50px; min-width:100px; transition:all .25s;">
            <i class="fab fa-whatsapp mr-2"></i> WhatsApp
          </a>

          <!-- Copy -->
          <button id="copyNumberBtn"
                  class="btn flex-fill py-2 font-weight-semibold border d-flex align-items-center justify-content-center text-dark"
                  style="border-color:#e63946; background-color:white; border-radius:50px; min-width:100px; transition:all .25s;">
            <i class="far fa-copy mr-2 text-danger"></i> Copy
            <span id="copySuccess" class="ml-2 text-success opacity-0 transition-opacity duration-300">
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

<!-- Custom Styles -->
<style>
  .modal-content {
    border-radius: 16px;
    border: none;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
  }

  /* Animation */
  .modal.fade .modal-dialog {
    transform: translateY(-20px);
    transition: all 0.3s ease;
    opacity: 0;
  }
  .modal.show .modal-dialog {
    transform: translateY(0);
    opacity: 1;
  }

  /* Button hover */
  #callNowBtn:hover {
    background-color:#c1121f !important;
    transform: translateY(-2px);
    box-shadow:0 6px 14px rgba(230,57,70,0.25);
  }
  #whatsappBtn:hover {
    background-color:#128C7E !important;
    transform: translateY(-2px);
  }
  #copyNumberBtn:hover {
    background-color:#fff5f5;
    transform: translateY(-2px);
  }

  /* Copy success */
  #copySuccess.active {
    opacity: 1 !important;
  }

  /* Responsive alignment */
  @media (max-width: 576px) {
    .d-flex.gap-2 {
      flex-direction: column;
    }
  }
</style>
<?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/partials/modals/contact-seller.blade.php ENDPATH**/ ?>