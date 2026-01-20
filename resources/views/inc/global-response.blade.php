<style>
    /* Alert Styling */
    .alert-custom {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
        display: none;
        transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
        max-width: 300px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .alert-slide-in {
        transform: translateX(100%);
        /* Start off-screen */
        opacity: 0;
        /* Hidden initially */
    }

    .alert-show {
        transform: translateX(0);
        /* Slide into view */
        opacity: 1;
        /* Fully visible */
    }

    .alert-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-icon {
        flex-shrink: 0;
    }

    .alert-message {
        flex-grow: 1;
    }

    .alert-close {
        cursor: pointer;
        font-size: 1.2rem;
        color: #fff;
        background: none;
        border: none;
    }
</style>

<!-- Alert Section -->
@if (session()->has('success'))
<div class="alert alert-solid-primary border border-primary mb-0 p-2 alert-custom alert-success alert-slide-in" role="alert">
    <div class="d-flex align-items-start">
        <div class="me-2">
            <svg class="flex-shrink-0 svg-white" xmlns="http://www.w3.org/2000/svg" height="1.5rem" viewBox="0 0 24 24" width="1.5rem" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
        </div>
        <div class="text-fixed-white w-100">
            <div class="fw-semibold d-flex justify-content-between">Success<button type="button" class="btn-close p-0" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button></div>
            <div class="fs-12 op-8 mb-1"> {{ session('success') }}</div>
            <div class="fs-12">
                <a href="javascript:void(0);" class="text-fixed-white fw-semibold me-2 op-7">cancel</a>
               
            </div>
        </div>
    </div>
</div>
   
@endif

@if ($errors->any() || session()->has('error'))
<div class="alert alert-solid-warning border border-warning mb-0 p-2 alert-custom alert-success alert-slide-in" role="alert">
    <div class="d-flex align-items-start">
        <div class="me-2">
            <svg class="flex-shrink-0 svg-white" xmlns="http://www.w3.org/2000/svg" height="1.5rem" viewBox="0 0 24 24" width="1.5rem" fill="#000000"><path d="M0 0h24v24H0V0zm0 0h24v24H0V0z" fill="none"/><path d="M16.59 7.58L10 14.17l-3.59-3.58L5 12l5 5 8-8zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/></svg>
        </div>
        <div class="text-fixed-white w-100">
            <div class="fw-semibold d-flex justify-content-between">Error<button type="button" class="btn-close p-0" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button></div>
            <div class="fs-12 op-8 mb-1">  {{ session('error') }}
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }} </li>
                    @endforeach
                </ul></div>
            <div class="fs-12">
                <a href="javascript:void(0);" class="text-fixed-white fw-semibold me-2 op-7">cancel</a>
                <a href="javascript:void(0);" class="text-fixed-white fw-semibold">open</a>
            </div>
        </div>
    </div>
</div>
@endif
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Show the alert with slide-in animation
        $('.alert-custom').addClass('alert-show').fadeIn();

        // Hide the alert after 5 seconds (5000 milliseconds)
        setTimeout(function () {
            $('.alert-custom').fadeOut('slow', function () {
                $(this).removeClass('alert-show');
            });
        }, 5000);

        // Close the alert when the close button is clicked
        $('.alert-close').on('click', function () {
            $(this).closest('.alert-custom').fadeOut('slow', function () {
                $(this).removeClass('alert-show');
            });
        });
    });
</script>
