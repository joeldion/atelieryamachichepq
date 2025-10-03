'use strict';

document.addEventListener('DOMContentLoaded', () => {
    showConsentBanner();
    setConsentBannerListeners();
});

const showConsentBanner = () => {
    if (localStorage.getItem('consentMode') === null) {
        document.querySelector('#aypq-consent').classList.add('visible');
    }
};

const setConsent = (consent) => {
    const consentMode = {
        'ad_storage': consent.necessary ? 'granted' : 'denied',
        'analytics_storage': consent.necessary ? 'granted' : 'denied',
        'ad_user_data': consent.necessary ? 'granted' : 'denied',
        'ad_personalization': consent.necessary ? 'granted' : 'denied',
        'personalization_storage': consent.necessary ? 'granted' : 'denied',
        'functionality_storage': consent.necessary ? 'granted' : 'denied',
        'security_storage': consent.necessary ? 'granted' : 'denied',
    };
    // gtag('consent', 'update', consentMode);
    localStorage.setItem('consentMode', JSON.stringify(consentMode));
};

const setConsentBannerListeners = () => {

    const consentButtons = document.querySelectorAll('.aypq-consent__button');
    if (consentButtons) {
        consentButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {

                e.preventDefault();

                if (btn.dataset.action === 'accept') {
                    setConsent({
                        necessary: true
                    });
                }

                // Close banner
                document.querySelector('#aypq-consent').classList.add('aypq-consent--hidden');

            });
        });
    } 

};