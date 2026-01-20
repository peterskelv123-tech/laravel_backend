 <!-- Footer Start -->
 <footer class="footer mt-auto py-3 bg-white text-center">
    <div class="container">
        <span class="text-muted"> Copyright © <span id="year"></span> <a
                href="#" class="text-dark fw-semibold">LawalX School</a>.
            Designed by <a href="https://lawalx.com.ng" target="_blank">
                <span class="fw-semibold text-primary text-decoration-underline">LawalX</span>
            </a> All
            rights
            reserved
        </span>
    </div>
</footer>
<!-- Footer End -->

 <!-- Scroll To Top -->
 <div class="scrollToTop">
    <span class="arrow"><i class="las la-angle-double-up"></i></span>
</div>
<div id="responsive-overlay"></div>
<!-- Scroll To Top -->
<script>
       var currentTab = 0;

$(document).ready(function() {
    // Initialize - show first tab, hide others
    var x = document.getElementsByClassName("tab");
    for (var i = 1; i < x.length; i++) {  // Start from 1 instead of 0
        x[i].style.display = "none";
    }
    x[0].style.display = "block"; // Force show first tab
    
    // Set initial button states
    updateButtonStates();
});

function showTab(n) {
    var x = document.getElementsByClassName("tab");
    x[currentTab].style.display = "none"; // Hide current tab
    currentTab = n;
    x[currentTab].style.display = "block"; // Show new current tab
    
    updateButtonStates();
}

function updateButtonStates() {
    var x = document.getElementsByClassName("tab");
    // Previous button
    document.getElementById("prevBtn").style.display = 
        (currentTab == 0) ? "none" : "inline";
    
    // Next/Submit buttons
    if (currentTab == (x.length - 1)) {
        document.getElementById("nextBtn").style.display = "none";
       
    } else {
        document.getElementById("nextBtn").style.display = "inline";
       
    }
}

function nextPrev(n) {
    var x = document.getElementsByClassName("tab");
    if (n == 1 && !validateForm()) return false;

    showTab(currentTab + n);
}
    </script>