/**
 * @file
 * Shows the HubSpot scheduler once it answers, and makes room for tall steps.
 *
 * The calendar reports its height as it changes, but HubSpot's own script
 * only listens when the calendar is on a hubspot.com address. Ours is on our
 * own domain, so the height is applied here.
 */
(function (Drupal, once) {
  const WAIT = 15000;
  // Fits every usual step, so the page stays still while someone books. The
  // same number is the reserved height in meeting-scheduler.css.
  const HEIGHT = 764;
  // The reported height leaves out the margin around the calendar's card.
  const MARGIN = 24;
  // On phones the list of times fills whatever height it gets and reports 25px
  // more, so a small difference is not a reason to grow.
  const SLACK = 32;

  Drupal.behaviors.impeccabyteMeetingScheduler = {
    attach(context) {
      once('meeting-scheduler', '[data-meeting-scheduler]', context).forEach((frame) => {
        const target = frame.querySelector('.meetings-iframe-container');
        const origin = new URL(target.dataset.src).origin;
        let timer = 0;

        window.addEventListener('message', (event) => {
          const iframe = target.querySelector('iframe');
          if (!iframe || event.origin !== origin || event.source !== iframe.contentWindow) {
            return;
          }
          // Any message means the calendar is running, even a late one.
          window.clearTimeout(timer);
          frame.classList.remove('is-blocked');
          frame.classList.add('is-loaded');
          frame.removeAttribute('aria-busy');
          frame.querySelector('[role="status"]')?.remove();
          const height = Number(event.data?.height);
          if (height + MARGIN <= HEIGHT) {
            iframe.style.height = HEIGHT + 'px';
          }
          else if (height > iframe.offsetHeight + SLACK) {
            iframe.style.height = Math.ceil(height) + MARGIN + 'px';
          }
        });

        timer = window.setTimeout(() => {
          frame.classList.add('is-blocked');
          frame.removeAttribute('aria-busy');
          const status = frame.querySelector('[role="status"]');
          if (status) {
            status.textContent = Drupal.t('The calendar did not load.');
          }
        }, WAIT);
      });
    },
  };
})(Drupal, once);
