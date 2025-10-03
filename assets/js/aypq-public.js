'use strict';

window.onload = () => {

    /*
     * Home page
     */     
    if (document.querySelector('.aypq-home-carousel')) {

        loadHomeCarouselSlideImages();

        // Home carousel content animation
        let delay = 0;
        ['title', 'subtitle', 'cta'].forEach((item) => {
            const element = document.querySelector('.aypq-home-carousel__' + item);
            setTimeout(() => {
                element.classList.remove('hidden-right');
            }, delay);
            delay += 300;
        });

        // Home carousel slide change
        const homeCarousel = document.querySelector('.aypq-home-carousel');
        const homeCarouselSlides = homeCarousel.querySelectorAll('.aypq-home-carousel__slide');
        if (homeCarouselSlides) {
            let currentSlide = 0;
            setInterval(() => {
                homeCarouselSlides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % homeCarouselSlides.length;
                homeCarouselSlides[currentSlide].classList.add('active');
            }, homeCarousel.dataset.slideDuration);
        }
        
    }
    fadeInContent('.aypq-home-intro__content');
    

    /*
     * Single product
     */
    // Toggle share icons
    const shareButton = document.querySelector('#aypq-share-label');
    if (shareButton) {
        shareButton.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('#aypq-share-list').classList.toggle('visible');
        });
    }
    
    /*
     * Loop product
     */    
    fadeInContent('.aypq-product--loop');

    /*
     * Checkout
     */
    const customPlaceOrderButton = document.querySelector('#aypq-place-order-button');
    const placeOrderButton = document.querySelector('#place_order');
    if (customPlaceOrderButton && placeOrderButton) {
        customPlaceOrderButton.addEventListener('click', (e) => {
            e.preventDefault();
            // document.querySelector('[name="checkout"]').submit();
            placeOrderButton.click();
        });
    }

    /*
     * Misc
     */
    // Remove loading animation when page is loaded
    document.querySelector('#aypq-loading').classList.add('hidden');
    // Header animation
    document.querySelector('.aypq-header').classList.remove('hidden-top');

    // Mobile menu toggle
    document.querySelector('#aypq-header-menu-toggler').addEventListener('click', (e) => {
        e.preventDefault();
        toggleMobileMenu();
    });

    // Custom number input increment/decrement
    const numberInputs = document.querySelectorAll('.aypq-number-input');
    if (numberInputs) {
        numberInputs.forEach((input) => {
            input.querySelectorAll('.aypq-number-input__modifier').forEach((modifier) => {
                modifier.addEventListener('click', (e) => {
                    e.preventDefault();
                    const action = modifier.getAttribute('data-action');
                    const input = modifier.getAttribute('data-input');
                    const inputElement = document.getElementById(input);
                    const currentValue = parseInt(inputElement.value);
                    if (action === 'add') {
                        inputElement.value = currentValue + 1;
                    } else if (action === 'subtract' && currentValue > 0) {
                        inputElement.value = currentValue - 1;
                    }
                });
            });
        });
    }
    

};

window.addEventListener('scroll', () => {  
    fadeInContent('.aypq-home-intro__content');
    fadeInContent('.aypq-product--loop');
});

window.addEventListener('resize', () => {
    loadHomeCarouselSlideImages();
    toggleMobileMenu(true);
});

function loadHomeCarouselSlideImages() {
    const homeSlides = document.querySelectorAll('.aypq-home-carousel__slide');
    if (homeSlides) {
        homeSlides.forEach((slide) => {
            const slideURL = slide.getAttribute('data-slide-url');
            const slideURLMobile = slide.getAttribute('data-slide-url-mobile');
            const slideImage = window.innerWidth <= 500 ? slideURLMobile : slideURL;
            slide.style.backgroundImage = `url(${slideImage})`;
        });
    }
}

function fadeInContent(elementClass) {
    const elements = document.querySelectorAll(elementClass);
    if (!elements) return;
    elements.forEach((element) => {
        if (element.getBoundingClientRect().top + 200 < window.innerHeight) {
            element.classList.remove('hidden');
        }
    });
}

function toggleMobileMenu(closeMenu) {
    const header = document.querySelector('.aypq-header');
    const menu = document.querySelector('#aypq-header-wrapper');
    const menuToggler = document.querySelector('#aypq-header-menu-toggler');
    const overlay = document.querySelector('#aypq-overlay');
    const body = document.body;

    if (closeMenu) {
        menu.classList.remove('visible');
        overlay.classList.remove('visible');
        body.classList.remove('no-scroll');
        header.classList.remove('no-scroll');
        menuToggler.classList.remove('open');
    } else {
        menu.classList.toggle('visible');
        overlay.classList.toggle('visible');
        body.classList.toggle('no-scroll');
        header.classList.toggle('no-scroll');
        menuToggler.classList.toggle('open');
    }
}

const variationSelectors = document.querySelectorAll('.aypq-variation-selector');
if (variationSelectors) {
    variationSelectors.forEach((selector) => {
        selector.addEventListener('change', (e) => {
            aypqChangeProductVariationDimensions(e.target);
        });
    });
}

/*
 * Change product dimensions based on selected variation
 */
function aypqChangeProductVariationDimensions(attribute) {

    let dimensions = [];
    const variations = JSON.parse(document.querySelector('.variations_form.cart').dataset.product_variations);
    const findVariationByValue = (value) => {
        return variations.find(item => {
            // Loop through the attributes keys and check for the value
            return Object.values(item.attributes).includes(value);
        });
    };
    const selectedVariation = findVariationByValue(attribute.value);
    dimensions = {
        height: selectedVariation.dimensions.height,
        width: selectedVariation.dimensions.width,
        length: selectedVariation.dimensions.length
    };
    for (const key in dimensions) {
        if (dimensions.hasOwnProperty(key)) {
            document.querySelector('#aypq-product-' + key).innerHTML = typeof dimensions[key] === 'object' ? JSON.stringify(dimensions[key]) : dimensions[key];
        }
    }

}

/*
 * Update variation id
 */
jQuery(document).ready(function ($) {
    $('.variations_form').on('found_variation', function (event, variation) {
        $('input.variation_id[name="variation_id"]').val(variation.variation_id);
    });
});

/*
 * Submit login form using Enter key
 */
const loginForm = document.querySelector('.woocommerce-form-login');
if (loginForm) {
    loginForm.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            loginForm.submit();
        }
    });
}

/*
 * Checkout calculate total on shipping method change
 */
const checkoutForm = document.querySelector('form.checkout');
const checkoutOrderTotal = document.querySelector('#aypq-order-total .amount > bdi');
if (checkoutForm && checkoutOrderTotal) {
    const checkoutOrderShippingAmount = document.querySelector('#aypq-order-total').dataset.shippingAmount;
    const checkoutOrderTotalAmount = document.querySelector('#aypq-order-total').dataset.totalAmount;
    checkoutForm.addEventListener('change', function (e) {
        if (e.target.name.startsWith('shipping_method')) {
            const method_value = e.target.dataset.amount.replace(',', '.').replace(/[^\d.]/g, '');
            let totalAmount = checkoutOrderTotalAmount;
            if (parseInt(method_value) === 0) {
                totalAmount = checkoutOrderTotalAmount - checkoutOrderShippingAmount;
            }
            totalAmount = parseFloat(totalAmount).toFixed(2).replace('.', ',') + '&nbsp;$';
            checkoutOrderTotal.innerHTML = totalAmount;
        }
    });
}

/*
 * Cart Remove Item Fix
 */
const cartForm = document.querySelector('.aypq-cart-form');
const removeButtons = document.querySelectorAll('.aypq-remove');
if (cartForm && removeButtons) {
    removeButtons.forEach((button) => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const quantityInput = document.querySelector('#' + button.dataset.itemQuantityInput);
            if (quantityInput) {
                quantityInput.value = 0;
            }
            document.querySelector('[name="update_cart"]').click();
        });
    });
}
