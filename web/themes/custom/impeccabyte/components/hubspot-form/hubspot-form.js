/**
 * @file
 * Shows the HubSpot form once it has loaded, and a fallback message
 * if it has not after 15 seconds. A form that arrives later still replaces
 * the fallback.
 */
(function (Drupal, once) {
  const WAIT = 15000;

  Drupal.behaviors.impeccabyteHubspotForm = {
    attach(context) {
      once('hubspot-form', '[data-hubspot-form]', context).forEach((wrapper) => {
        const target = wrapper.querySelector('.hs-form-html');
        if (!target) {
          return;
        }
        let timer = 0;
        const ready = () => {
          window.clearTimeout(timer);
          wrapper.querySelector('.quote-embed__fallback')?.remove();
          wrapper.classList.add('is-loaded');
          wrapper.removeAttribute('aria-busy');
        };
        const watch = (iframe) => {
          if (iframe.dataset.hubspotWatched) {
            return;
          }
          iframe.dataset.hubspotWatched = '1';
          // HubSpot titles every iframe "Form".
          iframe.title = wrapper.dataset.formTitle;
          iframe.addEventListener('load', ready, { once: true });
        };
        const check = () => {
          const form = target.querySelector('form');
          if (form) {
            // HubSpot labels every form "HubSpot Form" and heads each step
            // with an h1. The page has its own h1.
            form.setAttribute('aria-label', wrapper.dataset.formTitle);
            form.querySelectorAll('h1').forEach((heading) => heading.setAttribute('aria-level', '2'));
            ready();
            return true;
          }
          // HubSpot falls back to an iframe when it cannot use the page.
          const iframe = target.querySelector('.hs-form-frame iframe');
          if (iframe) {
            watch(iframe);
            return true;
          }
          return false;
        };
        // HubSpot also announces a rendered form on the window, which covers
        // an iframe that loaded before this ran. A page can hold more than one
        // form, so only this form's event counts.
        window.addEventListener('hs-form-event:on-ready', (event) => {
          if (event.detail?.formId === target.dataset.formId) {
            ready();
          }
        });
        if (!check()) {
          const observer = new MutationObserver(() => {
            if (check()) {
              observer.disconnect();
            }
          });
          observer.observe(target, { childList: true, subtree: true });
        }

        timer = window.setTimeout(() => {
          if (wrapper.classList.contains('is-loaded')) {
            return;
          }
          const email = wrapper.dataset.quoteEmail || '';
          const message = document.createElement('p');
          message.className = 'quote-embed__fallback';
          message.setAttribute('role', 'status');
          message.append(Drupal.t('The form is taking longer than usual to load. Refresh the page, or email') + ' ');
          if (email) {
            const link = document.createElement('a');
            link.href = 'mailto:' + email;
            link.textContent = email;
            message.append(link, ' ');
          }
          message.append(wrapper.dataset.formFallback);
          wrapper.querySelector('.quote-embed__skeleton')?.replaceWith(message);
          wrapper.querySelector('.visually-hidden[role="status"]')?.remove();
          wrapper.removeAttribute('aria-busy');
        }, WAIT);
      });
    },
  };
})(Drupal, once);
