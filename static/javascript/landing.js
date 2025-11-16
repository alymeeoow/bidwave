document.addEventListener('DOMContentLoaded', function() {
    const meetAnchor = document.querySelector('.Button1 a');
    meetAnchor.addEventListener('click', function() {
        scrollToElement('auction');
    });

    const memberElement = document.querySelector('.member');
    if (memberElement) {
        memberElement.addEventListener('click', function() {
            var link = this.getAttribute('href');
            window.open(link, '_blank');
        });
    }

    // Fetch remaining time data from remaining_time.php using AJAX
    fetch('remaining_time.php')
        .then(response => response.text())
        .then(jsCode => {
            // Dynamically execute the JavaScript code returned by remaining_time.php
            eval(jsCode);
        })
        .catch(error => console.error('Error fetching remaining time:', error));
});

function scrollToElement(elementId) {
    var element = document.getElementById(elementId);
    if (element) {
        var offsetTop = element.offsetTop;
        window.scrollTo({
            top: offsetTop,
            behavior: 'smooth'
        });
    }
}

function showBanner(message, type) {
    var banner = document.getElementById('bidSuccessBanner');
    banner.textContent = message;
    banner.className = 'banner ' + type;
    banner.style.display = 'block';
    setTimeout(function() {
        banner.style.display = 'none';
    }, 1);
}

function confirmBid(productId) {
    var bidAmount = parseFloat(document.querySelector('#items .bids[data-product-id="' + productId + '"] .bidinput .inputnum').value);
    if (isNaN(bidAmount) || bidAmount <= 0) {
        alert("Please enter a valid bid amount.");
        return;
    }
    if (confirm("Are you sure you want to place a bid for $" + bidAmount + "?")) {
        $.ajax({
            type: 'POST',
            url: '<?= $_SERVER["PHP_SELF"] ?>',
            data: {
                product_id: productId,
                bid_amount: bidAmount
            },
            success: function(response) {
                if (response.includes('Bid placed successfully')) {
                    showBanner('Bid placed successfully', 'success');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000); 
                } else {
                    console.error('Unexpected response:', response);
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }
}
